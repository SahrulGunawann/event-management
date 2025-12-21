<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
requireLogin();
require_once __DIR__ . '/services/GoogleService.php';

$userId = intval($_SESSION['user_id'] ?? 0);
if (!$userId) {
    echo "Not logged in";
    exit;
}

try {
    $db = getDBConnection();
    $gs = new GoogleService($db);

    
    $cal = $gs->listCalendarsForUser($userId, 300);
    $ev = $gs->listEventsForUser($userId, ['maxResults' => 50, 'singleEvents' => true, 'timeMin' => date(DateTime::ATOM, strtotime('-1 month'))], 300);

    ?>
    <!doctype html>
    <html><head><meta charset="utf-8"><title>Refresh Google Cache</title></head><body>
    <h3>Refresh Google Cache</h3>
    <p>User ID: <?php echo htmlspecialchars($userId); ?></p>
    <p>Calendars: <?php echo empty($cal['data']) ? 'none' : (is_array($cal['data']) ? 'fetched' : ''); ?> (from cache: <?php echo $cal['cached'] ? 'yes' : 'no'; ?>)</p>
    <p>Events: <?php echo empty($ev['data']) ? 'none' : (is_array($ev['data']) ? 'fetched' : ''); ?> (from cache: <?php echo $ev['cached'] ? 'yes' : 'no'; ?>)</p>
    <p><a href="profile.php">Back to profile</a></p>
    </body></html>
    <?php
    exit;
} catch (Exception $e) {
    echo 'Error: ' . htmlspecialchars($e->getMessage());
    exit;
}


