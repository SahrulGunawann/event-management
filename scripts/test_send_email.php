<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../services/NotificationService.php';

$to = $argv[1] ?? null;
if (!$to || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php scripts/test_send_email.php <recipient_email> [recipient_name]\n");
    exit(1);
}
$name = $argv[2] ?? null;

$ns = new NotificationService();
$subject = 'Test Email Notification';
$html = '<p>Ini adalah email uji dari sistem notifikasi.</p><p>Jika Anda menerima email ini, konfigurasi SMTP sudah benar.</p>';
$text = "Ini adalah email uji dari sistem notifikasi.\nJika Anda menerima email ini, konfigurasi SMTP sudah benar.";

$ok = $ns->sendEmail($to, $name, $subject, $html, $text);

echo $ok ? "OK: Email dikirim ke $to\n" : "ERROR: Gagal mengirim ke $to (lihat logs/email.log)\n";
