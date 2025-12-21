<?php
/**
 * Check whether table `google_tokens` exists and print row count / sample rows.
 * Usage: php scripts\check_google_tokens.php
 */
require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();

    $stmt = $db->query("SHOW TABLES LIKE 'google_tokens'");
    $exists = $stmt->fetch();
    if (!$exists) {
        echo "Table 'google_tokens' does NOT exist.\n";
        exit(0);
    }

    $cntRow = $db->query("SELECT COUNT(*) AS cnt FROM google_tokens")->fetch();
    $cnt = intval($cntRow['cnt'] ?? 0);
    echo "google_tokens rows: $cnt\n";

    if ($cnt > 0) {
        echo "Latest rows (up to 10):\n";
        // Determine available columns and select only those
        $colsStmt = $db->query("SHOW COLUMNS FROM google_tokens");
        $colsInfo = $colsStmt->fetchAll();
        $available = array_map(function($r){ return $r['Field']; }, $colsInfo);

        $want = ['id','user_id','provider','expires_at','created_at'];
        $selectCols = array_values(array_intersect($want, $available));
        if (empty($selectCols)) {
            // fallback: select all
            $select = '*';
        } else {
            $select = implode(', ', $selectCols);
        }

        $rows = $db->query("SELECT $select FROM google_tokens ORDER BY created_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $parts = [];
            foreach ($selectCols as $c) {
                $parts[] = sprintf('%s=%s', $c, isset($r[$c]) ? $r[$c] : '');
            }
            echo '- ' . implode(' ', $parts) . "\n";
        }
    } else {
        echo "Table exists but has no rows.\n";
    }

    exit(0);
} catch (PDOException $e) {
    echo "DB error: " . $e->getMessage() . "\n";
    exit(1);
}
