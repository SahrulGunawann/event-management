<?php
// Ensure session and config are available when navbar is included from any page
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
if (!function_exists('getDBConnection')) {
    $cfg = __DIR__ . '/../config/config.php';
    if (file_exists($cfg)) {
        require_once $cfg;
    }
}

$uid = $_SESSION['user_id'] ?? null;
$full_name = $_SESSION['full_name'] ?? 'User';
$role = $_SESSION['role'] ?? 'user';
$is_logged_in = !empty($uid);


$my_registered_count = 0;
if ($is_logged_in) {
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


// Determine current page safely (default to index.php when path is '/')
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$base = basename($reqPath ?: '/');
$current_page = $base ? $base : 'index.php';
function nav_active($page) {
    global $current_page;
    return ($current_page === $page) ? 'active' : '';
}
$notif_unread_count = 0;
$notif_total_count = 0;
if ($is_logged_in) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) AS unread_cnt, COUNT(*) AS total_cnt FROM notifications WHERE user_id = ?");
        $stmt->execute([$uid]);
        $r = $stmt->fetch();
        $notif_unread_count = $r ? intval($r['unread_cnt']) : 0;
        $notif_total_count = $r ? intval($r['total_cnt']) : 0;
    } catch (Exception $e) {
        $notif_unread_count = 0;
        $notif_total_count = 0;
    }
}

// Determine avatar src for navbar (use session avatar if available and present on disk)
$defaultPngFs = __DIR__ . '/../assets/images/default-avatar.png';
$defaultSvgFs = __DIR__ . '/../assets/images/default-avatar.svg';
$avatar_src = 'assets/images/default-avatar.svg';
// Prefer PNG when available (user uploaded PNG placed in assets/images)
if (file_exists($defaultPngFs)) {
    $avatar_src = 'assets/images/default-avatar.png';
} elseif (file_exists($defaultSvgFs)) {
    $avatar_src = 'assets/images/default-avatar.svg';
}

if (!empty($_SESSION['avatar'])) {
    $stored = str_replace('\\', '/', $_SESSION['avatar']);
    $storedFs = __DIR__ . '/../' . ltrim($stored, '/');
    if (file_exists($storedFs)) {
        $avatar_src = $stored;
    } else {
        unset($_SESSION['avatar']);
    }
}

// Flag if the chosen avatar is one of the bundled defaults
$is_default_avatar = in_array($avatar_src, ['assets/images/default-avatar.png', 'assets/images/default-avatar.svg']);
?>
<!-- Fallback styles to ensure navbar gradient applies across pages -->
<style>
    .bg-navbar {
        background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%) !important;
    }
    .navbar .navbar-brand, .navbar .nav-link, .navbar .brand-text { color: #ffffff !important; }
    .navbar-dark .navbar-toggler-icon { filter: invert(1) brightness(2); }
    .brand-text { font-weight: 700; }
    .navbar .nav-link:hover { opacity: 0.9; }
    /* Active menu item styling */
    .navbar .nav-link.active {
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 6px;
        font-weight: 600;
        box-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
    }
    .navbar .dropdown-menu .dropdown-item.active {
        background-color: rgba(43, 108, 176, 0.15);
        color: #2b6cb0;
        font-weight: 600;
        border-left: 3px solid #2b6cb0;
    }
    .user-avatar { width:32px; height:32px; object-fit:cover; border-radius:50%; }
    .user-avatar-sm { width:20px; height:20px; object-fit:cover; border-radius:50%; }
    /* If using bundled default avatar, blend white background into navbar */
    .user-avatar[data-default="1"] {
        background-color: transparent;
        mix-blend-mode: multiply;
        filter: saturate(0.9) brightness(0.95);
    }
    .user-avatar-sm[data-default="1"] {
        background-color: transparent;
        mix-blend-mode: multiply;
        filter: saturate(0.9) brightness(0.95);
    }
    
    /* Fixed navbar styling */
    body {
        padding-top: 56px; /* Height of navbar */
    }
    
    @media (min-width: 992px) {
        body {
            padding-top: 60px; /* Slightly taller on desktop */
        }
    }
</style>
<nav class="navbar navbar-expand-lg navbar-dark bg-navbar fixed-top">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand" href="<?= $is_logged_in ? 'dashboard.php' : 'index.php' ?>">
            <i class="fas fa-calendar-alt me-2"></i>
            <span class="brand-text">Event Management</span>
        </a>

        <?php if ($is_logged_in): ?>
        <!-- Notification Icon (Mobile Only - outside burger) -->
        <div class="d-flex align-items-center d-lg-none ms-auto me-2">
            <div class="nav-item dropdown">
                <button class="nav-link position-relative btn btn-link" id="notificationDropdownMobile" role="button" 
                   data-bs-toggle="dropdown" aria-expanded="false" style="border: none; padding: 0.5rem 1rem; text-decoration: none;">
                    <i class="fas fa-bell"></i>
                    <?php if (!empty($notif_unread_count)): ?>
                        <span class="position-absolute badge rounded-pill bg-danger" id="notifBadgeMobile" style="top: -6px; right: -8px; transform: scale(0.95);">
                            <?= $notif_unread_count ?>
                        </span>
                    <?php else: ?>
                        <span class="position-absolute badge rounded-pill bg-danger" id="notifBadgeMobile" style="top: -6px; right: -8px; transform: scale(0.95); display: none;"></span>
                    <?php endif; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdownMobile" style="min-width: 280px; max-width: 320px; max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                    <li class="dropdown-header" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                        <span class="fw-bold">Notifications</span>
                    </li>
                    <li><hr class="dropdown-divider" style="margin: 0.25rem 0;"></li>
                    <li id="notificationListMobile" class="p-0" style="list-style: none;">
                        <div class="dropdown-item text-center text-muted py-2" style="font-size: 0.85rem;">
                            <i class="fas fa-spinner fa-spin me-2"></i>Loading...
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <?php if ($is_logged_in): ?>
            <!-- Main Navigation (Logged In Users) -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('dashboard.php') ?>" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('events.php') ?>" href="events.php">
                        <i class="fas fa-calendar me-1"></i>All Events
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative <?= nav_active('my-events.php') ?>" href="my-events.php">
                        <i class="fas fa-list me-1"></i>My Events
                        <?php if ($my_registered_count > 0): ?>
                            <span class="position-absolute badge rounded-pill bg-danger" style="top:-4px; right:-6px; min-width:20px; text-align:center;">
                                <?= $my_registered_count ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <!-- Admin Menu -->
                <?php if ($role === 'admin'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog me-1"></i>Admin
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item <?= nav_active('event-create.php') ?>" href="event-create.php">
                            <i class="fas fa-plus-circle me-2"></i>Create Event
                        </a></li>
                        <li><a class="dropdown-item <?= nav_active('analytics.php') ?>" href="analytics.php">
                            <i class="fas fa-chart-bar me-2"></i>Analytics
                        </a></li>
                        <li><a class="dropdown-item <?= nav_active('categories.php') ?>" href="categories.php">
                            <i class="fas fa-tags me-2"></i>Categories
                        </a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Notification & User Menu (Desktop Only) -->
            <ul class="navbar-nav mb-2 mb-lg-0 d-none d-lg-flex">
                <!-- Notifications Dropdown (Desktop) -->
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <?php if (!empty($notif_unread_count)): ?>
                            <span class="position-absolute badge rounded-pill bg-danger" id="notifBadge" style="top: -6px; right: -8px; transform: scale(0.95);">
                                <?= $notif_unread_count ?>
                            </span>
                        <?php else: ?>
                            <span class="position-absolute badge rounded-pill bg-danger" id="notifBadge" style="top: -6px; right: -8px; transform: scale(0.95); display: none;"></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="min-width: 350px; max-width: 400px; max-height: 500px; overflow-y: auto; overflow-x: hidden;">
                        <li class="dropdown-header">
                            <span class="fw-bold">Notifications</span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li id="notificationList" class="p-0" style="list-style: none;">
                            <div class="dropdown-item text-center text-muted py-3">
                                <i class="fas fa-spinner fa-spin me-2"></i>Loading...
                            </div>
                        </li>
                    </ul>
                </li>

                <!-- User Dropdown (Desktop) -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= htmlspecialchars($avatar_src) ?>" alt="avatar" class="user-avatar me-1" <?= $is_default_avatar ? 'data-default="1"' : '' ?> >
                        <span class="user-name-short"><?= htmlspecialchars(substr($full_name, 0, 20)) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="profile.php">
                            <i class="fas fa-user me-2"></i>Profile
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item logout-btn" href="login.php?logout=1">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </li>
            </ul>

            <!-- User Profile Menu (Mobile Only - in burger) -->
            <ul class="navbar-nav mb-2 mb-lg-0 d-lg-none">
                <li><hr class="dropdown-divider"></li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">
                        <img src="<?= htmlspecialchars($avatar_src) ?>" alt="avatar" class="user-avatar-sm me-2" <?= $is_default_avatar ? 'data-default="1"' : '' ?>>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link logout-btn" href="login.php?logout=1">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
            <?php else: ?>
            <!-- Guest Menu (Not Logged In) -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('login.php') ?>" href="login.php">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('register.php') ?>" href="register.php">
                        <i class="fas fa-user-plus me-1"></i>Daftar
                    </a>
                </li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php if ($is_logged_in): ?>
<script>window.APP_BASE_URL = <?= json_encode(rtrim(APP_BASE_URL, '/')) ?>;</script>
<script src="assets/js/notifications.js"></script>
<?php endif; ?>
