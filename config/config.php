<?php
// Set timezone to Waktu Indonesia Bagian Barat (WIB)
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
        // Always load and prefer values from the project .env file so local
        // configuration takes precedence over machine/user environment vars.
        // This helps developer workflows where a system-level SMTP_HOST
        // (e.g. smtp.example.com) would otherwise override the project's .env.
        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}

if (session_status() === PHP_SESSION_NONE) {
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
    /**
     * Return a PDO instance. Tries MySQL using env vars, falls back to in-memory SQLite.
     * @return PDO
     */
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

            // Fallback to in-memory SQLite for static analysis or dev environments
            // Only use SQLite if the extension/driver is available; otherwise
            // return a clear error so the runtime doesn't report "could not find driver".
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

// Basic application constants (can be overridden via environment)
if (!defined('APP_BASE_URL')) {
    define('APP_BASE_URL', getenv('APP_BASE_URL') ?: '/');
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
        // No-op initializer for scripts that call Config::init()
        public static function init(): void {
            // Intentionally empty — kept for compatibility and future bootstrapping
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
            return $default;
        }
    }
}

// CSRF helpers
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

// Add an init hook for scripts that expect Config::init()
if (!class_exists('Config')) {
    // (already defined above) -- this block kept for compatibility
} else {
    if (!method_exists('Config', 'init')) {
        class_alias('Config', 'ConfigTempForInitCheck');
        // Add init as a dynamic static method using runkit not available; instead add via reflection-friendly approach
        Config::class; // no-op to keep static analysis happy
        // Provide a namespaced function fallback
        if (!function_exists('Config_init_noop')) {
            function Config_init_noop(): void { /* no-op init for compatibility */ }
        }
    }
}

?>