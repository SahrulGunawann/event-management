<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../services/NotificationService.php';

$logFile = __DIR__ . '/../logs/broadcast_event.log';
@mkdir(dirname($logFile), 0755, true);

function logLine($msg)
{
    global $logFile;
    @file_put_contents($logFile, date('c') . ' ' . $msg . PHP_EOL, FILE_APPEND | LOCK_EX);
}

try {
    $eventId = isset($argv[1]) ? intval($argv[1]) : 0;
    if ($eventId <= 0) {
        throw new Exception('Missing event_id argument');
    }

    $db = getDBConnection();
    
    $stmt = $db->prepare('SELECT e.*, u.full_name AS organizer_name FROM events e LEFT JOIN users u ON e.organizer_id = u.id WHERE e.id = ? LIMIT 1');
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();
    if (!$event) {
        throw new Exception('Event not found for id=' . $eventId);
    }
    
    $userStmt = $db->prepare('SELECT id, full_name, username, email FROM users WHERE id != ?');
    $userStmt->execute([$event['organizer_id']]);
    $users = $userStmt->fetchAll();

    $ns = new NotificationService($db);

    $title = 'Event baru: ' . ($event['title'] ?? 'Event');
    $when = !empty($event['start_date']) ? date('d M Y H:i', strtotime($event['start_date'])) : 'Jadwal belum ditentukan';
    $location = $event['location'] ?? '';
    $pushMsg = "Ada event baru yang mungkin menarik untukmu.\n" .
               "Judul: {$event['title']}\n" .
               "Waktu: {$when}\n" .
               (!empty($location) ? "Lokasi: {$location}\n" : '') .
               "Silakan buka detail event untuk mendaftar.";

    $appBase = Config::get('app')['base_url'] ?? (defined('APP_BASE_URL') ? APP_BASE_URL : '');
    if ($appBase && substr($appBase, -1) !== '/') $appBase .= '/';
    $eventUrl = ($appBase ? rtrim($appBase, '/') : '') . '/events/view.php?id=' . urlencode($eventId);
    $emailMsg = '<p>Halo,</p>' .
                '<p>Kami baru saja mempublikasikan acara baru yang mungkin menarik untuk Anda:</p>' .
                '<p><strong>' . htmlspecialchars($event['title']) . '</strong><br/>' .
                'Waktu: ' . htmlspecialchars($when) . '<br/>' .
                (!empty($location) ? 'Lokasi: ' . htmlspecialchars($location) . '<br/>' : '') .
                '</p>' .
                '<p>Silahkan cek link di bawah untuk melihat detailnya dan mendaftar:</p>' .
                '<p><a href="' . htmlspecialchars($eventUrl) . '">' . htmlspecialchars($eventUrl) . '</a></p>' .
                '<p>Terima kasih.</p>';

    $sent = 0;
    foreach ($users as $u) {
        try {
            $ns->createNotification($u['id'], $title, $pushMsg, 'announcement', $eventId, 'both', $emailMsg);
            $sent++;
        } catch (Exception $e) {
            logLine('Failed to notify user ' . $u['id'] . ': ' . $e->getMessage());
        }
    }

    logLine("Broadcast done for event {$eventId}, sent={$sent}");
} catch (Exception $e) {
    logLine('Error: ' . $e->getMessage());
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}