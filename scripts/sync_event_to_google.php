<?php
/**
 * Simple CLI helper to push an event to a user's Google Calendar using stored tokens.
 * Usage: php scripts/sync_event_to_google.php <event_id> <user_id>
 */
require_once __DIR__ . '/../config/config.php';

if ($argc < 3) {
    echo "Usage: php scripts/sync_event_to_google.php <event_id> <user_id>\n";
    exit(1);
}

$eventId = intval($argv[1]);
$userId = intval($argv[2]);

try {
    $db = getDBConnection();
    require_once __DIR__ . '/../models/Event.php';
    require_once __DIR__ . '/../services/GoogleService.php';

    $ev = new Event();
    $e = $ev->getById($eventId);
    if (!$e) {
        echo "Event not found: $eventId\n";
        exit(2);
    }

    $gs = new GoogleService($db);

    // Build event payload
    $payload = [
        'title' => $e['title'] ?? 'Event',
        'summary' => $e['title'] ?? 'Event',
        'description' => strip_tags($e['description'] ?? ''),
        'start' => $e['start_date'] ? substr($e['start_date'],0,19) : null,
        'end' => $e['end_date'] ? substr($e['end_date'],0,19) : null,
        'location' => $e['location'] ?? null,
        'timezone' => 'Asia/Jakarta'
    ];

    $res = $gs->createEventForUser($userId, $payload);
    if ($res) {
        echo "Created event: " . ($res['id'] ?? 'unknown') . " link: " . ($res['htmlLink'] ?? '') . "\n";
        exit(0);
    } else {
        echo "Failed to create event. Check logs/logs/google_sync.log for details.\n";
        exit(3);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(4);
}
