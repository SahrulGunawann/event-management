<?php
require_once __DIR__ . '/../config/config.php';

class GoogleService {
    private $db;
    private $clientId;
    private $clientSecret;
    private $redirectUri;

    public function __construct($db = null) {
        $this->db = $db ?: getDBConnection();
        $cfg = Config::get('api')['google_calendar'] ?? [];
        $this->clientId = $cfg['client_id'] ?? null;
        $this->clientSecret = $cfg['client_secret'] ?? null;
        $this->redirectUri = $cfg['redirect_uri'] ?? null;

        
        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (file_exists($autoload)) {
            require_once $autoload;
        }
    }

    private function getAvailableColumns(): array {
        $colsStmt = $this->db->query("SHOW COLUMNS FROM google_tokens");
        $cols = $colsStmt->fetchAll();
        return array_map(function($r){ return $r['Field']; }, $cols);
    }

    public function getTokenRowForUser(int $userId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM google_tokens WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function updateTokenRow(int $id, array $fields): bool {
        if (empty($fields)) return false;
        $available = $this->getAvailableColumns();
        $set = [];
        $params = [];
        foreach ($fields as $k => $v) {
            if (in_array($k, $available, true)) {
                $set[] = "$k = ?";
                $params[] = $v;
            }
        }
        if (empty($set)) return false;
        $sql = 'UPDATE google_tokens SET ' . implode(', ', $set) . ' WHERE id = ?';
        $params[] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    private function insertTokenRow(array $fields): bool {
        $available = $this->getAvailableColumns();
        $cols = [];
        $place = [];
        $params = [];
        foreach ($fields as $k => $v) {
            if (in_array($k, $available, true)) {
                $cols[] = $k;
                $place[] = '?';
                $params[] = $v;
            }
        }
        if (empty($cols)) return false;
        $sql = 'INSERT INTO google_tokens (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $place) . ')';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    private function log(string $msg): void {
        try {
            $path = __DIR__ . '/../logs/google_sync.log';
            @file_put_contents($path, date('c') . ' ' . $msg . PHP_EOL, FILE_APPEND | LOCK_EX);
        } catch (Throwable $t) {
            
        }
    }

    public function refreshAccessTokenIfNeeded(array $row): ?array {
        if (empty($row)) return null;

        $now = time();
        $expiresAt = null;
        if (!empty($row['expires_at'])) {
            $expiresAt = strtotime($row['expires_at']);
        }

        
        if ($expiresAt !== null && $expiresAt > ($now + 30)) {
            return $row;
        }

        
        $refreshToken = $row['refresh_token'] ?? ($row['refreshToken'] ?? null);
        if (empty($refreshToken)) {
            $this->log('No refresh_token available for google_tokens id=' . ($row['id'] ?? 'unknown'));
            return $row;
        }

        if (!class_exists('Google_Client')) {
            $this->log('google/apiclient not available; cannot refresh token');
            return $row;
        }

        $client = new Google_Client();
        if ($this->clientId) $client->setClientId($this->clientId);
        if ($this->clientSecret) $client->setClientSecret($this->clientSecret);
        if ($this->redirectUri) $client->setRedirectUri($this->redirectUri);
        $client->setAccessType('offline');

        try {
            $new = $client->fetchAccessTokenWithRefreshToken($refreshToken);
            if (empty($new) || !isset($new['access_token'])) {
                $this->log('Refresh failed for token id=' . ($row['id'] ?? 'unknown') . ' response=' . json_encode($new));
                return $row;
            }

            $update = [];
            $update['access_token'] = $new['access_token'];
            if (!empty($new['refresh_token'])) {
                $update['refresh_token'] = $new['refresh_token'];
            }
            if (!empty($new['expires_in'])) {
                $update['expires_at'] = date('Y-m-d H:i:s', time() + intval($new['expires_in']));
            }

            if (!empty($row['id'])) {
                $this->updateTokenRow($row['id'], $update);
            }

            
            return array_merge($row, $update);
        } catch (Exception $e) {
            $this->log('Exception refreshing token id=' . ($row['id'] ?? 'unknown') . ': ' . $e->getMessage());
            return $row;
        }
    }

    public function createEventForUser(int $userId, array $eventData): ?array {
        $row = $this->getTokenRowForUser($userId);
        if (!$row) {
            $this->log('No google_tokens row for user ' . $userId);
            return null;
        }

        
        $row = $this->refreshAccessTokenIfNeeded($row);

        $accessToken = $row['access_token'] ?? ($row['accessToken'] ?? null);
        if (empty($accessToken)) {
            $this->log('No access_token available after refresh for user ' . $userId);
            return null;
        }

        if (!class_exists('Google_Client') || !class_exists('Google_Service_Calendar')) {
            $this->log('google/apiclient not available; cannot create calendar event');
            return null;
        }

        $client = new Google_Client();
        if ($this->clientId) $client->setClientId($this->clientId);
        if ($this->clientSecret) $client->setClientSecret($this->clientSecret);
        if ($this->redirectUri) $client->setRedirectUri($this->redirectUri);
        
        $accessTokenData = null;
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

        $client->setAccessToken($accessTokenData);

        $svc = new Google_Service_Calendar($client);

        
        $gEvent = new Google_Service_Calendar_Event();
        $gEvent->setSummary($eventData['summary'] ?? ($eventData['title'] ?? 'Event'));
        if (!empty($eventData['description'])) {
            $gEvent->setDescription($eventData['description']);
        }

        
        $tz = $eventData['timezone'] ?? 'Asia/Jakarta';
        if (!empty($eventData['start']) && !empty($eventData['end'])) {
            $startDT = $this->normalizeDateTime($eventData['start'], $tz);
            $endDT = $this->normalizeDateTime($eventData['end'], $tz);
            if ($startDT['type'] === 'date') {
                $gEvent->setStart(new Google_Service_Calendar_EventDateTime(['date' => $startDT['value']]));
                $gEvent->setEnd(new Google_Service_Calendar_EventDateTime(['date' => $endDT['value']]));
            } else {
                $gEvent->setStart(new Google_Service_Calendar_EventDateTime(['dateTime' => $startDT['value'], 'timeZone' => $tz]));
                $gEvent->setEnd(new Google_Service_Calendar_EventDateTime(['dateTime' => $endDT['value'], 'timeZone' => $tz]));
            }
        }

        if (!empty($eventData['location'])) {
            $gEvent->setLocation($eventData['location']);
        }

        try {
            $created = $svc->events->insert('primary', $gEvent);
            $this->log('Created Google Calendar event for user=' . $userId . ' eventId=' . ($created->getId() ?? 'unknown'));
            return ['id' => $created->getId(), 'htmlLink' => $created->getHtmlLink() ?? null];
        } catch (Exception $e) {
            $this->log('Error creating calendar event for user=' . $userId . ': ' . $e->getMessage());
            return null;
        }
    }

    private function normalizeDateTime($input, $tz = 'UTC'): array {
        
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $input)) {
            return ['type' => 'date', 'value' => $input];
        }

        
        try {
            $d = new DateTime($input, new DateTimeZone($tz));
            return ['type' => 'dateTime', 'value' => $d->format(DateTime::ATOM)];
        } catch (Exception $e) {
            
            return ['type' => 'date', 'value' => substr($input,0,10)];
        }
    }
    
    public function getCachedData(string $apiName, string $cacheKey) {
        try {
            $stmt = $this->db->prepare("SELECT response_data FROM api_cache WHERE api_name = ? AND cache_key = ? AND expires_at > NOW()");
            $stmt->execute([$apiName, $cacheKey]);
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($r) {
                return json_decode($r['response_data'], true);
            }
            return null;
        } catch (Exception $e) {
            $this->log('Cache get error: ' . $e->getMessage());
            return null;
        }
    }

    public function cacheData(string $apiName, string $cacheKey, $data, int $ttl = 300) {
        try {
            
            $this->clearExpiredCache();

            $expiresAt = date('Y-m-d H:i:s', time() + $ttl);
            $this->db->prepare("DELETE FROM api_cache WHERE api_name = ? AND cache_key = ?")->execute([$apiName, $cacheKey]);
            $this->db->prepare("INSERT INTO api_cache (api_name, cache_key, response_data, expires_at) VALUES (?, ?, ?, ?)")->execute([
                $apiName,
                $cacheKey,
                json_encode($data),
                $expiresAt
            ]);

            
            try {
                $cfg = Config::get('cache', []);
                $max = intval($cfg['max_entries_per_api'] ?? 1000);
                if ($max > 0) {
                    $stmt = $this->db->prepare('SELECT COUNT(*) AS cnt FROM api_cache WHERE api_name = ?');
                    $stmt->execute([$apiName]);
                    $cnt = intval($stmt->fetchColumn() ?: 0);
                    if ($cnt > $max) {
                        $toDelete = $cnt - $max;
                        
                        $delSql = "DELETE FROM api_cache WHERE id IN (
                            SELECT id FROM (SELECT id FROM api_cache WHERE api_name = ? ORDER BY expires_at ASC, created_at ASC LIMIT ?) AS tmp
                        )";
                        $this->db->prepare($delSql)->execute([$apiName, $toDelete]);
                    }
                }
            } catch (Exception $e) {
                
                $this->log('Cache prune error for ' . $apiName . ': ' . $e->getMessage());
            }
            return true;
        } catch (Exception $e) {
            $this->log('Cache set error: ' . $e->getMessage());
            return false;
        }
    }

    public function clearExpiredCache(): bool {
        try {
            $stmt = $this->db->prepare('DELETE FROM api_cache WHERE expires_at <= NOW()');
            return $stmt->execute();
        } catch (Exception $e) {
            $this->log('Cache cleanup error: ' . $e->getMessage());
            return false;
        }
    }

    
    public function listEventsForUser(int $userId, array $optParams = [], int $ttl = 300): array {
        $cacheKey = 'google_events_' . $userId . '_' . md5(json_encode($optParams));
        $cached = $this->getCachedData('google_calendar_events', $cacheKey);
        if ($cached !== null) {
            return ['cached' => true, 'data' => $cached];
        }

        $row = $this->getTokenRowForUser($userId);
        if (!$row) return ['cached' => false, 'data' => []];
        $row = $this->refreshAccessTokenIfNeeded($row);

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

        try {
            $client = new Google_Client();
            if ($this->clientId) $client->setClientId($this->clientId);
            if ($this->clientSecret) $client->setClientSecret($this->clientSecret);
            if ($this->redirectUri) $client->setRedirectUri($this->redirectUri);
            $client->setAccessToken($accessTokenData);

            $svc = new Google_Service_Calendar($client);
            $events = $svc->events->listEvents('primary', $optParams);
            $arr = json_decode(json_encode($events), true);
            $this->cacheData('google_calendar_events', $cacheKey, $arr, $ttl);
            return ['cached' => false, 'data' => $arr];
        } catch (Exception $e) {
            $this->log('Error listing events for user=' . $userId . ': ' . $e->getMessage());
            return ['cached' => false, 'data' => []];
        }
    }

    
    public function listCalendarsForUser(int $userId, int $ttl = 300): array {
        $cacheKey = 'google_calendars_' . $userId;
        $cached = $this->getCachedData('google_calendar_list', $cacheKey);
        if ($cached !== null) {
            return ['cached' => true, 'data' => $cached];
        }

        $row = $this->getTokenRowForUser($userId);
        if (!$row) return ['cached' => false, 'data' => []];
        $row = $this->refreshAccessTokenIfNeeded($row);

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

        try {
            $client = new Google_Client();
            if ($this->clientId) $client->setClientId($this->clientId);
            if ($this->clientSecret) $client->setClientSecret($this->clientSecret);
            if ($this->redirectUri) $client->setRedirectUri($this->redirectUri);
            $client->setAccessToken($accessTokenData);

            $svc = new Google_Service_Calendar($client);
            $pageToken = null;
            $all = [];
            do {
                $opt = [];
                if ($pageToken) $opt['pageToken'] = $pageToken;
                $list = $svc->calendarList->listCalendarList($opt);
                $all[] = json_decode(json_encode($list), true);
                $pageToken = $list->getNextPageToken();
            } while ($pageToken);
            $this->cacheData('google_calendar_list', $cacheKey, $all, $ttl);
            return ['cached' => false, 'data' => $all];
        } catch (Exception $e) {
            $this->log('Error listing calendars for user=' . $userId . ': ' . $e->getMessage());
            return ['cached' => false, 'data' => []];
        }
    }
    
    public function clearCacheForUser(int $userId): bool {
        try {
            $listKey = 'google_calendars_' . $userId;
            $eventsPrefix = 'google_events_' . $userId . '_%';

            $this->db->prepare("DELETE FROM api_cache WHERE api_name = 'google_calendar_list' AND cache_key = ?")->execute([$listKey]);
            $this->db->prepare("DELETE FROM api_cache WHERE api_name = 'google_calendar_events' AND cache_key LIKE ?")->execute([$eventsPrefix]);
            return true;
        } catch (Exception $e) {
            $this->log('Error clearing cache for user=' . $userId . ': ' . $e->getMessage());
            return false;
        }
    }
}

?>