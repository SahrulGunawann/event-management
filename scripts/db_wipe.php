<?php
/**
 * Wipe all tables in the current database (TRUNCATE).
 * Usage (dry-run): php scripts/db_wipe.php
 * To actually run: php scripts/db_wipe.php --confirm
 */
require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();

    // list tables
    $rows = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_NUM);
    if (empty($rows)) {
        echo "No tables found in database.\n";
        exit(0);
    }

    $tables = array_map(function($r){ return $r[0]; }, $rows);

    if ($argc < 2 || $argv[1] !== '--confirm') {
        echo "Tables in database:\n";
        foreach ($tables as $t) echo " - $t\n";
        echo "\nThis script will TRUNCATE all tables above. To proceed, run:\n";
        echo "php scripts/db_wipe.php --confirm\n";
        exit(0);
    }

    echo "Proceeding to truncate " . count($tables) . " tables...\n";
    $db->beginTransaction();
    $db->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach ($tables as $t) {
        echo "Truncating $t... ";
        try {
            $db->exec("TRUNCATE TABLE `$t`");
            echo "OK\n";
        } catch (PDOException $e) {
            echo "FAILED: " . $e->getMessage() . "\n";
        }
    }
    $db->exec('SET FOREIGN_KEY_CHECKS = 1');
    $db->commit();

    echo "Done. Database tables truncated.\n";
    exit(0);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
