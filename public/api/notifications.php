<?php
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_DEPRECATED);
header('Content-Type: application/json; charset=utf-8');

$baseAutoload = __DIR__ . '/../../vendor/autoload.php';
if (file_exists($baseAutoload)) {
    require_once $baseAutoload;
}
require_once __DIR__ . '/../../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function send_json($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit();
}

$notifServiceFile = __DIR__ . '/../../services/NotificationService.php';
if (!file_exists($notifServiceFile)) {
    send_json(['error' => 'NotificationService not found', 'path' => $notifServiceFile], 500);
}
require_once $notifServiceFile;

if (!function_exists('getDBConnection')) {
    send_json(['error' => 'getDBConnection() not available — cek config/config.php'], 500);
}

$uid = $_SESSION['user_id'] ?? null;
if (!$uid) {
    send_json(['error' => 'Unauthorized'], 401);
}

try {
    $db = getDBConnection();
    $ns = new NotificationService($db);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $showAll = (isset($_GET['show_all']) && $_GET['show_all'] == '1' && ($_SESSION['role'] ?? '') === 'admin');
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
        $includeRead = (isset($_GET['include_read']) && ($_GET['include_read'] == '1' || strtolower($_GET['include_read']) === 'true')) ? true : false;

        if ($showAll) {
            $stmt = $db->query('SELECT n.*, u.full_name FROM notifications n LEFT JOIN users u ON n.user_id = u.id ORDER BY n.created_at DESC LIMIT 200');
            $notifications = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        } else {
            $notifications = $ns->getUserNotifications($uid, $limit, $includeRead);
        }

        $unreadStmt = $db->prepare('SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0');
        $unreadStmt->execute([$uid]);
        $unreadRow = $unreadStmt->fetch(PDO::FETCH_ASSOC);
        $unreadCount = $unreadRow ? intval($unreadRow['cnt']) : 0;

        $response = ['notifications' => $notifications, 'count' => count($notifications), 'unread' => $unreadCount];
        if (count($notifications) === 0) {
            try {
                $tblStmt = $db->query("SELECT COUNT(*) as total FROM notifications");
                $tblRow = $tblStmt ? $tblStmt->fetch(PDO::FETCH_ASSOC) : null;
                $total = $tblRow ? intval($tblRow['total']) : 0;

                $usersStmt = $db->query("SELECT user_id, COUNT(*) as cnt FROM notifications GROUP BY user_id ORDER BY cnt DESC LIMIT 50");
                $userCounts = [];
                if ($usersStmt) {
                    while ($r = $usersStmt->fetch(PDO::FETCH_ASSOC)) {
                        $userCounts[intval($r['user_id'])] = intval($r['cnt']);
                    }
                }

                $response['diagnostic'] = [
                    'db_host' => getenv('DB_HOST') ?: getenv('MYSQL_HOST') ?: 'unknown',
                    'db_name' => getenv('DB_NAME') ?: getenv('MYSQL_DATABASE') ?: 'unknown',
                    'notifications_table_total' => $total,
                    'using_sqlite' => (stripos($db->getAttribute(PDO::ATTR_DRIVER_NAME), 'sqlite') !== false),
                    'session_user_id' => $_SESSION['user_id'] ?? null,
                    'session_role' => $_SESSION['role'] ?? null,
                    'notifications_per_user_sample' => $userCounts,
                ];
            } catch (Throwable $t) {
                $response['diagnostic'] = ['error' => 'failed to inspect notifications table', 'message' => $t->getMessage()];
            }
        }

        send_json($response);
    }

    $raw = file_get_contents('php://input');
    if (!empty($raw) && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
        $data = json_decode($raw, true) ?: [];
    } else {
        $data = $_POST;
    }

    $action = $data['action'] ?? '';
    $nid = $data['notification_id'] ?? $data['notificationId'] ?? null;

    if ($action === 'mark_read' && $nid) {
        $ns->markAsRead($nid, $uid);
        $uStmt = $db->prepare('SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0');
        $uStmt->execute([$uid]);
        $uRow = $uStmt->fetch(PDO::FETCH_ASSOC);
        $unread = $uRow ? intval($uRow['cnt']) : 0;
        send_json(['success' => true, 'unread' => $unread]);
    }
    if ($action === 'delete' && $nid) {
        $stmt = $db->prepare('DELETE FROM notifications WHERE id = ? AND user_id = ?');
        $stmt->execute([$nid, $uid]);
        $uStmt = $db->prepare('SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0');
        $uStmt->execute([$uid]);
        $uRow = $uStmt->fetch(PDO::FETCH_ASSOC);
        $unread = $uRow ? intval($uRow['cnt']) : 0;
        send_json(['success' => true, 'unread' => $unread]);
    }

    send_json(['error' => 'Invalid action or missing notification_id'], 400);

} catch (Throwable $e) {
    send_json(['error' => 'Server error', 'message' => $e->getMessage()], 500);
}

