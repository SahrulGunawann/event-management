<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

if ($argc < 2) {
    echo "Usage: php scripts/list_google_calendars.php <user_id>\n";
    exit(1);
}

$userId = intval($argv[1]);

try {
    $db = getDBConnection();
    require_once __DIR__ . '/../services/GoogleService.php';

    $gs = new GoogleService($db);
    $row = $gs->getTokenRowForUser($userId);
    if (!$row) {
        echo "No google_tokens row for user $userId\n";
        exit(2);
    }

    $row = $gs->refreshAccessTokenIfNeeded($row);

    $accessToken = $row['access_token'] ?? ($row['accessToken'] ?? null);
    if (is_string($accessToken)) {
        $decoded = json_decode($accessToken, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $accessTokenData = $decoded;
        } else {
            $accessTokenData = ['access_token' => $accessToken];
        }
    } elseif (is_array($accessToken)) {
        $accessTokenData = $accessToken;
    } else {
        $accessTokenData = ['access_token' => (string)$accessToken];
    }

    $gs = new GoogleService($db);
    $cacheCfg = Config::get('cache', []);
    $ttl = intval($cacheCfg['google_calendar_list_ttl'] ?? 300);
    $res = $gs->listCalendarsForUser($userId, $ttl);
    $fromCache = $res['cached'] ?? false;
    $data = $res['data'] ?? [];

    echo "Calendars for user $userId [from cache=" . ($fromCache ? 'yes' : 'no') . "] (TTL={$ttl}s):\n";
    if (empty($data)) {
        echo "  (no calendars)\n";
        exit(0);
    }

    
    foreach ($data as $page) {
        $items = $page['items'] ?? [];
        foreach ($items as $c) {
            echo "- id: " . ($c['id'] ?? '') . "\n";
            echo "  summary: " . ($c['summary'] ?? '') . "\n";
            echo "  primary: " . (!empty($c['primary']) ? 'yes' : 'no') . "\n";
            echo "  selected: " . (!empty($c['selected']) ? 'yes' : 'no') . "\n";
            echo "  accessRole: " . ($c['accessRole'] ?? '') . "\n\n";
        }
    }

    exit(0);

} catch (Exception $e) {
    echo "Error listing calendars: " . $e->getMessage() . "\n";
    exit(3);
}