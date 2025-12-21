<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

class ApiClientEvent {
    private $db;
    private $eventbriteApiKey;
    private $baseUrl;
    
    public function __construct() {
        $this->db = getDBConnection();
        $this->eventbriteApiKey = Config::get('api')['eventbrite']['api_key'];
        $this->baseUrl = Config::get('api')['eventbrite']['base_url'];
    }
    
    public function fetchFromEventbrite($keyword = '', $location = '') {
        try {
            $cacheKey = "eventbrite_" . md5($keyword . $location);
            $cached = $this->getCachedData('eventbrite', $cacheKey);
            
            if ($cached) {
                return $cached;
            }
            
            
            $url = $this->baseUrl . '/events/search/';
            $params = [];
            
            if (!empty($keyword)) {
                $params['q'] = $keyword;
            }
            
            if (!empty($location)) {
                $params['location.address'] = $location;
            }
            
            
            $params['expand'] = 'venue';
            $params['size'] = 10; 
            
            $url .= '?' . http_build_query($params);
            
            list($httpCode, $response, $error) = $this->httpGetWithHeaders($url, [
                'Authorization: Bearer ' . $this->eventbriteApiKey,
                'Content-Type: application/json'
            ]);

            if ($error) {
                throw new Exception("HTTP request error: " . $error);
            }

            if ($httpCode !== 200) {
                $errorMessage = "Eventbrite API request failed with status: $httpCode";
                
                switch ($httpCode) {
                    case 401:
                        $errorMessage .= " (Invalid API key)";
                        break;
                    case 403:
                        $errorMessage .= " (Access forbidden)";
                        break;
                    case 404:
                        $errorMessage .= " (Endpoint not found)";
                        break;
                    case 429:
                        $errorMessage .= " (Rate limit exceeded)";
                        break;
                    case 500:
                        $errorMessage .= " (Server error)";
                        break;
                }
                
                throw new Exception($errorMessage);
            }
            
            $data = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Invalid JSON response: " . json_last_error_msg());
            }
            
            
            $this->cacheData('eventbrite', $cacheKey, $data, 3600);
            
            return $data;
            
        } catch (Exception $e) {
            throw new Exception("Error fetching from Eventbrite: " . $e->getMessage());
        }
    }
    
    public function getEventbriteEventDetails($eventbriteId) {
        try {
            $cacheKey = "eventbrite_event_$eventbriteId";
            $cached = $this->getCachedData('eventbrite', $cacheKey);
            
            if ($cached) {
                return $cached;
            }
            
            $url = $this->baseUrl . "/events/$eventbriteId/";
            $params = [
                'expand' => 'venue,category'
            ];
            
            $url .= '?' . http_build_query($params);
            
            list($httpCode, $response, $error) = $this->httpGetWithHeaders($url, [
                'Authorization: Bearer ' . $this->eventbriteApiKey,
                'Content-Type: application/json'
            ]);

            if ($error) {
                throw new Exception("HTTP request error: " . $error);
            }

            if ($httpCode !== 200) {
                throw new Exception("Failed to get Eventbrite event details: HTTP $httpCode");
            }
            
            $data = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Invalid JSON response: " . json_last_error_msg());
            }
            
            
            $this->cacheData('eventbrite', $cacheKey, $data, 1800);
            
            return $data;
            
        } catch (Exception $e) {
            throw new Exception("Error fetching Eventbrite event details: " . $e->getMessage());
        }
    }

    /**
     * Simple HTTP GET using file_get_contents stream context, returns [httpCode, body, error]
     */
    private function httpGetWithHeaders($url, $headers = []) {
        $opts = [
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", $headers),
                'timeout' => 30,
                'ignore_errors' => true,
                'user_agent' => 'Event-Management-System/1.0'
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ]
        ];

        $context = stream_context_create($opts);
        set_error_handler(function($severity, $message) {
            // capture warnings from file_get_contents
        });
        $body = @file_get_contents($url, false, $context);
        restore_error_handler();

        $httpCode = 0;
        $error = null;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $h) {
                if (preg_match('#HTTP/\d+\.\d+\s+(\d{3})#', $h, $m)) {
                    $httpCode = intval($m[1]);
                    break;
                }
            }
        }

        if ($body === false) {
            $error = 'Request failed';
        }

        return [$httpCode, $body, $error];
    }
    
    public function syncEventbriteEvent($eventbriteId, $organizerId) {
        try {
            
            $eventData = $this->getEventbriteEventDetails($eventbriteId);
            
            
            $mappedData = [
                'title' => $eventData['name']['text'] ?? 'Untitled Event',
                'description' => strip_tags($eventData['description']['text'] ?? ''),
                'category_id' => $this->mapEventbriteCategory($eventData['category_id'] ?? null),
                'organizer_id' => $organizerId,
                'location' => $this->getEventbriteLocation($eventData),
                'max_participants' => $eventData['capacity'] ?? null,
                'start_date' => date('Y-m-d H:i:s', strtotime($eventData['start']['utc'] ?? 'now')),
                'end_date' => date('Y-m-d H:i:s', strtotime($eventData['end']['utc'] ?? 'now')),
                'registration_deadline' => date('Y-m-d H:i:s', strtotime($eventData['start']['utc'] ?? 'now')),
                'image' => $eventData['logo']['url'] ?? '',
                'status' => 'published',
                'event_type' => ($eventData['online_event'] ?? false) ? 'online' : 'offline',
                'meeting_link' => ($eventData['online_event'] ?? false) ? ($eventData['url'] ?? '') : '',
                'eventbrite_id' => $eventbriteId
            ];
            
            
            $stmt = $this->db->prepare("SELECT id FROM events WHERE eventbrite_id = ?");
            $stmt->execute([$eventbriteId]);
            $existingEvent = $stmt->fetch();
            
            if ($existingEvent) {
                
                $sql = "UPDATE events SET title = ?, description = ?, category_id = ?, location = ?, 
                        max_participants = ?, start_date = ?, end_date = ?, registration_deadline = ?, 
                        image = ?, status = ?, event_type = ?, meeting_link = ?, updated_at = CURRENT_TIMESTAMP
                        WHERE eventbrite_id = ?";
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    $mappedData['title'],
                    $mappedData['description'],
                    $mappedData['category_id'],
                    $mappedData['location'],
                    $mappedData['max_participants'],
                    $mappedData['start_date'],
                    $mappedData['end_date'],
                    $mappedData['registration_deadline'],
                    $mappedData['image'],
                    $mappedData['status'],
                    $mappedData['event_type'],
                    $mappedData['meeting_link'],
                    $eventbriteId
                ]);
                
                return $existingEvent['id'];
            } else {
                
                $sql = "INSERT INTO events (title, description, category_id, organizer_id, location, 
                        max_participants, start_date, end_date, registration_deadline, image, status, 
                        event_type, meeting_link, eventbrite_id) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    $mappedData['title'],
                    $mappedData['description'],
                    $mappedData['category_id'],
                    $mappedData['organizer_id'],
                    $mappedData['location'],
                    $mappedData['max_participants'],
                    $mappedData['start_date'],
                    $mappedData['end_date'],
                    $mappedData['registration_deadline'],
                    $mappedData['image'],
                    $mappedData['status'],
                    $mappedData['event_type'],
                    $mappedData['meeting_link'],
                    $mappedData['eventbrite_id']
                ]);
                
                return $this->db->lastInsertId();
            }
            
        } catch (Exception $e) {
            throw new Exception("Error syncing Eventbrite event: " . $e->getMessage());
        }
    }
    
    private function mapEventbriteCategory($eventbriteCategoryId) {
        
        $categoryMap = [
            101 => 1, 
            102 => 1, 
            103 => 2, 
            104 => 4, 
            105 => 3, 
            106 => 7, 
            107 => 4, 
            108 => 6, 
            109 => 8, 
            110 => 6, 
            111 => 3, 
            112 => 7, 
            113 => 4, 
            114 => 2, 
            115 => 3, 
            116 => 6, 
            117 => 7, 
            118 => 4, 
        ];
        
        return $categoryMap[$eventbriteCategoryId] ?? 4; 
    }
    
    private function getEventbriteLocation($eventData) {
        if ($eventData['online_event'] ?? false) {
            return 'Online Event';
        }
        
        if (isset($eventData['venue'])) {
            $venue = $eventData['venue'];
            $location = [];
            
            if (!empty($venue['name'])) {
                $location[] = $venue['name'];
            }
            
            if (!empty($venue['address']['address_1'])) {
                $location[] = $venue['address']['address_1'];
            }
            
            if (!empty($venue['address']['city'])) {
                $location[] = $venue['address']['city'];
            }
            
            return implode(', ', $location);
        }
        
        return 'Location TBD';
    }
    
    public function cacheData($apiName, $cacheKey, $data, $ttl = 3600) {
        try {
            $expiresAt = date('Y-m-d H:i:s', time() + $ttl);
            
            
            $stmt = $this->db->prepare("DELETE FROM api_cache WHERE api_name = ? AND cache_key = ?");
            $stmt->execute([$apiName, $cacheKey]);
            
            
            $stmt = $this->db->prepare("INSERT INTO api_cache (api_name, cache_key, response_data, expires_at) VALUES (?, ?, ?, ?)");
            $stmt->execute([$apiName, $cacheKey, json_encode($data), $expiresAt]);
            
        } catch (Exception $e) {
            
            error_log("Cache error: " . $e->getMessage());
        }
    }
    
    public function getCachedData($apiName, $cacheKey) {
        try {
            $stmt = $this->db->prepare("SELECT response_data FROM api_cache WHERE api_name = ? AND cache_key = ? AND expires_at > NOW()");
            $stmt->execute([$apiName, $cacheKey]);
            $result = $stmt->fetch();
            
            if ($result) {
                return json_decode($result['response_data'], true);
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Cache retrieval error: " . $e->getMessage());
            return null;
        }
    }
    
    public function clearExpiredCache() {
        try {
            $stmt = $this->db->prepare("DELETE FROM api_cache WHERE expires_at <= NOW()");
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Cache cleanup error: " . $e->getMessage());
            return false;
        }
    }
}
?>