<?php
/**
 * Seed an additional batch of future events with varied realistic titles.
 * Usage: php scripts/seed_more_events_batch2.php
 */
require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();

    // pick an organizer
    $row = $db->query("SELECT id FROM users WHERE username = 'organizer' LIMIT 1")->fetch();
    if (!$row) $row = $db->query('SELECT id FROM users ORDER BY id LIMIT 1')->fetch();
    if (!$row) throw new Exception('No users available to assign as organizer.');
    $organizerId = intval($row['id']);

    $cats = $db->query('SELECT id FROM event_categories ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
    if (empty($cats)) throw new Exception('No categories found.');

    $tz = new DateTimeZone('Asia/Jakarta');
    $now = new DateTime('now', $tz);

    // Create 6 more events spaced monthly starting after latest existing event
    $latest = $db->query('SELECT MAX(start_date) AS m FROM events')->fetchColumn();
    $startRef = $latest ? new DateTime($latest, $tz) : $now;
    $startRef->modify('+1 month');

    $titles = [
        'Workshop React & Next.js',
        'Seminar Machine Learning',
        'Web Accessibility Bootcamp',
        'DevOps for Beginners',
        'Mobile App Rapid Prototyping',
        'Data Visualization with Python'
    ];

    $ins = $db->prepare('INSERT INTO events (title, description, category_id, organizer_id, location, max_participants, start_date, end_date, registration_deadline, status, event_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $db->beginTransaction();
    for ($i = 0; $i < count($titles); $i++) {
        $s = (clone $startRef)->modify('+' . $i . ' month');
        $day = min(10 + $i * 2, 28);
        $s->setDate((int)$s->format('Y'), (int)$s->format('m'), $day)->setTime(9,0,0);
        $e = (clone $s)->modify('+4 hours');
        $dln = (clone $s)->modify('-1 day')->setTime(23,59,59);
        $title = $titles[$i] . ' ' . $s->format('M Y');

        // pick a category round-robin
        $catId = $cats[$i % count($cats)];

        // skip if title exists
        $cnt = $db->prepare('SELECT COUNT(*) FROM events WHERE title = ?');
        $cnt->execute([$title]);
        if (intval($cnt->fetchColumn() ?: 0) > 0) {
            echo "Skipping existing: $title\n";
            continue;
        }

        $ins->execute([$title, $titles[$i] . ' — full-day program', $catId, $organizerId, 'Auditorium', 200, $s->format('Y-m-d H:i:s'), $e->format('Y-m-d H:i:s'), $dln->format('Y-m-d H:i:s'), 'published', 'offline']);
        echo "Inserted: $title (" . $s->format('Y-m-d') . ")\n";
    }
    $db->commit();

    echo "Batch2 seeding complete.\n";
    exit(0);

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    echo 'Error: ' . $e->getMessage() . "\n";
    exit(1);
}
