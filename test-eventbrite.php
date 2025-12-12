<?php
// Test Eventbrite API functionality - FIXED VERSION
require_once 'config.php';

echo "=== EVENTBRITE API TEST ===\n\n";

// Get API key from environment
$api_key = getenv('EVENTBRITE_API_KEY');

if (!$api_key) {
    echo "❌ EVENTBRITE_API_KEY not found in .env file\n";
    echo "\n💡 To get Eventbrite API key:\n";
    echo "1. Login to https://www.eventbrite.com/\n";
    echo "2. Go to Account Settings → Developer\n";
    echo "3. Create API Key\n";
    echo "4. Add to .env: EVENTBRITE_API_KEY=your_key_here\n\n";
    exit(1);
}

echo "🔑 API Key: " . substr($api_key, 0, 8) . "..." . substr($api_key, -4) . "\n\n";

// Test 1: Basic API connection with correct endpoint
echo "🧪 Testing API connection...\n";

// Use correct endpoint for user info
$test_url = "https://www.eventbriteapi.com/v3/users/me/";
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $test_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $api_key,
        'Content-Type: application/json'
    ],
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_USERAGENT => 'Event-Management-System/1.0'
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ Connection error: $error\n";
    echo "\n💡 Check your internet connection\n";
    exit(1);
}

echo "📡 HTTP Status: $http_code\n";

if ($http_code === 200) {
    echo "✅ API connection: SUCCESS\n";
    
    $user_data = json_decode($response, true);
    if (isset($user_data['id'])) {
        echo "👤 User ID: " . $user_data['id'] . "\n";
        echo "📧 Email: " . ($user_data['email'] ?? 'N/A') . "\n";
        echo "🏢 Name: " . ($user_data['name'] ?? 'N/A') . "\n";
    }
} else {
    echo "❌ API connection: FAILED\n";
    echo "Response: " . substr($response, 0, 200) . "...\n";
    
    if ($http_code === 401) {
        echo "\n💡 Invalid API key. Please check your EVENTBRITE_API_KEY\n";
        echo "   Make sure you're using a valid Eventbrite API key\n";
    } elseif ($http_code === 403) {
        echo "\n💡 API key doesn't have required permissions\n";
    } elseif ($http_code === 404) {
        echo "\n💡 API endpoint not found. This might be a temporary issue.\n";
    } elseif ($http_code === 429) {
        echo "\n💡 Rate limit exceeded. Please try again later.\n";
    }
    exit(1);
}

echo "\n🔍 Testing event search...\n";

// Test 2: Event search with correct parameters
echo "🧪 Testing event search...\n";

$search_url = "https://www.eventbriteapi.com/v3/events/search/";
$params = [
    'q' => 'workshop',
    'location.address' => 'New York',
    'size' => 5
];

$search_url .= '?' . http_build_query($params);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $search_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $api_key,
        'Content-Type: application/json'
    ],
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_USERAGENT => 'Event-Management-System/1.0'
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ Search error: $error\n";
    exit(1);
}

echo "📡 Search HTTP Status: $http_code\n";

if ($http_code === 200) {
    echo "✅ Event search: SUCCESS\n";
    
    $search_data = json_decode($response, true);
    $events = $search_data['events'] ?? [];
    
    echo "📊 Events found: " . count($events) . "\n\n";
    
    if (!empty($events)) {
        echo "📅 Sample events:\n";
        foreach (array_slice($events, 0, 3) as $i => $event) {
            echo "\n" . ($i + 1) . ". " . ($event['name']['text'] ?? 'No title') . "\n";
            echo "   📅 Date: " . ($event['start']['local'] ?? 'N/A') . "\n";
            echo "   📍 Location: " . (($event['venue']['name'] ?? 'Online') . ', ' . ($event['venue']['address']['city'] ?? 'N/A')) . "\n";
            echo "   🎫 Price: " . ($event['is_free'] ? 'Free' : ($event['ticket_availability']['minimum_ticket_price']['major_value'] ?? 'N/A') . ' ' . ($event['ticket_availability']['minimum_ticket_price']['currency'] ?? 'USD')) . "\n";
        }
    }
} else {
    echo "❌ Event search: FAILED\n";
    echo "Response: " . substr($response, 0, 200) . "...\n";
    
    if ($http_code === 400) {
        echo "\n💡 Invalid search parameters\n";
    } elseif ($http_code === 429) {
        echo "\n💡 Rate limit exceeded. Please try again later.\n";
    }
}

echo "\n🧪 Testing API Client class...\n";

// Test 3: ApiClientEvent class
if (file_exists('api/ApiClientEvent.php')) {
    try {
        require_once 'api/ApiClientEvent.php';
        $api_client = new ApiClientEvent();
        
        echo "✅ ApiClientEvent class loaded\n";
        
        // Test basic functionality
        echo "🧪 Testing fetchFromEventbrite method...\n";
        
        // Test with simple parameters
        $result = $api_client->fetchFromEventbrite('workshop', 'New York');
        
        if (isset($result['events'])) {
            echo "✅ fetchFromEventbrite: SUCCESS\n";
            echo "📊 Events returned: " . count($result['events']) . "\n";
        } else {
            echo "❌ fetchFromEventbrite: Invalid response format\n";
        }
        
        // Test cache functionality
        echo "🧪 Testing cache functionality...\n";
        $test_data = ['test' => 'data', 'timestamp' => time()];
        $cache_key = 'test_key_' . time();
        
        $api_client->cacheData('test_api', $cache_key, $test_data, 60);
        echo "✅ Cache write: SUCCESS\n";
        
        $cached_data = $api_client->getCachedData('test_api', $cache_key);
        if ($cached_data && $cached_data['test'] === 'data') {
            echo "✅ Cache read: SUCCESS\n";
        } else {
            echo "❌ Cache read: FAILED\n";
        }
        
    } catch (Exception $e) {
        echo "❌ ApiClientEvent test: " . $e->getMessage() . "\n";
        echo "\n💡 This might be due to:\n";
        echo "   - Database connection issues\n";
        echo "   - Missing database tables\n";
        echo "   - Incorrect API key format\n";
    }
} else {
    echo "❌ ApiClientEvent.php not found\n";
    echo "💡 Make sure the file exists in the api/ directory\n";
}

echo "\n=== EVENTBRITE API TEST COMPLETE ===\n";
echo "\n💡 Next steps:\n";
echo "1. If all tests pass, your Eventbrite integration is ready\n";
echo "2. You can now sync events from Eventbrite to your system\n";
echo "3. Use the admin panel to import Eventbrite events\n";
echo "4. Monitor API usage to avoid rate limits (1000 requests/hour)\n";
echo "\n🔧 Troubleshooting:\n";
echo "- If you get 401: Check your API key\n";
echo "- If you get 404: API endpoint might be down\n";
echo "- If you get 429: Rate limit exceeded, wait and retry\n";
echo "- If you get connection errors: Check internet/firewall\n";
?>