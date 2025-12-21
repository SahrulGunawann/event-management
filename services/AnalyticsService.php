<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/AnalyticsRepository.php';

class AnalyticsService {
    private $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?: getDBConnection();
    }

    public function getParticipantsPerEvent(int $limit = 10): array {
        $eventModel = new Event();
        $rows = $eventModel->getAll($limit, 0, null, null, 'date_asc', null);

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'id' => $r['id'] ?? null,
                'title' => $r['title'] ?? 'Untitled',
                'participants' => isset($r['participant_count']) ? (int)$r['participant_count'] : 0,
                'category' => $r['category_name'] ?? null,
            ];
        }
        return $out;
    }

    public function getEventsPerMonth(int $months = 12): array {
        $labels = [];
        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $dt = new DateTime("first day of -{$i} months");
            $labels[] = $dt->format('Y-m');
            $data[$dt->format('Y-m')] = 0;
        }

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
                
            }
        }

        $outData = array_values($data);
        return ['labels' => $labels, 'data' => $outData];
    }

    public function getCategoryDistribution(): array {
        $out = [];
        try {
            $sql = "SELECT ec.name as category, COUNT(e.id) as count FROM event_categories ec LEFT JOIN events e ON e.category_id = ec.id GROUP BY ec.id";
            $stmt = $this->db->query($sql);
            if ($stmt) {
                foreach ($stmt->fetchAll() as $r) {
                    $out[] = ['category' => $r['category'] ?? 'Uncategorized', 'count' => (int)($r['count'] ?? 0)];
                }
            }
        } catch (Exception $e) {
            
        }
        return $out;
    }

    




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
            
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);
        return $csv ?: '';
    }
    
    public function getRepository(): AnalyticsRepository {
        return new AnalyticsRepository($this->db);
    }
    
    public function runUpdateMetrics(bool $clean = false, bool $verbose = false): array {
        $recordsUpdated = 0;
        $deleted = null;
        $repo = $this->getRepository();

        
        $sql = "SELECT ep.event_id, COUNT(DISTINCT ep.user_id) as participant_count FROM event_participants ep GROUP BY ep.event_id";
        $stmt = $this->db->query($sql);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if ($repo->recordEventParticipants((int)$row['event_id'], (int)$row['participant_count'])) {
                $recordsUpdated++;
                if ($verbose) echo "Recorded participants for event {$row['event_id']}\n";
            }
        }

        
        $sql = "SELECT ec.id, COUNT(e.id) as event_count FROM event_categories ec LEFT JOIN events e ON ec.id = e.category_id GROUP BY ec.id";
        $stmt = $this->db->query($sql);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if ($repo->recordCategoryEventCount((int)$row['id'], (int)$row['event_count'])) {
                $recordsUpdated++;
                if ($verbose) echo "Recorded category {$row['id']}\n";
            }
        }

        
        $sql = "SELECT DATE_FORMAT(start_date, '%Y-%m') as month, COUNT(*) as event_count FROM events WHERE start_date IS NOT NULL GROUP BY DATE_FORMAT(start_date, '%Y-%m')";
        $stmt = $this->db->query($sql);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if ($repo->recordMetric('monthly_events', (int)$row['event_count'], 'count', null, null, ['month' => $row['month']])) {
                $recordsUpdated++;
                if ($verbose) echo "Recorded month {$row['month']}\n";
            }
        }

        
        $totalEvents = (int)$this->db->query("SELECT COUNT(*) FROM events")->fetchColumn();
        $repo->recordMetric('total_events', $totalEvents, 'count', null, null, ['description' => 'Total number of events']); $recordsUpdated++;

        $totalParticipants = (int)$this->db->query("SELECT COUNT(DISTINCT user_id) FROM event_participants")->fetchColumn();
        $repo->recordMetric('total_participants', $totalParticipants, 'count', null, null, ['description' => 'Total unique participants']); $recordsUpdated++;

        $avgParticipants = (float)$this->db->query("SELECT AVG(participant_count) FROM (SELECT COUNT(*) as participant_count FROM event_participants GROUP BY event_id) t")->fetchColumn();
        $repo->recordMetric('avg_participants', $avgParticipants, 'average', null, null, ['description' => 'Average participants per event']); $recordsUpdated++;

        
        if ($clean) {
            $deleted = $repo->cleanupOldMetrics(90);
        }

        return ['records' => $recordsUpdated, 'deleted' => $deleted];
    }
}

?>