<?php

date_default_timezone_set('Asia/Jakarta');

$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!preg_match('/^([A-Za-z0-9_\.\-]+)\s*=\s*(.*)$/', $line, $m)) {
            continue;
        }
        $name = $m[1];
        $value = $m[2];
        if ((strlen($value) >= 2) && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
            $value = substr($value, 1, -1);
        }
        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}

if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    $cookieParams = session_get_cookie_params();
    $lifetime = $cookieParams['lifetime'] ?? 0;
    $domain = $cookieParams['domain'] ?? '';
    $path = '/';
    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path' => $path,
        'domain' => $domain,
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    @session_start();
}

if (!function_exists('redirect')) {
    function redirect(string $url): void {
        if (!headers_sent()) {
            header('Location: ' . $url);
        }
        exit;
    }
}

if (!function_exists('sanitize')) {
    function sanitize($value) {
        if (is_string($value)) {
            return htmlspecialchars(trim($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        return $value;
    }
}

if (!function_exists('requireLogin')) {
    function requireLogin(): void {
        if (empty($_SESSION['user_id'])) {
            redirect('login.php');
        }
    }
}

if (!function_exists('getDBConnection')) {
    
    function getDBConnection(): PDO {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $host = getenv('DB_HOST') ?: getenv('MYSQL_HOST') ?: null;
        $name = getenv('DB_NAME') ?: getenv('MYSQL_DATABASE') ?: null;
        $user = getenv('DB_USER') ?: getenv('MYSQL_USER') ?: null;
        $pass = getenv('DB_PASS') ?: getenv('MYSQL_PASSWORD') ?: null;

        try {
            if ($host && $name && $user !== null) {
                $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $name);
                $pdo = new PDO($dsn, $user, $pass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                return $pdo;
            }
            if (extension_loaded('pdo_sqlite')) {
                $pdo = new PDO('sqlite::memory:');
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                return $pdo;
            }

            throw new RuntimeException('Database connection error: no DB configured and pdo_sqlite driver is not available. Enable pdo_mysql (recommended) or pdo_sqlite in your PHP configuration, or set DB_HOST/DB_NAME/DB_USER environment variables.');
        } catch (PDOException $e) {
            throw new RuntimeException('Database connection error: ' . $e->getMessage());
        }
    }
}

if (!defined('APP_BASE_URL')) {
    $envBase = getenv('APP_BASE_URL') ?: '';
    if ($envBase !== '' && $envBase !== '/') {
        if (preg_match('#^https?://#i', $envBase)) {
            $envBase = rtrim($envBase, '/') . '/';
            if (!empty($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/public/') !== false && strpos($envBase, '/public/') === false) {
                $envBase = rtrim($envBase, '/') . '/public/';
            }
            define('APP_BASE_URL', $envBase);
        } else {
            $envBase = '/' . trim($envBase, '/') . '/';
            define('APP_BASE_URL', $envBase);
        }
    } else {
        if (!empty($_SERVER['SCRIPT_NAME'])) {
            $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            if ($dir === '') {
                define('APP_BASE_URL', '/');
            } else {
                define('APP_BASE_URL', $dir . '/');
            }
        } else {
            define('APP_BASE_URL', '/');
        }
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $text = preg_replace('~[\pL\pN]+~u', '-', $text);
        $text = preg_replace('~-+~', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        return $text;
    }
}

if (!class_exists('Config')) {
    class Config {
        
        public static function init(): void {
            
        }

        public static function get(string $key, $default = null) {
            if ($key === 'notification') {
                return [
                    'vapid_public_key' => getenv('VAPID_PUBLIC_KEY') ?: $default,
                    'vapid_private_key' => getenv('VAPID_PRIVATE_KEY') ?: null,
                ];
            }
            if ($key === 'api') {
                return [
                    'eventbrite' => [
                        'api_key' => getenv('EVENTBRITE_API_KEY') ?: $default,
                        'base_url' => 'https://www.eventbriteapi.com/v3',
                    ],
                    'google_calendar' => [
                        'client_id' => getenv('GOOGLE_CLIENT_ID') ?: $default,
                        'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: $default,
                        'redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: $default,
                    ],
                ];
            }
            if ($key === 'cache') {
                return [
                    'enabled' => filter_var(getenv('API_CACHE_ENABLED') ?: 'true', FILTER_VALIDATE_BOOLEAN),
                    
                    'google_calendar_list_ttl' => intval(getenv('API_CACHE_GOOGLE_CALENDAR_LIST_TTL') ?: 120),
                    'google_calendar_events_ttl' => intval(getenv('API_CACHE_GOOGLE_CALENDAR_EVENTS_TTL') ?: 120),
                    
                    'cleanup_interval' => intval(getenv('API_CACHE_CLEANUP_INTERVAL') ?: 3600),
                    
                    'max_entries_per_api' => intval(getenv('API_CACHE_MAX_ENTRIES_PER_API') ?: 1000),
                ];
            }
            return $default;
        }
    }
}

if (!function_exists('generateCSRFToken')) {
    function generateCSRFToken(): string {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            try {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } catch (Exception $e) {
                $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
            }
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string {
        $base = APP_BASE_URL ?? '/';
        $path = ltrim($path, '/');
        if (preg_match('#^https?://#i', $base)) {
            return rtrim($base, '/') . '/' . $path;
        }
        return rtrim($base, '/') . '/' . $path;
    }
}

if (!function_exists('verifyCSRFToken')) {
    function verifyCSRFToken($token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals((string)$_SESSION['csrf_token'], (string)$token);
    }
}

if (!class_exists('Config')) {
    
} else {
    if (!method_exists('Config', 'init')) {
        class_alias('Config', 'ConfigTempForInitCheck');
        
        Config::class; 
        
        if (!function_exists('Config_init_noop')) {
            function Config_init_noop(): void {  }
        }
    }
}

?>