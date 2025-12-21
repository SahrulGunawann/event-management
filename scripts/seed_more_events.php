<?php
/**
 * Seed additional future events (months not passed yet).
 * Usage: php scripts/seed_more_events.php
 */
require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();

    // find an organizer user (prefer username 'organizer')
    $row = $db->query("SELECT id FROM users WHERE username = 'organizer' LIMIT 1")->fetch();
    if (!$row) {
        $row = $db->query('SELECT id FROM users ORDER BY id LIMIT 1')->fetch();
    }
    if (!$row) {
        throw new Exception('No users available to assign as organizer.');
    }
    $organizerId = intval($row['id']);

    // get some category ids to use
    $cats = $db->query('SELECT id FROM event_categories ORDER BY id LIMIT 5')->fetchAll(PDO::FETCH_COLUMN);
    if (empty($cats)) {
        throw new Exception('No categories found.');
    }

    $tz = new DateTimeZone('Asia/Jakarta');
    $now = new DateTime('now', $tz);

    // Build 6 events across the next months with realistic titles
    $events = [];
    $titleTemplates = [
        'Webinar Cloud Computing',
        'Workshop Data Science',
        'Seminar UX Design',
        'Hackathon Mini',
        'Pelatihan DevOps',
        'Kompetisi UI/UX'
    ];
    for ($i = 1; $i <= 6; $i++) {
        $start = (clone $now)->modify("first day of +{$i} month")->setTime(10,0,0);
        // push day offset so they don't all collide: use day = min(5 + i*3, 28)
        $day = min(5 + $i * 3, 28);
        $start->setDate((int)$start->format('Y'), (int)$start->format('m'), $day);
        $end = (clone $start)->modify('+3 hours');
        $deadline = (clone $start)->modify('-1 day')->setTime(23,59,59);
        $tpl = $titleTemplates[($i - 1) % count($titleTemplates)];
        $events[] = [
            'title' => $tpl . ' ' . $start->format('M Y') . ' #' . $i,
            'description' => $tpl . ' — acara dijadwalkan pada ' . $start->format('Y-m-d'),
            'category_id' => $cats[$i % count($cats)],
            'organizer_id' => $organizerId,
            'location' => 'Ruang ' . (100 + $i),
            'max_participants' => 100,
            'start_date' => $start->format('Y-m-d H:i:s'),
            'end_date' => $end->format('Y-m-d H:i:s'),
            'registration_deadline' => $deadline->format('Y-m-d H:i:s'),
            'status' => 'published',
            'event_type' => 'offline'
        ];
    }

    $ins = $db->prepare('INSERT INTO events (title, description, category_id, organizer_id, location, max_participants, start_date, end_date, registration_deadline, status, event_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $db->beginTransaction();
    foreach ($events as $e) {
        // avoid duplicate title
        $check = $db->prepare('SELECT COUNT(*) AS cnt FROM events WHERE title = ?');
        $check->execute([$e['title']]);
        $c = intval($check->fetchColumn() ?: 0);
        if ($c > 0) {
            echo "Skipping existing: {$e['title']}\n";
            continue;
        }
        $ins->execute([
            $e['title'], $e['description'], $e['category_id'], $e['organizer_id'], $e['location'], $e['max_participants'], $e['start_date'], $e['end_date'], $e['registration_deadline'], $e['status'], $e['event_type']
        ]);
        echo "Inserted: " . $e['title'] . " (" . $e['start_date'] . ")\n";
    }
    $db->commit();

    echo "Done seeding additional future events.\n";
    exit(0);
} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
