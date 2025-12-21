<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/services/NotificationService.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$uid = $_SESSION['user_id'];
$ns = new NotificationService();


$db = getDBConnection();
$countStmt = $db->prepare('SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ?');
$countStmt->execute([$uid]);
$notifCountRow = $countStmt->fetch();
$notifCount = $notifCountRow ? intval($notifCountRow['cnt']) : 0;


$showAll = (isset($_GET['show_all']) && $_GET['show_all'] == '1' && ($_SESSION['role'] ?? '') === 'admin');
if ($showAll) {
    $notifications = $db->query('SELECT n.*, u.full_name FROM notifications n LEFT JOIN users u ON n.user_id = u.id ORDER BY n.created_at DESC LIMIT 200')->fetchAll();
} else {
    $notifications = $ns->getUserNotifications($uid, 100, false);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $nid = $_POST['notification_id'] ?? null;
    if ($action === 'mark_read' && $nid) {
            $ns->markAsRead($nid, $uid);
            $_SESSION['success'] = 'Notification marked as read.';
            header('Location: notifications.php');
        exit();
    }
    if ($action === 'delete' && $nid) {
        
        try {
            $stmt = getDBConnection()->prepare('DELETE FROM notifications WHERE id = ? AND user_id = ?');
            $stmt->execute([$nid, $uid]);
            $_SESSION['success'] = 'Notification deleted.';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to delete notification.';
        }
        header('Location: notifications.php');
        exit();
    }
}


$dbgPath = __DIR__ . '/logs/notifications_page_debug.log';
@mkdir(dirname($dbgPath), 0755, true);
@file_put_contents($dbgPath, date('c') . " - uid={$uid} fetched_count=" . count($notifications) . " showAll=" . ($showAll?1:0) . "\n", FILE_APPEND | LOCK_EX);
@file_put_contents($dbgPath, var_export($notifications, true) . "\n---\n", FILE_APPEND | LOCK_EX);


$displayNotifications = [];
foreach ($notifications as $n) {
    if ($showAll || (isset($n['user_id']) && intval($n['user_id']) === intval($uid))) {
        $displayNotifications[] = $n;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Notifications - Sistem Manajemen Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Notifications</h1>
            </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?php if (empty($displayNotifications)): ?>
                    <div class="card mt-3">
                        <div class="card-body no-data">
                            <i class="fas fa-bell fa-2x mb-2 text-muted"></i>
                            <div class="mt-2">Belum ada notifikasi.</div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="mt-3">
                        <?php foreach ($displayNotifications as $n): ?>
                            <div class="card event-card mb-3 <?= $n['is_read'] ? '' : 'border-primary' ?>">
                                <div class="row g-0">
                                    <div class="col-md-2 d-flex align-items-center justify-content-center event-image">
                                        <i class="fas fa-bell fa-2x"></i>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title mb-1"><?= htmlspecialchars($n['title']) ?></h5>
                                            <p class="card-text text-muted small" style="white-space:pre-wrap;"><?= htmlspecialchars($n['message']) ?></p>
                                            <p class="card-text"><small class="text-muted"><?= htmlspecialchars($n['created_at']) ?></small></p>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex flex-column align-items-center justify-content-center p-3">
                                        <?php if (!$n['is_read']): ?>
                                            <form method="POST" style="width:100%">
                                                <input type="hidden" name="notification_id" value="<?= $n['id'] ?>">
                                                <input type="hidden" name="action" value="mark_read">
                                                <button class="btn btn-sm btn-outline-primary w-100 mb-2">Tandai</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" style="width:100%">
                                            <input type="hidden" name="notification_id" value="<?= $n['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button class="btn btn-sm btn-outline-danger w-100">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <a href="dashboard.php" class="btn btn-primary mt-3"><i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard</a>
        </main>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
