<?php
/**
 * Refresh analytics by executing the SQL in scripts/update_analytics_schema.sql
 * Run: php scripts\refresh_analytics.php
 */
require_once __DIR__ . '/../config/config.php';

$sqlFile = __DIR__ . '/update_analytics_schema.sql';
if (!file_exists($sqlFile)) {
    echo "SQL file not found: $sqlFile\n";
    exit(1);
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    echo "Failed to read SQL file\n";
    exit(1);
}

try {
    $db = getDBConnection();
    // Disable ONLY_FULL_GROUP_BY for this session to allow legacy GROUP BY queries in the SQL file
    try {
        $current = $db->query("SELECT @@sql_mode AS m")->fetchColumn();
        echo "Current sql_mode: " . ($current ?: '(empty)') . "\n";
        $db->exec("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        $after = $db->query("SELECT @@sql_mode AS m")->fetchColumn();
        echo "Adjusted sql_mode for session: " . ($after ?: '(empty)') . "\n";
    } catch (PDOException $e) {
        echo "Warning: could not adjust sql_mode: " . $e->getMessage() . "\n";
    }
    // Split statements by semicolon. This is simple and works for the project's SQL.
    $parts = array_filter(array_map('trim', explode(';', $sql)));
    $total = 0;
    foreach ($parts as $stmt) {
        if ($stmt === '') continue;
        try {
            $db->exec($stmt);
            $total++;
        } catch (PDOException $e) {
            // Ignore duplicate key/index errors (MySQL error code 1061) and continue
            $sqlState = $e->errorInfo[0] ?? null;
            $mysqlErrorCode = $e->errorInfo[1] ?? null;
            if ($mysqlErrorCode == 1061 || stripos($e->getMessage(), 'Duplicate key name') !== false || stripos($e->getMessage(), 'already exists') !== false) {
                echo "Ignored duplicate/index error: " . trim($e->getMessage()) . "\n";
                continue;
            }
            echo "Statement failed: " . trim($e->getMessage()) . "\n";
        }
    }
    echo "Executed $total SQL statements from update_analytics_schema.sql\n";
    // Quick verification
    $r = $db->query('SELECT COUNT(*) AS cnt FROM analytics')->fetch();
    echo "analytics rows: " . ($r['cnt'] ?? 0) . "\n";
    exit(0);
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
    exit(1);
}
