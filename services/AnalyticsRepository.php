<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Class AnalyticsRepository
 * Handle storing dan retrieving analytics data dari database
 */
class AnalyticsRepository {
    private $db;

    public function __construct(?PDO $db = null) {
        $this->db = $db ?: getDBConnection();
    }

    /**
     * Record metric data ke database
     * @param string $metricName Nama metrik (e.g., 'participants_per_event')
     * @param float $metricValue Nilai metrik
     * @param string $metricType Type: 'count', 'percentage', 'average'
     * @param int|null $eventId Related event ID (optional)
     * @param int|null $categoryId Related category ID (optional)
     * @param array|null $additionalData Additional metadata as JSON
     * @return bool
     */
    public function recordMetric(
        string $metricName,
        float $metricValue,
        string $metricType = 'count',
        ?int $eventId = null,
        ?int $categoryId = null,
        ?array $additionalData = null
    ): bool {
        try {
            $sql = "INSERT INTO analytics (metric_name, event_id, category_id, metric_value, metric_type, period_start, period_end, additional_data, created_at)
                    VALUES (:metricName, :eventId, :categoryId, :metricValue, :metricType, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), :additionalData, NOW())
                    ON DUPLICATE KEY UPDATE 
                        metric_value = :metricValue,
                        additional_data = :additionalData,
                        created_at = NOW()";

            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':metricName' => $metricName,
                ':eventId' => $eventId,
                ':categoryId' => $categoryId,
                ':metricValue' => $metricValue,
                ':metricType' => $metricType,
                ':additionalData' => $additionalData ? json_encode($additionalData) : null
            ]);
        } catch (Exception $e) {
            error_log("Analytics recording failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get metric by name
     */
    public function getMetric(string $metricName, ?int $eventId = null): ?array {
        try {
            $sql = "SELECT * FROM analytics WHERE metric_name = :metricName";
            $params = [':metricName' => $metricName];

            if ($eventId) {
                $sql .= " AND event_id = :eventId";
                $params[':eventId'] = $eventId;
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Failed to get metric: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all metrics for an event
     */
    public function getEventMetrics(int $eventId): array {
        try {
            $sql = "SELECT * FROM analytics WHERE event_id = :eventId ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':eventId' => $eventId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            error_log("Failed to get event metrics: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all metrics for a category
     */
    public function getCategoryMetrics(int $categoryId): array {
        try {
            $sql = "SELECT * FROM analytics WHERE category_id = :categoryId ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':categoryId' => $categoryId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            error_log("Failed to get category metrics: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get metrics by type
     */
    public function getMetricsByType(string $metricType): array {
        try {
            $sql = "SELECT * FROM analytics WHERE metric_type = :metricType ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':metricType' => $metricType]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            error_log("Failed to get metrics by type: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get metrics within date range
     */
    public function getMetricsInRange($startDate, $endDate): array {
        try {
            $sql = "SELECT * FROM analytics WHERE period_start >= :startDate AND period_end <= :endDate ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':startDate' => $startDate,
                ':endDate' => $endDate
            ]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            error_log("Failed to get metrics in range: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Record participants count for an event
     */
    public function recordEventParticipants(int $eventId, int $participantCount): bool {
        try {
            $sql = "SELECT title FROM events WHERE id = :eventId";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':eventId' => $eventId]);
            $event = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$event) return false;

            return $this->recordMetric(
                "participants_event_$eventId",
                $participantCount,
                'count',
                $eventId,
                null,
                ['event_title' => $event['title'], 'recorded_at' => date('Y-m-d H:i:s')]
            );
        } catch (Exception $e) {
            error_log("Failed to record event participants: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Record category event count
     */
    public function recordCategoryEventCount(int $categoryId, int $eventCount): bool {
        try {
            $sql = "SELECT name FROM event_categories WHERE id = :categoryId";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':categoryId' => $categoryId]);
            $category = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$category) return false;

            return $this->recordMetric(
                "events_category_$categoryId",
                $eventCount,
                'count',
                null,
                $categoryId,
                ['category_name' => $category['name'], 'recorded_at' => date('Y-m-d H:i:s')]
            );
        } catch (Exception $e) {
            error_log("Failed to record category events: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete old analytics records (older than specified days)
     */
    public function cleanupOldMetrics(int $daysOld = 90): int {
        try {
            $sql = "DELETE FROM analytics WHERE created_at < DATE_SUB(NOW(), INTERVAL :days DAY)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':days' => $daysOld]);
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Failed to cleanup metrics: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get analytics summary
     */
    public function getSummary(): array {
        try {
            return [
                'total_metrics' => $this->getCount('SELECT COUNT(*) FROM analytics'),
                'total_events_tracked' => $this->getCount('SELECT COUNT(DISTINCT event_id) FROM analytics WHERE event_id IS NOT NULL'),
                'total_categories_tracked' => $this->getCount('SELECT COUNT(DISTINCT category_id) FROM analytics WHERE category_id IS NOT NULL'),
                'avg_metric_value' => $this->getAverage('SELECT AVG(metric_value) FROM analytics'),
            ];
        } catch (Exception $e) {
            error_log("Failed to get summary: " . $e->getMessage());
            return [];
        }
    }

    private function getCount(string $sql): int {
        try {
            $stmt = $this->db->query($sql);
            return (int)($stmt->fetchColumn() ?: 0);
        } catch (Exception $e) {
            return 0;
        }
    }

    private function getAverage(string $sql): float {
        try {
            $stmt = $this->db->query($sql);
            return (float)($stmt->fetchColumn() ?: 0);
        } catch (Exception $e) {
            return 0.0;
        }
    }
}
