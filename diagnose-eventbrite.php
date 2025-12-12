<?php
// Quick diagnostic script to identify Eventbrite API issues
require_once 'config.php';

echo "=== EVENTBRITE API DIAGNOSTIC ===\n\n";

// Step 1: Check if .env file exists and is readable
echo "🔍 Step 1: Checking .env file...\n";
if (file_exists('.env')) {
    echo "✅ .env file exists\n";
    
    // Load .env manually to check
    $env_content = file_get_contents('.env');
    if (strpos($env_content, 'EVENTBRITE_API_KEY') !== false) {
        echo "✅ EVENTBRITE_API_KEY found in .env\n";
        
        // Extract the key
        preg_match('/EVENTBRITE_API_KEY=(.+)/', $env_content, $matches);
        if (isset($matches[1])) {
            $api_key = trim($matches[1]);
            if (!empty($api_key)) {
                echo "✅ API key is set: " . substr($api_key, 0, 8) . "..." . substr($api_key, -4) . "\n";
                echo "📏 Key length: " . strlen($api_key) . " characters\n";
                
                if (strlen($api_key) < 20) {
                    echo "⚠️  API key seems too short (should be 60+ characters)\n";
                }
            } else {
                echo "❌ API key is empty\n";
            }
        } else {
            echo "❌ Could not extract API key from .env\n";
        }
    } else {
        echo "❌ EVENTBRITE_API_KEY not found in .env\n";
    }
} else {
    echo "❌ .env file not found\n";
    echo "💡 Please copy .env.example to .env and configure it\n";
}

echo "\n🔍 Step 2: Testing environment variable loading...\n";
// Test getenv function
$env_api_key = getenv('EVENTBRITE_API_KEY');
if ($env_api_key) {
    echo "✅ getenv() can read EVENTBRITE_API_KEY\n";
} else {
    echo "❌ getenv() cannot read EVENTBRITE_API_KEY\n";
    echo "💡 This might be a server configuration issue\n";
}

echo "\n🔍 Step 3: Testing basic network connectivity...\n";
// Test basic connectivity to Eventbrite
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => 'https://www.eventbriteapi.com/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_NOBODY => true
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ Network error: $error\n";
} else {
    echo "✅ Network connectivity to Eventbrite: OK (HTTP $http_code)\n";
}

echo "\n🔍 Step 4: Testing API endpoint directly...\n";
if (!empty($api_key)) {
    // Test with a simple endpoint
    $test_url = 'https://www.eventbriteapi.com/v3/system/timezone/';
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $test_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $api_key,
            'Content-Type: application/json'
        ]
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "❌ API request error: $error\n";
    } else {
        echo "📡 API request HTTP status: $http_code\n";
        
        if ($http_code === 200) {
            echo "✅ API endpoint responding correctly\n";
            $data = json_decode($response, true);
            if (isset($data['timezone'])) {
                echo "✅ API response format is valid\n";
                echo "🌍 Server timezone: " . $data['timezone'] . "\n";
            }
        } else {
            echo "❌ API endpoint returned error\n";
            echo "Response: " . substr($response, 0, 200) . "...\n";
            
            // Provide specific advice based on status code
            switch ($http_code) {
                case 401:
                    echo "💡 401 Unauthorized: API key is invalid or expired\n";
                    echo "   Please check your API key in Eventbrite dashboard\n";
                    break;
                case 403:
                    echo "💡 403 Forbidden: API key doesn't have required permissions\n";
                    break;
                case 404:
                    echo "💡 404 Not Found: API endpoint doesn't exist\n";
                    echo "   This might be a temporary Eventbrite issue\n";
                    break;
                case 429:
                    echo "💡 429 Too Many Requests: Rate limit exceeded\n";
                    echo "   Please wait before trying again\n";
                    break;
            }
        }
    }
}

echo "\n🔍 Step 5: Checking required PHP extensions...\n";
$required_extensions = ['curl', 'json', 'openssl'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext extension: Loaded\n";
    } else {
        echo "❌ $ext extension: NOT LOADED\n";
    }
}

echo "\n🔍 Step 6: Testing database connection for caching...\n";
try {
    $db = getDBConnection();
    echo "✅ Database connection: SUCCESS\n";
    
    // Check if api_cache table exists
    $stmt = $db->query("SHOW TABLES LIKE 'api_cache'");
    if ($stmt->rowCount() > 0) {
        echo "✅ api_cache table exists\n";
    } else {
        echo "❌ api_cache table doesn't exist\n";
        echo "💡 Please run: mysql -u root -p event_management < database_dump.sql\n";
    }
} catch (Exception $e) {
    echo "❌ Database connection: FAILED - " . $e->getMessage() . "\n";
}

echo "\n=== DIAGNOSTIC COMPLETE ===\n\n";

echo "📋 Summary and Recommendations:\n";
echo "1. Make sure your Eventbrite API key is valid and active\n";
echo "2. Check that your .env file is properly configured\n";
echo "3. Ensure your server can reach Eventbrite's API\n";
echo "4. Verify all required PHP extensions are installed\n";
echo "5. Make sure the database is properly set up\n\n";

echo "🔧 Quick fixes to try:\n";
echo "- Regenerate your Eventbrite API key\n";
echo "- Check if you're behind a firewall or proxy\n";
echo "- Try running: php test-eventbrite.php\n";
echo "- Verify .env file permissions (should be 600)\n\n";

echo "📚 For more help:\n";
echo "- Eventbrite API docs: https://www.eventbrite.com/platform/api/\n";
echo "- Check your Eventbrite dashboard for API key status\n";
?>