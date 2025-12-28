<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../models/Event.php';


$eventModel = new Event();

if (!class_exists('EventCategory')) {
    require_once __DIR__ . '/../models/Event.php';
}

$current_user = [
    'id' => $_SESSION['user_id'] ?? null,
    'username' => $_SESSION['username'] ?? null,
    'full_name' => $_SESSION['full_name'] ?? null,
    'role' => $_SESSION['role'] ?? 'guest'
];

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}


$all_published_events = $eventModel->getAll(1000, 0, null, null, 'date_asc', null); 

$future_events = array_filter($all_published_events, function($e) {
    $hasEnd = isset($e['end_date']) && !empty($e['end_date']);
    $endTs = $hasEnd ? strtotime($e['end_date']) : null;
    
    return !$hasEnd || ($endTs !== false && $endTs >= time());
});
$total_events = count($future_events);
$events = array_slice($future_events, 0, 6); 

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Events - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/app.css') ?>" rel="stylesheet">
    <link rel="icon" href="<?= asset_url('assets/images/logo.png') ?>" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .main-content { 
            padding: 2rem 1.5rem; 
            max-width: 100%;
            margin: 0 auto;
        }
        
        .container-custom {
            max-width: 100%;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .event-card { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        
        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        .event-image { 
            height: 180px; 
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: #fff; 
            font-size: 2rem; 
            position: relative; 
            overflow: hidden;
        }
        
        .event-image .logo { 
            width: 84px; 
            height: 84px; 
            border-radius: 12px; 
            background: rgba(255,255,255,0.12); 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        
        .event-image .logo img { 
            width: 70px; 
            height: 70px; 
            object-fit: contain; 
            display: block;
        }
        
        .category-badge { 
            position: absolute; 
            top: 12px; 
            right: 12px; 
            border-radius: 20px; 
            padding: 6px 14px; 
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .event-card .card-body { 
            padding: 1.25rem; 
            display: flex; 
            flex-direction: column;
        }
        
        .event-card .card-title { 
            font-size: 1.1rem; 
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .event-card .card-text.text-truncate { 
            flex: 0 0 auto; 
            margin-bottom: 0.75rem;
        }
        
        .page-header {
            background: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }
        
        .page-header h1 {
            font-weight: 700;
            color: #1a202c;
        }
        
        .event-count-badge {
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        
        @media (max-width: 768px) {
            .main-content {
                padding: 1.5rem 1rem;
            }
            .container-custom {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
        
        @media (min-width: 992px) {
            .container-custom {
                padding-left: 2rem;
                padding-right: 2rem;
            }
            .main-content {
                padding: 2rem 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
        <div class="container-custom mt-3">
            <div class="alert alert-success">Anda berhasil logout.</div>
        </div>
    <?php endif; ?>
    
    <div class="page-header">
        <div class="container-custom">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h2 mb-1">Daftar Event</h1>
                    <p class="text-muted mb-0">Temukan dan ikuti event menarik</p>
                </div>
                <span class="badge bg-primary event-count-badge">
                    <i class="fas fa-calendar-check me-2"></i><?= $total_events ?> Event
                </span>
            </div>
        </div>
    </div>
    
    <div class="container-custom">
        <main class="main-content">

            <?php if (empty($events)): ?>
                <div class="alert alert-info">Tidak ada event yang dipublikasikan saat ini.</div>
            <?php else: ?>
                <div class="row g-4">
                                    <?php foreach ($events as $e): ?>
                                        <div class="col-12 col-sm-6 col-lg-4">
                                            <?php $event = $e; include __DIR__ . '/../partials/event-card.php'; ?>
                                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($total_events > 6): ?>
                    <div class="text-center mt-4">
                        <?php $allEventsRedirect = rawurlencode(rtrim(APP_BASE_URL, '/') . '/events/index.php'); ?>
                        <a href="<?= APP_BASE_URL ?>login.php?redirect=<?= $allEventsRedirect ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-list me-2"></i>Lihat Semua Event (<?= $total_events ?>)
                        </a>
                        <p class="text-muted mt-2 small">
                            <i class="fas fa-info-circle me-1"></i>Login untuk melihat semua event
                        </p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset_url('assets/js/push-subscribe.js') ?>"></script>
</body>
</html>
