<?php
/**
 * Rename events with titles like 'Event Masa Depan ...' to more realistic titles.
 * Usage: php scripts/rename_future_events.php
 */
require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();

    $rows = $db->query("SELECT id, title FROM events WHERE title LIKE 'Event Masa Depan %'")->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) {
        echo "No legacy 'Event Masa Depan' titles found.\n";
        exit(0);
    }

    $templates = [
        'Webinar Cloud Computing',
        'Workshop Data Science',
        'Seminar UX Design',
        'Hackathon Mini',
        'Pelatihan DevOps',
        'Kompetisi UI/UX'
    ];

    $i = 0;
    $upd = $db->prepare('UPDATE events SET title = ? WHERE id = ?');
    foreach ($rows as $r) {
        $i++;
        $tpl = $templates[($i - 1) % count($templates)];
        // try to extract month/year from original title
        if (preg_match('/Event Masa Depan\s+([A-Za-z]{3}\s+\d{4})/i', $r['title'], $m)) {
            $suffix = ' ' . $m[1];
        } else {
            $suffix = '';
        }
        $newTitle = $tpl . $suffix . ' #' . $i;
        $upd->execute([$newTitle, $r['id']]);
        echo "Renamed [{$r['id']}] '{$r['title']}' -> '{$newTitle}'\n";
    }

    echo "Done renaming events.\n";
    exit(0);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
