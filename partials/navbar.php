<?php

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

// Compute application base URL for asset and auth links.
// We want the base to be the application root (including '/public/' if present),
// not the directory of the current script (which breaks links when in subfolders).
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
$appBase = '/';
if (strpos($scriptName, '/public/') !== false) {
    // include '/public/' in the base
    $pos = strpos($scriptName, '/public/');
    $appBase = substr($scriptName, 0, $pos + strlen('/public/'));
} else {
    // fallback: use top-level directory of the script (e.g. '/event-management/')
    $dir = rtrim(dirname($scriptName), '/');
    if ($dir === '' || $dir === '.') {
        $appBase = '/';
    } else {
        $appBase = $dir . '/';
    }
}
// normalize empty root to empty string for href concatenation consistency
if ($appBase === '/') {
    $appBase = '';
}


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

$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', trim($reqPath, '/'))));
$current_page = count($segments) ? implode('/', $segments) : 'index.php';
function nav_active($page) {
    global $current_page;
    $page = trim($page, '/');
    if ($current_page === $page) return 'active';
    // direct ends-with match
    if ($page !== '' && substr($current_page, -strlen($page)) === $page) return 'active';
    // segment-based match: compare last N segments
    $curSegs = array_values(array_filter(explode('/', $current_page)));
    $pageSegs = array_values(array_filter(explode('/', $page)));
    $n = count($pageSegs);
    if ($n > 0) {
        $lastSegs = array_slice($curSegs, -$n);
        if ($lastSegs === $pageSegs) return 'active';
    }
    return '';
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


$defaultPngFs = __DIR__ . '/../public/assets/images/default-avatar.png';
$defaultSvgFs = __DIR__ . '/../public/assets/images/default-avatar.svg';
$avatar_src = 'assets/images/default-avatar.svg';

// prefer images under public/assets if present, else fall back to root assets/
if (file_exists($defaultPngFs)) {
    $avatar_src = 'assets/images/default-avatar.png';
} else {
    $altPng = __DIR__ . '/../assets/images/default-avatar.png';
    $altSvg = __DIR__ . '/../assets/images/default-avatar.svg';
    if (file_exists($altPng)) {
        $avatar_src = 'assets/images/default-avatar.png';
    } elseif (file_exists($altSvg)) {
        $avatar_src = 'assets/images/default-avatar.svg';
    }
}

if (!empty($_SESSION['avatar'])) {
    $stored = str_replace('\\', '/', $_SESSION['avatar']);
    $storedRel = ltrim($stored, '/');
    $storedFsRoot = __DIR__ . '/../' . $storedRel;
    $storedFsPublic = __DIR__ . '/../public/' . $storedRel;
    if (file_exists($storedFsPublic)) {
        $avatar_src = $storedRel;
    } elseif (file_exists($storedFsRoot)) {
        $avatar_src = $storedRel;
    } else {
        unset($_SESSION['avatar']);
    }
}

$is_default_avatar = in_array($avatar_src, ['assets/images/default-avatar.png', 'assets/images/default-avatar.svg']);
$avatar_url = $avatar_src;
if (function_exists('asset_url')) {
    if (strpos($avatar_src, 'assets/') === 0) {
        $avatar_url = asset_url($avatar_src);
    } elseif (strpos($avatar_src, 'uploads/') === 0) {
        $avatar_url = asset_url(ltrim($avatar_src, '/'));
    }
}
?>
<style>
    .bg-navbar {
        background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%) !important;
    }
    .navbar .navbar-brand, .navbar .nav-link, .navbar .brand-text { color: #ffffff !important; }
    .navbar-dark .navbar-toggler-icon { filter: invert(1) brightness(2); }
    .brand-text { font-weight: 700; }
    .navbar .nav-link:hover { opacity: 0.9; }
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
    
    body {
        padding-top: 56px;
    }

    .container-custom {
        max-width: 100%;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    .navbar .container-fluid,
    .navbar .container-custom {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
    @media (min-width: 992px) {
        .container-custom { padding-left: 2rem; padding-right: 2rem; }
        .navbar .container-fluid,
        .navbar .container-custom { padding-left: 2rem; padding-right: 2rem; }
    }
    @media (max-width: 767px) {
        .navbar .container-fluid,
        .navbar .container-custom { padding-left: 0.5rem; padding-right: 0.5rem; }
    }
    
    @media (min-width: 992px) {
        body {
            padding-top: 60px;
        }
    }
</style>
<nav class="navbar navbar-expand-lg navbar-dark bg-navbar fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= $is_logged_in ? 'dashboard.php' : 'index.php' ?>">
            <i class="fas fa-calendar-alt me-2"></i>
            <span class="brand-text">Event Management</span>
        </a>

        <?php if ($is_logged_in): ?>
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

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <?php if ($is_logged_in): ?>
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('dashboard.php') ?>" href="<?= $appBase ?>dashboard.php">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('events/index.php') ?>" href="<?= $appBase ?>events/index.php">
                        <i class="fas fa-calendar me-1"></i>All Events
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative <?= nav_active('my-events.php') ?>" href="<?= $appBase ?>my-events.php">
                        <i class="fas fa-list me-1"></i>My Events
                        <?php if ($my_registered_count > 0): ?>
                            <span class="position-absolute badge rounded-pill bg-danger" style="top:-4px; right:-6px; min-width:20px; text-align:center;">
                                <?= $my_registered_count ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if ($role === 'admin'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog me-1"></i>Admin
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item <?= nav_active('events/create.php') ?>" href="<?= $appBase ?>events/create.php">
                            <i class="fas fa-plus-circle me-2"></i>Create Event
                        </a></li>
                        <li><a class="dropdown-item <?= nav_active('analytics.php') ?>" href="<?= $appBase ?>analytics.php">
                            <i class="fas fa-chart-bar me-2"></i>Analytics
                        </a></li>
                        <li><a class="dropdown-item <?= nav_active('categories/index.php') ?>" href="<?= $appBase ?>categories/index.php">
                            <i class="fas fa-tags me-2"></i>Categories
                        </a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0 d-none d-lg-flex">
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

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= htmlspecialchars($avatar_url) ?>" alt="avatar" class="user-avatar me-1" <?= $is_default_avatar ? 'data-default="1"' : '' ?> >
                        <span class="user-name-short"><?= htmlspecialchars(substr($full_name, 0, 20)) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="<?= $appBase ?>profile.php">
                            <i class="fas fa-user me-2"></i>Profile
                        </a></li>
                        <li><a class="dropdown-item" href="#" id="pushUnsubscribeBtn">
                            <i class="fas fa-bell-slash me-2"></i>Nonaktifkan Notifikasi
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item logout-btn" href="<?= $appBase ?>auth.php?action=logout">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0 d-lg-none">
                <li><hr class="dropdown-divider"></li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $appBase ?>profile.php">
                        <img src="<?= htmlspecialchars($avatar_url) ?>" alt="avatar" class="user-avatar-sm me-2" <?= $is_default_avatar ? 'data-default="1"' : '' ?>>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link logout-btn" href="<?= $appBase ?>auth.php?action=logout">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
            <?php else: ?>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('login.php') ?>" href="<?= $appBase ?>login.php">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= nav_active('register.php') ?>" href="<?= $appBase ?>register.php">
                        <i class="fas fa-user-plus me-1"></i>Daftar
                    </a>
                </li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php if ($is_logged_in): ?>
<?php ?>
<script>window.APP_BASE_URL = <?= json_encode($appBase) ?>;</script>
<script>window.API_NOTIFICATIONS_URL = <?= json_encode(asset_url('api/notifications.php')) ?>;</script>
<script>window.API_PUSH_SUBSCRIBE_URL = <?= json_encode(asset_url('api/push-subscribe.php')) ?>;</script>
<script src="<?= asset_url('assets/js/notifications.js') ?>"></script>
<script>
    (function(){
        try {
            var _k = <?= json_encode((Config::get('notification')['vapid_public_key'] ?? '')) ?>;
            window.VAPID_PUBLIC_KEY = _k || '';
        } catch (e) { window.VAPID_PUBLIC_KEY = ''; }
    })();
</script>
<script src="<?= asset_url('assets/js/push-subscribe.js') ?>"></script>
<?php endif; ?>