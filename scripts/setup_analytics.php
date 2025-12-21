<?php
/**
 * Script untuk setup analytics database schema
 * Jalankan dari terminal: php scripts/setup_analytics.php
 */

require_once __DIR__ . '/../config/config.php';

$db = getDBConnection();

// Read SQL file
$sqlFile = __DIR__ . '/update_analytics_schema.sql';
if (!file_exists($sqlFile)) {
    die("Error: SQL file not found at $sqlFile\n");
}

$sqlContent = file_get_contents($sqlFile);

// Split by semicolon dan execute tiap query
$queries = array_filter(array_map('trim', explode(';', $sqlContent)));

$successCount = 0;
$errorCount = 0;

echo "[Setup Analytics Database]\n";
echo "========================================\n\n";

foreach ($queries as $index => $query) {
    if (empty($query)) continue;
    
    // Skip USE statement (already done by getDBConnection)
    if (stripos(trim($query), 'USE ') === 0) {
        continue;
    }

    try {
        $stmt = $db->exec($query);
        $successCount++;
        
        // Extract query type untuk logging
        $queryType = strtoupper(trim(explode(' ', $query)[0]));
        echo "✓ [" . str_pad($queryType, 10) . "] Executed successfully\n";
        
    } catch (PDOException $e) {
        $errorCount++;
        $queryType = strtoupper(trim(explode(' ', $query)[0]));
        echo "✗ [" . str_pad($queryType, 10) . "] Error: " . $e->getMessage() . "\n";
    }
}

echo "\n========================================\n";
echo "Summary:\n";
echo "  Successful: $successCount queries\n";
echo "  Errors: $errorCount queries\n";

if ($errorCount === 0) {
    echo "\n✓ Analytics database setup completed successfully!\n";
    exit(0);
} else {
    echo "\n✗ Some queries failed. Check errors above.\n";
    exit(1);
}
?>
