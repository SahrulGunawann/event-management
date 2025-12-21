<?php
/**
 * Script untuk update analytics data secara berkala
 * Bisa dijalankan via cronjob atau manual
 * 
 * Usage:
 *   php scripts/update_analytics.php
 *   php scripts/update_analytics.php --clean
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../services/AnalyticsService.php';
require_once __DIR__ . '/../services/AnalyticsRepository.php';
require_once __DIR__ . '/../models/Event.php';

// Get command line arguments
$args = $argv ?? [];
$clean = in_array('--clean', $args);
$verbose = in_array('--verbose', $args) || in_array('-v', $args);

$db = getDBConnection();
$analytics = new AnalyticsService($db);
$repo = $analytics->getRepository();

$startTime = microtime(true);
$recordsUpdated = 0;

echo "[" . date('Y-m-d H:i:s') . "] Starting Analytics Update\n";
echo "========================================\n";

try {
    // 1. Update participants per event
    echo "\n[1/5] Recording participants per event...\n";
    $sql = "SELECT ep.event_id, COUNT(DISTINCT ep.user_id) as participant_count, e.title
            FROM event_participants ep
            JOIN events e ON ep.event_id = e.id
            GROUP BY ep.event_id";
    
    $stmt = $db->query($sql);
    $eventCount = 0;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ($repo->recordEventParticipants($row['event_id'], $row['participant_count'])) {
            $recordsUpdated++;
            $eventCount++;
            if ($verbose) {
                echo "  ✓ Event {$row['event_id']}: {$row['participant_count']} participants\n";
            }
        }
    }
    echo "  Recorded: $eventCount events\n";

    // 2. Update category event counts
    echo "\n[2/5] Recording category event counts...\n";
    $sql = "SELECT ec.id, ec.name, COUNT(e.id) as event_count
            FROM event_categories ec
            LEFT JOIN events e ON ec.id = e.category_id
            GROUP BY ec.id, ec.name";
    
    $stmt = $db->query($sql);
    $categoryCount = 0;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ($repo->recordCategoryEventCount($row['id'], $row['event_count'])) {
            $recordsUpdated++;
            $categoryCount++;
            if ($verbose) {
                echo "  ✓ Category {$row['name']}: {$row['event_count']} events\n";
            }
        }
    }
    echo "  Recorded: $categoryCount categories\n";

    // 3. Update monthly events count
    echo "\n[3/5] Recording monthly event counts...\n";
    $sql = "SELECT DATE_FORMAT(start_date, '%Y-%m') as month, COUNT(*) as event_count
            FROM events
            WHERE start_date IS NOT NULL
            GROUP BY DATE_FORMAT(start_date, '%Y-%m')
            ORDER BY month DESC";
    
    $stmt = $db->query($sql);
    $monthCount = 0;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if ($repo->recordMetric(
            "monthly_events",
            $row['event_count'],
            'count',
            null,
            null,
            ['month' => $row['month']]
        )) {
            $recordsUpdated++;
            $monthCount++;
            if ($verbose) {
                echo "  ✓ Month {$row['month']}: {$row['event_count']} events\n";
            }
        }
    }
    echo "  Recorded: $monthCount months\n";

    // 4. Update aggregate metrics
    echo "\n[4/5] Recording aggregate metrics...\n";
    
    // Total events
    $totalEvents = $db->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $repo->recordMetric('total_events', $totalEvents, 'count', null, null, ['description' => 'Total number of events']);
    if ($verbose) echo "  ✓ Total events: $totalEvents\n";
    $recordsUpdated++;

    // Total participants
    $totalParticipants = $db->query("SELECT COUNT(DISTINCT user_id) FROM event_participants")->fetchColumn();
    $repo->recordMetric('total_participants', $totalParticipants, 'count', null, null, ['description' => 'Total unique participants']);
    if ($verbose) echo "  ✓ Total participants: $totalParticipants\n";
    $recordsUpdated++;

    // Average participants per event
    $avgParticipants = $db->query("SELECT AVG(participant_count) FROM (SELECT COUNT(*) as participant_count FROM event_participants GROUP BY event_id) t")->fetchColumn();
    $repo->recordMetric('avg_participants', (float)$avgParticipants, 'average', null, null, ['description' => 'Average participants per event']);
    if ($verbose) echo "  ✓ Average participants: " . round($avgParticipants, 2) . "\n";
    $recordsUpdated++;

    // 5. Cleanup old metrics (optional)
    if ($clean) {
        echo "\n[5/5] Cleaning up old metrics...\n";
        $deleted = $repo->cleanupOldMetrics(90); // Delete older than 90 days
        echo "  Deleted: $deleted old records\n";
    } else {
        echo "\n[5/5] Skipping cleanup (use --clean flag to enable)\n";
    }

    // Summary
    echo "\n========================================\n";
    $elapsed = round(microtime(true) - $startTime, 2);
    echo "[" . date('Y-m-d H:i:s') . "] Analytics Update Completed\n";
    echo "Records Updated: $recordsUpdated\n";
    echo "Time Elapsed: {$elapsed}s\n";
    echo "Status: ✓ SUCCESS\n";

} catch (Exception $e) {
    echo "\n========================================\n";
    echo "[ERROR] " . $e->getMessage() . "\n";
    echo "Status: ✗ FAILED\n";
    exit(1);
}

exit(0);
?>
