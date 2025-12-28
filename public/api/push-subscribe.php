<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/NotificationService.php';

header('Content-Type: application/json; charset=utf-8');

requireLogin();

$body = file_get_contents('php://input');
if (empty($body)) {
    http_response_code(400);
    echo json_encode(['error' => 'No payload']);
    exit;
}

$sub = json_decode($body, true);
if (!$sub) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}


$ns = new NotificationService(getDBConnection());
try {
    $ns->savePushSubscription($_SESSION['user_id'], $sub);
    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
