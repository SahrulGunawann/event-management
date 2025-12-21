<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

if ($argc < 2) {
    echo "Usage: php scripts/list_google_events.php <user_id>\n";
    exit(1);
}

$userId = intval($argv[1]);

try {
    $db = getDBConnection();
    require_once __DIR__ . '/../services/GoogleService.php';

    $gs = new GoogleService($db);
    $optParams = [
        'maxResults' => 20,
        'orderBy' => 'startTime',
        'singleEvents' => true,
        'timeMin' => date(DateTime::ATOM, strtotime('-1 month'))
    ];

    $cacheCfg = Config::get('cache', []);
    $ttl = intval($cacheCfg['google_calendar_events_ttl'] ?? 300);
    $res = $gs->listEventsForUser($userId, $optParams, $ttl);
    $fromCache = $res['cached'] ?? false;
    $eventsArr = $res['data'] ?? [];

    if (empty($eventsArr) || empty($eventsArr['items'])) {
        echo ($fromCache ? "No events found in primary calendar (from cache).\n" : "No events found in primary calendar.\n");
        exit(0);
    }

    echo "Events (showing up to 20) [from cache=" . ($fromCache ? 'yes' : 'no') . "] (TTL={$ttl}s):\n";
    foreach ($eventsArr['items'] as $it) {
        $start = $it['start'] ?? [];
        $s = $start['dateTime'] ?? ($start['date'] ?? '');
        $end = $it['end'] ?? [];
        $e = $end['dateTime'] ?? ($end['date'] ?? '');
        $creator = $it['creator'] ?? [];
        $org = $it['organizer'] ?? [];
        echo "- summary: " . ($it['summary'] ?? '(no title)') . "\n";
        echo "  id: " . ($it['id'] ?? '') . "\n";
        echo "  start: $s  end: $e\n";
        echo "  creator: " . ($creator['email'] ?? 'unknown') . "\n";
        echo "  organizer: " . ($org['email'] ?? 'unknown') . "\n";
        echo "  htmlLink: " . ($it['htmlLink'] ?? '') . "\n\n";
    }

    exit(0);

} catch (Exception $e) {
    echo "Error listing events: " . $e->getMessage() . "\n";
    exit(3);
}