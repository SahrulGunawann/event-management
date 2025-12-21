<?php
/**
 * Seed simple dummy data for development.
 * Usage (safe): php scripts/seed_dummy.php
 * To force seeding on non-empty DB: php scripts/seed_dummy.php --force
 */
require_once __DIR__ . '/../config/config.php';

function hashpw($pw) { return password_hash($pw, PASSWORD_DEFAULT); }

try {
    $db = getDBConnection();

    // check users count
    $u = $db->query('SELECT COUNT(*) as cnt FROM users')->fetch();
    $userCount = intval($u['cnt'] ?? 0);
    $force = in_array('--force', $GLOBALS['argv']);
    if ($userCount > 0 && !$force) {
        echo "Database already has users ({$userCount}). Run with --force to seed anyway.\n";
        exit(0);
    }

    echo "Seeding dummy data...\n";
    $db->beginTransaction();

    // Insert categories
    $cats = [
        ['Seminar','Academic seminars and workshops','#007bff'],
        ['Workshop','Hands-on training sessions','#28a745'],
        ['Competition','Various competitions and contests','#dc3545']
    ];
    $insCat = $db->prepare('INSERT INTO event_categories (name, description, color) VALUES (?, ?, ?)');
    foreach ($cats as $c) $insCat->execute($c);

    // Insert users (admin, organizer, participant)
    $insUser = $db->prepare('INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)');
    // Use configured email from .env for admin when available
    $envAdminEmail = getenv('SMTP_USER') ?: getenv('EMAIL_FROM') ?: 'admin@local.test';
    $insUser->execute(['admin', $envAdminEmail, hashpw('admin123'), 'Admin User','admin']);
    $insUser->execute(['organizer','organizer@local.test', hashpw('organizer123'), 'Organizer One','user']);
    $insUser->execute(['participant','participant@local.test', hashpw('participant123'), 'Participant One','user']);

    $adminId = $db->lastInsertId();
    // organizer and participant ids can be computed
    $ids = $db->query("SELECT id, username FROM users WHERE username IN ('admin','organizer','participant')")->fetchAll(PDO::FETCH_ASSOC);
    $map = [];
    foreach ($ids as $r) $map[$r['username']] = $r['id'];

    $organizerId = $map['organizer'] ?? $map['admin'];
    $participantId = $map['participant'] ?? $map['admin'];

    // Insert events
    $insEv = $db->prepare('INSERT INTO events (title, description, category_id, organizer_id, location, max_participants, start_date, end_date, registration_deadline, status, event_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $now = new DateTime();
    $start = $now->modify('+3 days')->format('Y-m-d 09:00:00');
    $end = (new DateTime($start))->modify('+4 hours')->format('Y-m-d H:i:s');
    $deadline = (new DateTime($start))->modify('-1 day')->format('Y-m-d 23:59:59');

    $insEv->execute(['Intro to PHP', 'Workshop: belajar PHP dasar', 2, $organizerId, 'Lab 1', 50, $start, $end, $deadline, 'published', 'offline']);
    $insEv->execute(['Design Sprint', 'Seminar desain dan prototyping', 1, $organizerId, 'Ruang 101', 80, $start, $end, $deadline, 'published', 'offline']);

    // map event ids
    $evRows = $db->query("SELECT id FROM events ORDER BY id DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
    $evIds = array_map(function($r){ return $r['id']; }, $evRows);

    // Insert participant registrations
    $insPart = $db->prepare('INSERT INTO event_participants (event_id, user_id, status) VALUES (?, ?, ?)');
    foreach ($evIds as $eid) {
        $insPart->execute([$eid, $participantId, 'registered']);
    }

    // Insert a notification sample
    $insNotif = $db->prepare('INSERT INTO notifications (user_id, title, message, type, sent_via, status) VALUES (?, ?, ?, ?, ?, ?)');
    $insNotif->execute([$participantId, 'Selamat datang', 'Akun Anda telah dibuat untuk testing.', 'announcement', 'both', 'sent']);

    $db->commit();
    echo "Seeding finished. Inserted users, categories, events, participants.\n";
    exit(0);

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    echo "Error seeding data: " . $e->getMessage() . "\n";
    exit(1);
}
