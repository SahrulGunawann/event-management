<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../services/NotificationService.php';

header('Content-Type: application/json; charset=utf-8');

requireLogin();
try {
    $ns = new NotificationService(getDBConnection());
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = getDBConnection()->prepare('SELECT COUNT(*) AS c FROM push_subscriptions WHERE user_id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['count' => intval($r['c'] ?? 0)]);
        exit;
    }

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

    if (!empty($sub['all'])) {
        $deleted = $ns->deleteAllPushSubscriptions($_SESSION['user_id']);
        echo json_encode(['deleted' => (int)$deleted]);
        exit;
    }

    if (empty($sub['endpoint'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid payload']);
        exit;
    }

    $ok = $ns->deletePushSubscription($_SESSION['user_id'], $sub['endpoint']);
    echo json_encode(['ok' => (bool)$ok]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
