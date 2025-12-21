<?php
require_once __DIR__ . '/config/config.php';

$db = getDBConnection();

echo "\n[Analytics Setup]\n";
echo "========================================\n\n";

// Execute setup queries
$queries = [
    // 1. Create indexes
    "CREATE INDEX IF NOT EXISTS idx_analytics_event ON analytics(event_id)" => "Adding index: event_id",
    "CREATE INDEX IF NOT EXISTS idx_analytics_category ON analytics(category_id)" => "Adding index: category_id", 
    "CREATE INDEX IF NOT EXISTS idx_analytics_metric_period ON analytics(metric_name, period_start, period_end)" => "Adding index: metric_period",
    
    // 2. Seed data - participants per event
    "INSERT INTO analytics (metric_name, event_id, metric_value, metric_type, period_start, period_end, additional_data)
    SELECT 
        CONCAT('participants_', e.id),
        e.id,
        COALESCE(COUNT(DISTINCT ep.user_id), 0),
        'count',
        COALESCE(DATE(MIN(ep.registration_date)), CURDATE()),
        COALESCE(DATE(MAX(ep.registration_date)), CURDATE()),
        JSON_OBJECT('event_title', e.title, 'status', 'active')
    FROM events e
    LEFT JOIN event_participants ep ON e.id = ep.event_id
    GROUP BY e.id
    ON DUPLICATE KEY UPDATE metric_value = VALUES(metric_value)" => "Seeding participants per event",
    
    // 3. Seed data - events per category
    "INSERT INTO analytics (metric_name, category_id, metric_value, metric_type, period_start, period_end, additional_data)
    SELECT 
        CONCAT('events_', ec.id),
        ec.id,
        COUNT(e.id),
        'count',
        CURDATE(),
        DATE_ADD(CURDATE(), INTERVAL 30 DAY),
        JSON_OBJECT('category_name', ec.name)
    FROM event_categories ec
    LEFT JOIN events e ON ec.id = e.category_id
    GROUP BY ec.id
    ON DUPLICATE KEY UPDATE metric_value = VALUES(metric_value)" => "Seeding events per category",
    
    // 4. Seed data - monthly events
    "INSERT INTO analytics (metric_name, metric_value, metric_type, period_start, period_end, additional_data)
    SELECT 
        'monthly_events',
        COUNT(e.id),
        'count',
        DATE_FORMAT(e.start_date, '%Y-%m-01'),
        LAST_DAY(e.start_date),
        JSON_OBJECT('month', DATE_FORMAT(e.start_date, '%Y-%m'))
    FROM events e
    WHERE e.start_date IS NOT NULL
    GROUP BY DATE_FORMAT(e.start_date, '%Y-%m')
    ON DUPLICATE KEY UPDATE metric_value = VALUES(metric_value)" => "Seeding monthly events",
    
    // 5. Seed data - average participants
    "INSERT INTO analytics (metric_name, metric_value, metric_type, period_start, period_end, additional_data)
    VALUES (
        'avg_participants',
        (SELECT AVG(participant_count) FROM (
            SELECT COUNT(DISTINCT ep.user_id) as participant_count FROM event_participants ep GROUP BY ep.event_id
        ) t),
        'average',
        CURDATE(),
        DATE_ADD(CURDATE(), INTERVAL 30 DAY),
        JSON_OBJECT('description', 'Average participants across all events')
    )
    ON DUPLICATE KEY UPDATE metric_value = VALUES(metric_value)" => "Seeding average participants",
    
    // 6. Seed data - total events
    "INSERT INTO analytics (metric_name, metric_value, metric_type, period_start, period_end, additional_data)
    VALUES (
        'total_events',
        (SELECT COUNT(*) FROM events),
        'count',
        CURDATE(),
        DATE_ADD(CURDATE(), INTERVAL 30 DAY),
        JSON_OBJECT('description', 'Total number of events')
    )
    ON DUPLICATE KEY UPDATE metric_value = VALUES(metric_value)" => "Seeding total events",
    
    // 7. Seed data - total participants
    "INSERT INTO analytics (metric_name, metric_value, metric_type, period_start, period_end, additional_data)
    VALUES (
        'total_participants',
        (SELECT COUNT(DISTINCT user_id) FROM event_participants),
        'count',
        CURDATE(),
        DATE_ADD(CURDATE(), INTERVAL 30 DAY),
        JSON_OBJECT('description', 'Total unique participants across all events')
    )
    ON DUPLICATE KEY UPDATE metric_value = VALUES(metric_value)" => "Seeding total participants",
];

$success = 0;
$error = 0;

foreach ($queries as $query => $description) {
    try {
        $db->exec($query);
        echo "✓ " . $description . "\n";
        $success++;
    } catch (PDOException $e) {
        echo "✗ " . $description . "\n  Error: " . $e->getMessage() . "\n";
        $error++;
    }
}

echo "\n========================================\n";
echo "Results:\n";
echo "  Successful: $success\n";
echo "  Failed: $error\n\n";

if ($error === 0) {
    echo "✓ Analytics setup completed!\n\n";
    
    // Show results
    $count = $db->query("SELECT COUNT(*) FROM analytics")->fetchColumn();
    echo "Analytics records created: $count\n";
    
    // Show sample
    $sample = $db->query("SELECT metric_name, metric_value, event_id FROM analytics LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($sample)) {
        echo "\nSample data:\n";
        foreach ($sample as $row) {
            echo "  - {$row['metric_name']}: {$row['metric_value']} (event_id: {$row['event_id']})\n";
        }
    }
} else {
    echo "✗ Some operations failed. See errors above.\n";
}

echo "\n";
?>
