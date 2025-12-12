<?php
session_start();
require_once 'config.php';
require_once 'models/Event.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get current user info
$current_user = [
    'id' => $_SESSION['user_id'] ?? 0,
    'username' => $_SESSION['username'] ?? 'Unknown',
    'full_name' => $_SESSION['full_name'] ?? 'Unknown User',
    'role' => $_SESSION['role'] ?? 'user'
];

// Initialize models
$event = new Event();
$category = new EventCategory();
$participant = new EventParticipant();

// Get dashboard data
try {
    $upcoming_events = $event->getUpcomingEvents(6);
    $categories = $category->getAll();
    $my_events = $participant->getUserEvents($current_user['id']);
    $total_events = count($event->getAll());
    $total_categories = count($categories);
    
    // Calculate statistics
    $my_registered_count = count(array_filter($my_events, fn($e) => $e['status'] === 'registered'));
    $my_confirmed_count = count(array_filter($my_events, fn($e) => $e['status'] === 'confirmed'));
    $my_attended_count = count(array_filter($my_events, fn($e) => $e['status'] === 'attended'));
    
    // Prepare chart data
    $event_status_data = [$my_registered_count, $my_confirmed_count, $my_attended_count];
    $category_data = array_slice($categories, 0, 5);
    
} catch (Exception $e) {
    $error = $e->getMessage();
    $upcoming_events = [];
    $categories = [];
    $my_events = [];
    $total_events = 0;
    $total_categories = 0;
    $my_registered_count = 0;
    $my_confirmed_count = 0;
    $my_attended_count = 0;
    $event_status_data = [0, 0, 0];
    $category_data = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 10px;
            margin: 2px 0;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .main-content {
            padding: 2rem;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 4px solid;
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-card.primary { border-left-color: #007bff; }
        .stats-card.success { border-left-color: #28a745; }
        .stats-card.warning { border-left-color: #ffc107; }
        .stats-card.info { border-left-color: #17a2b8; }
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
        .logout-btn {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }
        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                        <h5>Event Management</h5>
                        <small class="text-white-50">Welcome, <?= htmlspecialchars($current_user['full_name'] ?? 'User') ?></small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="events.php">
                                <i class="fas fa-calendar me-2"></i>All Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my-events.php">
                                <i class="fas fa-user-calendar me-2"></i>My Events
                                <?php if ($my_registered_count > 0): ?>
                                    <span class="badge bg-danger ms-2"><?= $my_registered_count ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <?php if ($current_user['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="event-create.php">
                                <i class="fas fa-plus-circle me-2"></i>Create Event
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="analytics.php">
                                <i class="fas fa-chart-bar me-2"></i>Analytics
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="event-categories.php">
                                <i class="fas fa-tags me-2"></i>Categories
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="notifications.php">
                                <i class="fas fa-bell me-2"></i>Notifications
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user me-2"></i>Profile
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link logout-btn" href="auth.php?action=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="events.php" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-th-large me-1"></i>View All Events
                            </a>
                            <?php if ($current_user['role'] === 'admin'): ?>
                            <a href="event-create.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus me-1"></i>Create Event
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <!-- Welcome Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 bg-primary text-white">
                            <div class="card-body">
                                <h4 class="card-title">
                                    <i class="fas fa-hand-wave me-2"></i>
                                    Welcome back, <?= htmlspecialchars($current_user['full_name'] ?? 'User') ?>!
                                </h4>
                                <p class="card-text mb-0">
                                    You're logged in as <strong><?= htmlspecialchars($current_user['username'] ?? 'User') ?></strong> 
                                    (<?= htmlspecialchars($current_user['role'] ?? 'user') ?>)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card primary">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Total Events</h6>
                                    <h3 class="mb-0"><?= $total_events ?></h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up"></i> Active events
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-calendar fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card success">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Categories</h6>
                                    <h3 class="mb-0"><?= $total_categories ?></h3>
                                    <small class="text-success">
                                        <i class="fas fa-check"></i> Available
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-tags fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card warning">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">My Registrations</h6>
                                    <h3 class="mb-0"><?= $my_registered_count + $my_confirmed_count + $my_attended_count ?></h3>
                                    <small class="text-warning">
                                        <i class="fas fa-user-check"></i> Active
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-user-check fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card info">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Your Role</h6>
                                    <h3 class="mb-0"><?= htmlspecialchars(ucfirst($current_user['role'] ?? 'user')) ?></h3>
                                    <small class="text-info">
                                        <i class="fas fa-user"></i> Access level
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-user-shield fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h5 class="mb-3">My Event Status</h5>
                            <?php if (array_sum($event_status_data) > 0): ?>
                                <canvas id="eventStatusChart"></canvas>
                            <?php else: ?>
                                <div class="no-data">
                                    <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                    <p>No event data available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h5 class="mb-3">Event Categories</h5>
                            <?php if (!empty($category_data)): ?>
                                <canvas id="categoryChart"></canvas>
                            <?php else: ?>
                                <div class="no-data">
                                    <i class="fas fa-tags fa-3x mb-3"></i>
                                    <p>No categories available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4>Upcoming Events</h4>
                            <a href="events.php" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-arrow-right me-1"></i>View All
                            </a>
                        </div>
                        
                        <?php if (empty($upcoming_events)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">No upcoming events</h5>
                                <p class="text-muted">Check back later for new events!</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach (array_slice($upcoming_events, 0, 3) as $event): ?>
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="card event-card">
                                            <div class="event-image position-relative">
                                                <i class="fas fa-calendar-alt"></i>
                                                <span class="category-badge" style="background-color: <?= $event['category_color'] ?? '#007bff' ?>; color: white;">
                                                    <?= $event['category_name'] ?? 'Event' ?>
                                                </span>
                                            </div>
                                            <div class="card-body">
                                                <h6 class="card-title"><?= htmlspecialchars($event['title'] ?? 'Untitled Event') ?></h6>
                                                <p class="card-text text-muted small mb-2">
                                                    <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'Location TBD') ?>
                                                </p>
                                                <p class="card-text">
                                                    <?= strlen($event['description'] ?? '') > 80 ? substr($event['description'], 0, 80) . '...' : ($event['description'] ?? 'No description available') ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        <i class="fas fa-users me-1"></i><?= $event['participant_count'] ?? 0 ?> / <?= $event['max_participants'] ?? '∞' ?>
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i><?= date('M d, H:i', strtotime($event['start_date'] ?? 'now')) ?>
                                                    </small>
                                                </div>
                                                <a href="event-view.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-primary btn-sm mt-2 w-100">
                                                    View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-4">Quick Actions</h4>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="events.php" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                    <i class="fas fa-search fa-2x mb-2"></i>
                                    Browse Events
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="my-events.php" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                    <i class="fas fa-user-check fa-2x mb-2"></i>
                                    My Registrations
                                </a>
                            </div>
                            <?php if ($current_user['role'] === 'admin'): ?>
                            <div class="col-md-3 mb-3">
                                <a href="event-create.php" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                    <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                    Create Event
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="analytics.php" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                    <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                    View Analytics
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Event Status Chart
        const eventStatusCtx = document.getElementById('eventStatusChart');
        if (eventStatusCtx) {
            const statusData = <?= json_encode($event_status_data) ?>;
            const hasData = statusData.some(val => val > 0);
            
            if (hasData) {
                new Chart(eventStatusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Registered', 'Confirmed', 'Attended'],
                        datasets: [{
                            data: statusData,
                            backgroundColor: ['#007bff', '#28a745', '#17a2b8'],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        }

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart');
        if (categoryCtx) {
            const categoryData = <?= json_encode(array_map(function($cat) {
                return [
                    $cat['name'] ?? 'Unknown',
                    $cat['event_count'] ?? 0
                ];
            }, $category_data)) ?>;
            const hasData = categoryData.some(val => val[1] > 0);
            
            if (hasData) {
                new Chart(categoryCtx, {
                    type: 'bar',
                    data: {
                        labels: categoryData.map(c => c[0]),
                        datasets: [{
                            label: 'Events per Category',
                            data: categoryData.map(c => c[1]),
                            backgroundColor: categoryData.map((c, i) => ($category_data[i]['color'] ?? '#007bff')),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>