<?php

class Config
{
    private static $config = [
        'database' => [
            'host'     => 'localhost',
            'dbname'   => 'event_management',
            'username' => 'root',
            'password' => ''
        ],

        'app' => [
            'name'            => 'Sistem Manajemen Event Mahasiswa',
            'base_url'        => 'http://localhost/event-management',
            'session_timeout' => 3600
        ],

        'api' => [
            'google_calendar' => [
                'client_id'     => '',
                'client_secret' => '',
                'redirect_uri'  => 'http://localhost/event-management/auth/google/callback'
            ],
            'eventbrite' => [
                'api_key'  => '',
                'base_url' => 'https://www.eventbriteapi.com/v3'
            ]
        ],

        'notification' => [
            'vapid_public_key'  => '',
            'vapid_private_key' => '',
            'vapid_subject'     => 'mailto:admin@campus.edu'
        ],

        'email' => [
            'smtp_host'     => 'smtp.gmail.com',
            'smtp_port'     => 587,
            'smtp_username' => '',
            'smtp_password' => '',
            'from_email'    => 'noreply@campus.edu',
            'from_name'     => 'Event Management System'
        ]
    ];

    // Get config by key
    public static function get($key)
    {
        return self::$config[$key] ?? null;
    }

    // Set config value
    public static function set($key, $value)
    {
        self::$config[$key] = $value;
    }
}

/**
 * Database Connection (PDO)
 */
function getDBConnection()
{
    $config = Config::get('database');

    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['username'], $config['password']);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $pdo;

    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

/** Simple Redirect */
function redirect($url)
{
    // Handle relative URLs
    if (!preg_match('/^https?:\/\//', $url)) {
        // Get the base URL from config or construct it
        $base_url = Config::get('app')['base_url'] ?? '';

        // Remove leading slash if present
        $url = ltrim($url, '/');

        // Construct full URL
        if ($base_url) {
            $url = rtrim($base_url, '/') . '/' . $url;
        }
    }

    // Debug: Log redirect attempt
    error_log("Redirecting to: " . $url);

    header("Location: $url");
    exit();
}

/** Authentication Check */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

/** Sanitization */
function sanitize($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/** CSRF Token */
function generateCSRFToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/** Helper Functions */
function formatDate($date, $format = 'd M Y H:i')
{
    return date($format, strtotime($date));
}

function slugify($text)
{
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);

    return trim($text, '-');
}

function limitText($text, $limit = 100)
{
    return strlen($text) <= $limit
        ? $text
        : substr($text, 0, $limit) . '...';
}

?>
