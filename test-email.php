# Buat file test-email.php
<?php
require_once 'services/NotificationService.php';

 $notification = new NotificationService();
try {
    $result = $notification->sendEmail(
        'your_test_email@gmail.com',
        'Test Email',
        'This is a test email from Event Management System',
        'Test User'
    );
    echo "Email test: " . ($result ? "SUCCESS" : "FAILED") . "\n";
} catch (Exception $e) {
    echo "Email test: FAILED - " . $e->getMessage() . "\n";
}
?>