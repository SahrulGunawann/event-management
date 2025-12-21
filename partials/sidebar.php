<?php


$uid = $_SESSION['user_id'] ?? null;
$full_name = $_SESSION['full_name'] ?? 'User';
$role = $_SESSION['role'] ?? 'user';

$my_registered_count = 0;
if ($uid) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM event_participants WHERE user_id = ? AND status != 'cancelled'");
        $stmt->execute([$uid]);
        $r = $stmt->fetch();
        $my_registered_count = $r ? intval($r['cnt']) : 0;
    } catch (Exception $e) {
        $my_registered_count = 0;
    }
}

$current_page = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
function nav_active($page) {
    global $current_page;
    return ($current_page === $page) ? 'active' : '';
}

$notif_unread_count = 0;
if ($uid) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = FALSE");
        $stmt->execute([$uid]);
        $r = $stmt->fetch();
        $notif_unread_count = $r ? intval($r['cnt']) : 0;
    } catch (Exception $e) {
        $notif_unread_count = 0;
    }
}
?>
<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <i class="fas fa-calendar-alt fa-3x mb-3"></i>
            <h5>Event Management</h5>
            <small class="text-white-50">Welcome, <?= htmlspecialchars($full_name) ?></small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= nav_active('dashboard.php') ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('events.php') ?>" href="events.php">
                    <i class="fas fa-calendar me-2"></i>All Events
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('my-events.php') ?>" href="my-events.php">
                    <i class="fas fa-list me-2"></i>My Events
                    <?php if ($my_registered_count > 0): ?>
                        <span class="badge bg-danger ms-2"><?= $my_registered_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <?php if ($role === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('event-create.php') ?>" href="event-create.php">
                    <i class="fas fa-plus-circle me-2"></i>Create Event
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('analytics.php') ?>" href="analytics.php">
                    <i class="fas fa-chart-bar me-2"></i>Analytics
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('categories.php') ?>" href="categories.php">
                    <i class="fas fa-tags me-2"></i>Categories
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('notifications.php') ?>" href="notifications.php">
                    <i class="fas fa-bell me-2"></i>Notifications
                    <?php if (!empty($notif_unread_count)): ?>
                        <span class="badge bg-danger ms-2"><?= $notif_unread_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= nav_active('profile.php') ?>" href="profile.php">
                    <i class="fas fa-user me-2"></i>Profile
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link logout-btn" href="login.php?logout=1">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
