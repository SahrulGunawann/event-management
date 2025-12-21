<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../services/NotificationService.php';



$db = getDBConnection();
$ns = new NotificationService();

$argv_options = [];
foreach ($argv as $a) {
    if (strpos($a, '--') === 0) {
        $p = explode('=', $a, 2);
        $key = substr($p[0], 2);
        $val = $p[1] ?? true;
        $argv_options[$key] = $val;
    }
}

$total = 0;


$hours = isset($argv_options['hours']) ? intval($argv_options['hours']) : 24;

if (!empty($argv_options['event'])) {
    $eventId = intval($argv_options['event']);
    $stmt = $db->prepare('SELECT id, title, start_date FROM events WHERE id = ? AND status = "published"');
    $stmt->execute([$eventId]);
    $e = $stmt->fetch();
    if ($e) {
        echo "Running reminder for event {$e['id']} ({$e['title']})\n";
        $hours = isset($argv_options['hours']) ? intval($argv_options['hours']) : 24;
        if (!empty($argv_options['dry-run'])) {
            
            require_once __DIR__ . '/../models/Event.php';
            $ep = new EventParticipant();
            $parts = $ep->getParticipants($e['id']);
            echo "Dry-run: participants to notify (count=" . count($parts) . "):\n";
            foreach ($parts as $p) {
                echo "- user_id={$p['user_id']} name={$p['full_name']} email={$p['email']}\n";
            }
        } else {
            $sent = $ns->sendEventReminder($e['id'], $hours);
            echo "Sent reminders: $sent\n";
            $total += $sent;
        }
    } else {
        echo "Event not found or not published: $eventId\n";
    }

} else {
    
    
    
    if (!empty($argv_options['today']) || !empty($argv_options['on-day'])) {
        $tz = new DateTimeZone(date_default_timezone_get());
        $startOfDay = new DateTime('today', $tz);
        $endOfDay = clone $startOfDay;
        $endOfDay->setTime(23, 59, 59);

        $stmt = $db->prepare('SELECT id, title, start_date FROM events WHERE status = "published" AND start_date BETWEEN ? AND ?');
        $stmt->execute([$startOfDay->format('Y-m-d H:i:s'), $endOfDay->format('Y-m-d H:i:s')]);
        $events = $stmt->fetchAll();

    } else {
        $hours = isset($argv_options['hours']) ? intval($argv_options['hours']) : 24;
        $now = new DateTime('now', new DateTimeZone(date_default_timezone_get()));
        $from = clone $now;
        $from->modify('+' . max(0, $hours - 1) . ' hours');
        $to = clone $now;
        $to->modify('+' . ($hours + 1) . ' hours');

        $stmt = $db->prepare('SELECT id, title, start_date FROM events WHERE status = "published" AND start_date BETWEEN ? AND ?');
        $stmt->execute([$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);
        $events = $stmt->fetchAll();
    }

    foreach ($events as $e) {
        try {
            if (!empty($argv_options['dry-run'])) {
                require_once __DIR__ . '/../models/Event.php';
                $ep = new EventParticipant();
                $parts = $ep->getParticipants($e['id']);
                echo "Dry-run: event {$e['id']} ({$e['title']}) participants count=" . count($parts) . "\n";
                foreach ($parts as $p) {
                    echo "- user_id={$p['user_id']} name={$p['full_name']} email={$p['email']}\n";
                }
            } else {
                $sent = $ns->sendEventReminder($e['id'], $hours);
                echo "Sent reminders for event {$e['id']} ({$e['title']}): $sent\n";
                $total += $sent;
            }
        } catch (Exception $ex) {
            error_log('Reminder send failed for event ' . $e['id'] . ': ' . $ex->getMessage());
        }
    }
}

echo "Total reminders sent: $total\n";

?>