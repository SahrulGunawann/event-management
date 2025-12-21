<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Event.php';

$eventId = 71;
try {
    $e = new Event();
    $ev = $e->getById($eventId);
    if (!$ev) {
        echo "Event $eventId not found\n";
        exit(2);
    }

    $data = [
        'title' => ($ev['title'] ?? 'Event') . ' [SYNC TEST ' . date('YmdHis') . ']',
        'description' => $ev['description'] ?? '',
        'category_id' => $ev['category_id'] ?? null,
        'location' => $ev['location'] ?? null,
        'max_participants' => $ev['max_participants'] ?? null,
        'start_date' => $ev['start_date'] ?? null,
        'end_date' => $ev['end_date'] ?? null,
        'registration_deadline' => $ev['registration_deadline'] ?? null,
        'image' => $ev['image'] ?? null,
        'status' => $ev['status'] ?? null,
        'event_type' => $ev['event_type'] ?? null,
        'meeting_link' => $ev['meeting_link'] ?? null,
    ];

    $ok = $e->update($eventId, $data);
    echo "update ok: " . ($ok ? '1' : '0') . "\n";
} catch (Throwable $t) {
    echo "Error: " . $t->getMessage() . "\n";
    exit(3);
}
