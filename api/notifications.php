<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ob_start();

try {
    require_once __DIR__ . '/../vendor/autoload.php';
    require_once __DIR__ . '/../config/config.php';

    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }

    
    try {
        $accessLog = __DIR__ . '/../logs/api_notifications_access.log';
        $uidForLog = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'null';
        $remote = $_SERVER['REMOTE_ADDR'] ?? 'cli';
        @file_put_contents($accessLog, date('c') . " method=" . ($_SERVER['REQUEST_METHOD'] ?? 'N/A') . " remote={$remote} uid={$uidForLog}\n", FILE_APPEND | LOCK_EX);
    } catch (Throwable $t) {
        
    }

    ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');

    if (!isset($_SESSION['user_id']) || !$_SESSION['user_id']) {
        http_response_code(401);
        echo json_encode(['error' => 'Not authenticated']);
        exit();
    }

    $uid = intval($_SESSION['user_id']);
    
    try {
        $db = getDBConnection();
    } catch (Exception $e) {
        throw new Exception("DB connection: " . $e->getMessage());
    }

    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $action = $input['action'] ?? '';
        $nid = intval($input['notification_id'] ?? 0);

        if ($action === 'mark_read' && $nid > 0) {
            $stmt = $db->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
            if (!$stmt) throw new Exception("Prepare mark_read failed");
            $stmt->execute([$nid, $uid]);
            echo json_encode(['success' => true]);
            exit();
        }

        if ($action === 'delete' && $nid > 0) {
            $stmt = $db->prepare('DELETE FROM notifications WHERE id = ? AND user_id = ?');
            if (!$stmt) throw new Exception("Prepare delete failed");
            $stmt->execute([$nid, $uid]);
            echo json_encode(['success' => true]);
            exit();
        }
    }

    
    $query = 'SELECT n.id, n.title, n.message, n.is_read, n.created_at, n.related_event_id AS event_id FROM notifications n WHERE n.user_id = ? ORDER BY n.created_at DESC LIMIT 100';
    
    $stmt = $db->prepare($query);
    if (!$stmt) {
        throw new Exception("Prepare query failed: " . print_r($db->errorInfo(), true));
    }

    $result = $stmt->execute([$uid]);
    if (!$result) {
        throw new Exception("Execute failed: " . print_r($stmt->errorInfo(), true));
    }

    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'notifications' => $notifications ?: [],
        'count' => count(array_filter($notifications ?? [], function($n) { return !$n['is_read']; }))
    ]);
    exit();

} catch (Exception $e) {
    ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    error_log("[notifications.php] Error: " . $e->getMessage());
    echo json_encode([
        'error' => $e->getMessage(),
        'type' => 'exception'
    ]);
    exit();
} catch (Throwable $t) {
    ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    error_log("[notifications.php] Throwable: " . $t->getMessage());
    echo json_encode([
        'error' => $t->getMessage(),
        'type' => 'throwable'
    ]);
    exit();
}



