<?php
require_once __DIR__ . '/../config/config.php';
$db = getDBConnection();
$rows = $db->query('SELECT id, title, start_date FROM events ORDER BY id DESC LIMIT 20')->fetchAll();
if (empty($rows)) {
    echo "No events found.\n";
    exit(0);
}
foreach ($rows as $r) {
    echo ($r['id'] ?? '') . "\t" . ($r['title'] ?? '') . "\t" . ($r['start_date'] ?? '') . "\n";
}
