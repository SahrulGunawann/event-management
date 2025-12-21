<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../services/NotificationService.php';

$to = $argv[1] ?? null;
if (!$to) {
    fwrite(STDERR, "Usage: php scripts/send_test_email.php recipient@example.com\n");
    exit(2);
}

try {
    
    fwrite(STDOUT, "PHP-visible environment:\n");
    $keys = ['SMTP_HOST','SMTP_FROM','SMTP_USER','SMTP_PASS','SMTP_PORT','SMTP_SECURE','SMTP_DEBUG'];
    foreach ($keys as $k) {
        $v = getenv($k);
        fwrite(STDOUT, sprintf("%s=%s\n", $k, $v === false ? '<not set>' : $v));
    }

    $ns = new NotificationService();

    $cfg = null;
    try {
        if (method_exists($ns, 'getSMTPConfig')) {
            $reader = Closure::bind(function () {
                return $this->getSMTPConfig();
            }, $ns, get_class($ns));
            $cfg = $reader();
        }
    } catch (Throwable $t) {
        
    }
    fwrite(STDOUT, "\nNotificationService SMTP config (null = disabled):\n");
    fwrite(STDOUT, var_export($cfg, true) . "\n\n");

    $ok = $ns->sendEmail($to, null, 'Test email from app', '<p>Test email</p>', 'Test email');
    echo $ok ? "OK\n" : "FAILED\n";
    exit($ok ? 0 : 1);
} catch (Throwable $t) {
    fwrite(STDERR, "Error: " . $t->getMessage() . "\n");
    exit(1);
}