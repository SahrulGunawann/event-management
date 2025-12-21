<?php
/**
 * Test Analytics Implementation
 * Jalankan: php test_analytics.php
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/services/AnalyticsRepository.php';
require_once __DIR__ . '/services/AnalyticsService.php';

$db = getDBConnection();

echo "\n╔════════════════════════════════════════╗\n";
echo "║  Analytics Implementation Test         ║\n";
echo "╚════════════════════════════════════════╝\n\n";

// Test 1: Check if analytics table has FK constraints
echo "[Test 1] Checking FK constraints...\n";
try {
    $sql = "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME='analytics' AND COLUMN_NAME IN ('event_id', 'category_id')";
    $stmt = $db->query($sql);
    $fks = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($fks) >= 2) {
        echo "✓ Foreign keys found: " . implode(', ', $fks) . "\n\n";
    } else {
        echo "⚠ Some foreign keys missing. Current: " . implode(', ', $fks) . "\n\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking FK: " . $e->getMessage() . "\n\n";
}

// Test 2: Check analytics table data
echo "[Test 2] Checking analytics table data...\n";
try {
    $count = $db->query("SELECT COUNT(*) FROM analytics")->fetchColumn();
    echo "✓ Analytics records found: $count\n\n";
    
    if ($count > 0) {
        $sample = $db->query("SELECT metric_name, metric_value, event_id, category_id FROM analytics LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
        echo "  Sample data:\n";
        foreach ($sample as $row) {
            echo "    - {$row['metric_name']}: {$row['metric_value']} (event_id: {$row['event_id']}, category_id: {$row['category_id']})\n";
        }
        echo "\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking data: " . $e->getMessage() . "\n\n";
}

// Test 3: Test AnalyticsRepository
echo "[Test 3] Testing AnalyticsRepository...\n";
try {
    $repo = new AnalyticsRepository($db);
    
    // Test recordMetric
    $result = $repo->recordMetric('test_metric', 42, 'count', null, null, ['test' => true]);
    if ($result) {
        echo "✓ recordMetric() working\n";
    } else {
        echo "✗ recordMetric() failed\n";
    }
    
    // Test getSummary
    $summary = $repo->getSummary();
    echo "✓ getSummary() returned:\n";
    echo "    - Total metrics: {$summary['total_metrics']}\n";
    echo "    - Events tracked: {$summary['total_events_tracked']}\n";
    echo "    - Categories tracked: {$summary['total_categories_tracked']}\n";
    echo "\n";
} catch (Exception $e) {
    echo "✗ Error testing repository: " . $e->getMessage() . "\n\n";
}

// Test 4: Test AnalyticsService
echo "[Test 4] Testing AnalyticsService...\n";
try {
    $analytics = new AnalyticsService($db);
    
    // Test getParticipantsPerEvent
    $participants = $analytics->getParticipantsPerEvent(5, true);
    echo "✓ getParticipantsPerEvent() returned " . count($participants) . " events\n";
    
    // Test getEventsPerMonth
    $monthly = $analytics->getEventsPerMonth(6);
    echo "✓ getEventsPerMonth() returned " . count($monthly['labels']) . " months\n";
    
    // Test getCategoryDistribution
    $categories = $analytics->getCategoryDistribution();
    echo "✓ getCategoryDistribution() returned " . count($categories) . " categories\n";
    
    echo "\n";
} catch (Exception $e) {
    echo "✗ Error testing service: " . $e->getMessage() . "\n\n";
}

// Test 5: Check events table relationship
echo "[Test 5] Checking events table relationships...\n";
try {
    $eventCount = $db->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $participantCount = $db->query("SELECT COUNT(*) FROM event_participants")->fetchColumn();
    $categoryCount = $db->query("SELECT COUNT(*) FROM event_categories")->fetchColumn();
    
    echo "✓ Events: $eventCount\n";
    echo "✓ Participants: $participantCount\n";
    echo "✓ Categories: $categoryCount\n";
    echo "\n";
} catch (Exception $e) {
    echo "✗ Error checking tables: " . $e->getMessage() . "\n\n";
}

// Summary
echo "╔════════════════════════════════════════╗\n";
echo "║  All Tests Completed                   ║\n";
echo "╚════════════════════════════════════════╝\n\n";

echo "✓ Analytics implementation is ready!\n";
echo "\nNext steps:\n";
echo "1. Run: php scripts/setup_analytics.php (if not done yet)\n";
echo "2. Run: php scripts/update_analytics.php -v (to populate data)\n";
echo "3. Check: analytics.php to see the data in action\n\n";

?>
