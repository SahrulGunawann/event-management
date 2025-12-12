<?php
require_once 'config.php';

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
            
            // Build search URL with proper parameters
            $url = $this->baseUrl . '/events/search/';
            $params = [];
            
            if (!empty($keyword)) {
                $params['q'] = $keyword;
            }
            
            if (!empty($location)) {
                $params['location.address'] = $location;
            }
            
            // Add default parameters
            $params['expand'] = 'venue';
            $params['size'] = 10; // Limit to 10 results
            
            $url .= '?' . http_build_query($params);
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->eventbriteApiKey,
                    'Content-Type: application/json'
                ],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_USERAGENT => 'Event-Management-System/1.0'
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new Exception("CURL error: " . $error);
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
            
            // Cache the response for 1 hour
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
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->eventbriteApiKey,
                    'Content-Type: application/json'
                ],
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_USERAGENT => 'Event-Management-System/1.0'
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new Exception("CURL error: " . $error);
            }
            
            if ($httpCode !== 200) {
                throw new Exception("Failed to get Eventbrite event details: HTTP $httpCode");
            }
            
            $data = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("Invalid JSON response: " . json_last_error_msg());
            }
            
            // Cache for 30 minutes
            $this->cacheData('eventbrite', $cacheKey, $data, 1800);
            
            return $data;
            
        } catch (Exception $e) {
            throw new Exception("Error fetching Eventbrite event details: " . $e->getMessage());
        }
    }
    
    public function syncEventbriteEvent($eventbriteId, $organizerId) {
        try {
            // First get event details from Eventbrite
            $eventData = $this->getEventbriteEventDetails($eventbriteId);
            
            // Map Eventbrite data to our format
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
            
            // Check if event already exists
            $stmt = $this->db->prepare("SELECT id FROM events WHERE eventbrite_id = ?");
            $stmt->execute([$eventbriteId]);
            $existingEvent = $stmt->fetch();
            
            if ($existingEvent) {
                // Update existing event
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
                // Create new event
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
        // Map Eventbrite categories to our local categories
        $categoryMap = [
            101 => 1, // Business -> Seminar
            102 => 1, // Science & Tech -> Seminar
            103 => 2, // Music & Audio -> Workshop
            104 => 4, // Film, Media & Entertainment -> Cultural
            105 => 3, // Sports & Fitness -> Sports
            106 => 7, // Health & Wellness -> Career
            107 => 4, // Food & Drink -> Cultural
            108 => 6, // Charity & Causes -> Social
            109 => 8, // Family & Education -> Volunteer
            110 => 6, // Seasonal & Holiday -> Social
            111 => 3, // Government & Politics -> Sports
            112 => 7, // Fashion -> Career
            113 => 4, // Home & Lifestyle -> Cultural
            114 => 2, // Auto, Boat & Air -> Workshop
            115 => 3, // Hobbies -> Sports
            116 => 6, // School Activities -> Social
            117 => 7, // Community -> Career
            118 => 4, // Other -> Cultural
        ];
        
        return $categoryMap[$eventbriteCategoryId] ?? 4; // Default to Cultural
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
            
            // Delete existing cache entry
            $stmt = $this->db->prepare("DELETE FROM api_cache WHERE api_name = ? AND cache_key = ?");
            $stmt->execute([$apiName, $cacheKey]);
            
            // Insert new cache entry
            $stmt = $this->db->prepare("INSERT INTO api_cache (api_name, cache_key, response_data, expires_at) VALUES (?, ?, ?, ?)");
            $stmt->execute([$apiName, $cacheKey, json_encode($data), $expiresAt]);
            
        } catch (Exception $e) {
            // Log error but don't throw - caching shouldn't break the main functionality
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