<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/models/Event.php';

requireLogin();

$uid = $_SESSION['user_id'] ?? null;
$full_name = $_SESSION['full_name'] ?? 'User';
$role = $_SESSION['role'] ?? 'user';

$eventModel = new Event();
$categoryModel = new EventCategory();
$participantModel = new EventParticipant();
$all_events = [];
$upcoming_count = 0;
$my_registered_count = 0;
$total_events_count = 0;
$total_categories_count = 0;
$status_breakdown = [
    'registered' => 0,
    'ongoing' => 0,
    'attended' => 0,
    'cancelled' => 0,
];

try {
    $all_events = $eventModel->getAll(200, 0, null, null, 'date_asc', null);
    $total_events_count = is_array($all_events) ? count($all_events) : 0;
    $categories = $categoryModel->getAll();
    $total_categories_count = is_array($categories) ? count($categories) : 0;
    $now = time();
    foreach ($all_events as $e) {
        $hasEnd = !empty($e['end_date']);
        $endTs = $hasEnd ? strtotime($e['end_date']) : null;
        if (!$hasEnd || ($endTs !== false && $endTs >= $now)) {
            $upcoming_count++;
        }
    }
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM event_participants WHERE user_id = ? AND status != 'cancelled'");
    $stmt->execute([$uid]);
    $r = $stmt->fetch();
    $my_registered_count = $r ? intval($r['cnt']) : 0;

    // Build status breakdown for current user
    $my_events = $participantModel->getUserEvents($uid);
    foreach ((array)$my_events as $row) {
        $st = $row['computed_status'] ?? ($row['status'] ?? null);
        if (!$st) { continue; }
        $st = strtolower($st);
        if (isset($status_breakdown[$st])) {
            $status_breakdown[$st]++;
        }
    }
} catch (Exception $e) {
    // safe defaults
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .main-content { 
            padding: 0;
            max-width: 100%;
            margin: 0 auto;
        }
        .container-fluid {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        .page-header {
            background: white;
            padding: 1.5rem 0;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }
        .page-header h1 { font-weight: 700; color: #1a202c; }
        .event-count-badge { font-size: 1rem; padding: 0.5rem 1rem; border-radius: 20px; }
        
        /* Full-size desktop layout */
        @media (min-width: 992px) {
            .container-fluid {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
        
        @media (min-width: 1200px) {
            .container-fluid {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
        
        /* Stats card styling from my-events.php */
        .stats-row > [class*='col-'] { display: flex; }
        .stats-row .stats-card { width: 100%; height: 100%; }
        
        .stats-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 180ms ease, box-shadow 180ms ease;
            will-change: transform;
        }
        
        .stats-card:hover,
        .stats-card:focus-within {
            transform: translateY(-6px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }
        
        .stats-card:active {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }
        
        .stats-card h6 {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .stats-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .stats-card small {
            font-size: 0.75rem;
        }
        
        .stat-card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .stat-icon { font-size: 1.5rem; }
        
        @media (max-width: 767px) {
            .stats-card {
                padding: 0.75rem;
                font-size: 0.9rem;
                min-height: 100px;
            }
            .stats-card .d-flex { gap: 0.5rem; }
            .stats-card .ms-3 {
                width: 32px;
                height: 32px;
                margin-left: 0.5rem !important;
            }
            .stats-card h6 {
                font-size: 0.65rem;
                margin-bottom: 0.25rem;
            }
            .stats-card h3 {
                font-size: 1.25rem;
                margin-bottom: 0.25rem;
            }
            .stats-card small {
                font-size: 0.6rem;
            }
            .stats-card .fa-2x {
                font-size: 1.15rem !important;
            }
        }
        
        @media (max-width: 767px) {
            .container-fluid {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            .page-header {
                padding: 1rem 0;
                margin-bottom: 1rem;
            }
        }
        
        /* Additional styles for admin dashboard */
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            height: 300px;
        }
        .chart-container canvas {
            max-height: 250px !important;
        }
        .no-data {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 200px;
            color: #6c757d;
        }
        .event-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            overflow: hidden;
        }
        .event-card:hover {
            transform: translateY(-5px);
        }
        .event-image {
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }
        .category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            border-radius: 20px;
            padding: 5px 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <div class="page-header">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h2 mb-1">Dashboard</h1>
                    <p class="text-muted mb-0">Selamat datang, <?= htmlspecialchars($full_name) ?></p>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <!-- Role-specific dashboard content -->
        <?php 
            $viewBase = __DIR__ . '/views/dashboard/';
            if ($role === 'admin' && is_file($viewBase . 'admin.php')) {
                include $viewBase . 'admin.php';
            } elseif (is_file($viewBase . 'user.php')) {
                include $viewBase . 'user.php';
            }
        ?>
        </main>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
