<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/AnalyticsRepository.php';

class AnalyticsService {
    private $db;
    private $analyticsRepo;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?: getDBConnection();
        $this->analyticsRepo = new AnalyticsRepository($this->db);
    }

    /**
     * Get participants per event (dari analytics table atau live dari event_participants)
     */
    public function getParticipantsPerEvent(int $limit = 10, bool $useCache = true): array {
        $out = [];

        if ($useCache) {
            // Ambil dari analytics table
            try {
                $sql = "SELECT 
                            CAST(SUBSTRING_INDEX(metric_name, '_', 3) AS UNSIGNED) as id,
                            a.event_id,
                            e.title,
                            a.metric_value as participants,
                            e.category_id,
                            ec.name as category_name
                        FROM analytics a
                        LEFT JOIN events e ON a.event_id = e.id
                        LEFT JOIN event_categories ec ON e.category_id = ec.id
                        WHERE a.metric_name LIKE 'participants_event_%'
                        ORDER BY a.metric_value DESC
                        LIMIT :limit";
                
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
                $stmt->execute();

                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                    $out[] = [
                        'id' => $r['event_id'] ?? null,
                        'title' => $r['title'] ?? 'Untitled',
                        'participants' => (int)($r['participants'] ?? 0),
                        'category' => $r['category_name'] ?? null,
                    ];
                }

                if (!empty($out)) return $out;
            } catch (Exception $e) {
                error_log("Failed to get cached participants: " . $e->getMessage());
            }
        }

        // Fallback: ambil live dari event_participants
        $eventModel = new Event();
        $rows = $eventModel->getAll($limit, 0, null, null, 'date_asc', null);

        foreach ($rows as $r) {
            $out[] = [
                'id' => $r['id'] ?? null,
                'title' => $r['title'] ?? 'Untitled',
                'participants' => isset($r['participant_count']) ? (int)$r['participant_count'] : 0,
                'category' => $r['category_name'] ?? null,
            ];
        }

        // Record ke analytics untuk caching
        foreach ($out as $data) {
            if ($data['id']) {
                $this->analyticsRepo->recordEventParticipants($data['id'], $data['participants']);
            }
        }

        return $out;
    }

    /**
     * Get events per month
     */
    public function getEventsPerMonth(int $months = 12): array {
        $labels = [];
        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $dt = new DateTime("first day of -{$i} months");
            $labels[] = $dt->format('Y-m');
            $data[$dt->format('Y-m')] = 0;
        }

        try {
            $sql = "SELECT 
                        DATE_FORMAT(period_start, '%Y-%m') as ym, 
                        SUM(metric_value) as total_count
                    FROM analytics
                    WHERE metric_name = 'monthly_events'
                    GROUP BY ym
                    ORDER BY ym DESC";
            
            $stmt = $this->db->query($sql);
            if ($stmt) {
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                    if (isset($data[$r['ym']])) {
                        $data[$r['ym']] = (int)($r['total_count'] ?? 0);
                    }
                }
            }

            // If no cache found, calculate from events
            if (array_sum($data) == 0) {
                $data = $this->calculateEventsPerMonth($months, $data);
            }
        } catch (Exception $e) {
            error_log("Failed to get monthly events from analytics: " . $e->getMessage());
            $data = $this->calculateEventsPerMonth($months, $data);
        }

        $outData = array_values($data);
        return ['labels' => $labels, 'data' => $outData];
    }

    /**
     * Calculate events per month dari events table
     */
    private function calculateEventsPerMonth(int $months, array $data): array {
        try {
            $sql = "SELECT DATE_FORMAT(start_date, '%Y-%m') as ym, COUNT(*) as cnt FROM events WHERE start_date IS NOT NULL GROUP BY ym";
            $stmt = $this->db->query($sql);
            if ($stmt) {
                foreach ($stmt->fetchAll() as $r) {
                    if (isset($data[$r['ym']])) {
                        $data[$r['ym']] = (int)$r['cnt'];
                    }
                }
            }
        } catch (Exception $e) {
            try {
                $stmt = $this->db->query("SELECT start_date FROM events WHERE start_date IS NOT NULL");
                if ($stmt) {
                    foreach ($stmt->fetchAll() as $r) {
                        $ym = date('Y-m', strtotime($r['start_date']));
                        if (array_key_exists($ym, $data)) {
                            $data[$ym]++;
                        }
                    }
                }
            } catch (Exception $ex) {
                error_log("Failed to calculate events per month: " . $ex->getMessage());
            }
        }
        return $data;
    }

    /**
     * Get category distribution (dari analytics table)
     */
    public function getCategoryDistribution(): array {
        $out = [];

        try {
            // Try to get from analytics first
            $sql = "SELECT 
                        category_id,
                        metric_value as count,
                        additional_data
                    FROM analytics
                    WHERE metric_name LIKE 'events_category_%'
                    ORDER BY metric_value DESC";
            
            $stmt = $this->db->query($sql);
            if ($stmt) {
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                    $category_name = 'Uncategorized';
                    if ($r['additional_data']) {
                        $data = json_decode($r['additional_data'], true);
                        $category_name = $data['category_name'] ?? 'Uncategorized';
                    }
                    $out[] = [
                        'category' => $category_name,
                        'count' => (int)($r['count'] ?? 0)
                    ];
                }
            }

            if (!empty($out)) return $out;
        } catch (Exception $e) {
            error_log("Failed to get category distribution from analytics: " . $e->getMessage());
        }

        // Fallback: calculate from events and event_categories
        try {
            $sql = "SELECT ec.name as category, COUNT(e.id) as count FROM event_categories ec LEFT JOIN events e ON e.category_id = ec.id GROUP BY ec.id ORDER BY count DESC";
            $stmt = $this->db->query($sql);
            if ($stmt) {
                foreach ($stmt->fetchAll() as $r) {
                    $out[] = [
                        'category' => $r['category'] ?? 'Uncategorized',
                        'count' => (int)($r['count'] ?? 0)
                    ];
                    // Record to analytics
                    if ($r['count'] > 0) {
                        $this->analyticsRepo->recordMetric(
                            "category_" . md5($r['category']),
                            $r['count'],
                            'count',
                            null,
                            null,
                            ['category_name' => $r['category']]
                        );
                    }
                }
            }
        } catch (Exception $e) {
            error_log("Failed to calculate category distribution: " . $e->getMessage());
        }

        return $out;
    }

    /**
     * Export participants as CSV
     */
    public function exportParticipantsCsv(): string {
        $cols = ['event_id','event_title','participant_id','username','full_name','email','registration_date','status','notes'];
        $fp = fopen('php://temp', 'r+');
        fputcsv($fp, $cols);

        try {
            $sql = "SELECT e.id as event_id, e.title as event_title, ep.user_id as participant_id, u.username, u.full_name, u.email, ep.registration_date, ep.status, ep.notes FROM event_participants ep LEFT JOIN events e ON ep.event_id = e.id LEFT JOIN users u ON ep.user_id = u.id ORDER BY e.id, ep.registration_date ASC";
            $stmt = $this->db->query($sql);
            if ($stmt) {
                foreach ($stmt->fetchAll() as $r) {
                    $row = [
                        $r['event_id'] ?? '',
                        $r['event_title'] ?? '',
                        $r['participant_id'] ?? '',
                        $r['username'] ?? '',
                        $r['full_name'] ?? '',
                        $r['email'] ?? '',
                        $r['registration_date'] ?? '',
                        $r['status'] ?? '',
                        $r['notes'] ?? ''
                    ];
                    fputcsv($fp, $row);
                }
            }
        } catch (Exception $e) {
            error_log("Failed to export participants CSV: " . $e->getMessage());
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);
        return $csv ?: '';
    }

    /**
     * Get analytics summary
     */
    public function getAnalyticsSummary(): array {
        return $this->analyticsRepo->getSummary();
    }

    /**
     * Get repository untuk akses langsung ke analytics data
     */
    public function getRepository(): AnalyticsRepository {
        return $this->analyticsRepo;
    }
}

?>
