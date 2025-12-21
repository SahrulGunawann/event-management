<?php
require_once __DIR__ . '/../config/config.php';
$db = getDBConnection();
$tables = [
    'users' => "SELECT id, username, full_name, email, role, created_at FROM users ORDER BY id ASC LIMIT 10",
    'event_categories' => "SELECT id, name, color, created_at FROM event_categories ORDER BY id ASC LIMIT 10",
    'events' => "SELECT id, title, category_id, organizer_id, start_date, end_date, status FROM events ORDER BY id ASC LIMIT 10",
    'event_participants' => "SELECT id, event_id, user_id, registration_date, status FROM event_participants ORDER BY id ASC LIMIT 10",
    'notifications' => "SELECT id, user_id, title, type, is_read, sent_via, status, created_at FROM notifications ORDER BY id ASC LIMIT 10",
    'google_tokens' => "SELECT id, user_id, expires_at, created_at FROM google_tokens ORDER BY id ASC LIMIT 10"
];

foreach ($tables as $name => $sql) {
    try {
        $cntRow = $db->query("SELECT COUNT(*) AS cnt FROM $name")->fetch();
        $cnt = intval($cntRow['cnt'] ?? 0);
        echo "=== $name: $cnt rows ===\n";
        if ($cnt > 0) {
            $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                $parts = [];
                foreach ($r as $k => $v) {
                    $parts[] = "$k=" . (is_null($v) ? 'NULL' : $v);
                }
                echo '- ' . implode(' | ', $parts) . "\n";
            }
        }
    } catch (Exception $e) {
        echo "Could not query $name: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "Summary complete.\n";
