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
$participant = new EventParticipant();

// Get user's events
try {
    $my_events = $participant->getUserEvents($current_user['id']);
    
    // Calculate statistics
    $total_events = count($my_events);
    $registered_count = count(array_filter($my_events, fn($e) => $e['status'] === 'registered'));
    $confirmed_count = count(array_filter($my_events, fn($e) => $e['status'] === 'confirmed'));
    $attended_count = count(array_filter($my_events, fn($e) => $e['status'] === 'attended'));
    $cancelled_count = count(array_filter($my_events, fn($e) => $e['status'] === 'cancelled'));
    
} catch (Exception $e) {
    $error = $e->getMessage();
    $my_events = [];
    $total_events = 0;
    $registered_count = 0;
    $confirmed_count = 0;
    $attended_count = 0;
    $cancelled_count = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        .logout-btn {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }
        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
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
        .stats-card.danger { border-left-color: #dc3545; }
        .event-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            height: 100%;
        }
        .event-card .card-body {
            padding: 2rem;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .event-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 1rem 1rem 1rem;
            position: relative;
        }
        .event-date {
            background: rgba(255,255,255,0.1);
            padding: 0.5rem;
            border-radius: 10px;
            text-align: center;
        }
        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            border-radius: 20px;
            padding: 5px 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .no-events {
            text-align: center;
            padding: 3rem;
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
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="events.php">
                                <i class="fas fa-calendar me-2"></i>All Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="my-events.php">
                                <i class="fas fa-list me-2"></i>My Events
                                <?php if ($registered_count > 0): ?>
                                    <span class="badge bg-danger ms-2"><?= $registered_count ?></span>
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
                    <h1 class="h2">My Events</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="events.php" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-search me-1"></i>Browse Events
                            </a>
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

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card primary">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Total Events</h6>
                                    <h3 class="mb-0"><?= $total_events ?></h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up"></i> All time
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
                                    <h6 class="text-muted mb-2">Registered</h6>
                                    <h3 class="mb-0"><?= $registered_count ?></h3>
                                    <small class="text-success">
                                        <i class="fas fa-user-plus"></i> Active
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-user-check fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card info">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Attended</h6>
                                    <h3 class="mb-0"><?= $attended_count ?></h3>
                                    <small class="text-info">
                                        <i class="fas fa-check"></i> Completed
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-check-circle fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card danger">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Cancelled</h6>
                                    <h3 class="mb-0"><?= $cancelled_count ?></h3>
                                    <small class="text-danger">
                                        <i class="fas fa-times"></i> Cancelled
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <h5 class="mb-3">Filter Events</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="status_filter" class="form-label">Status</label>
                            <select class="form-select" id="status_filter" onchange="filterEvents()">
                                <option value="">All Status</option>
                                <option value="registered">Registered</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="attended">Attended</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" placeholder="Search events..." onkeyup="filterEvents()">
                        </div>
                        <div class="col-md-4">
                            <label for="sort" class="form-label">Sort By</label>
                            <select class="form-select" id="sort" onchange="sortEvents()">
                                <option value="date_desc">Newest First</option>
                                <option value="date_asc">Oldest First</option>
                                <option value="title_asc">Title A-Z</option>
                                <option value="title_desc">Title Z-A</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Events List -->
                <div class="row" id="events-container">
                    <?php if (empty($my_events)): ?>
                        <div class="col-12">
                            <div class="no-events">
                                <i class="fas fa-calendar-times fa-4x mb-3"></i>
                                <h5>No events found</h5>
                                <p>You haven't registered for any events yet.</p>
                                <a href="events.php" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Browse Events
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($my_events as $event): ?>
                            <div class="col-lg-6 col-xl-4 mb-4" data-status="<?= $event['status'] ?>" data-title="<?= strtolower($event['title'] ?? '') ?>" data-date="<?= strtotime($event['start_date'] ?? 'now') ?>">
                                <div class="event-card">
                                    <div class="event-header position-relative">
                                        <h6 class="mb-3"><?= htmlspecialchars($event['title'] ?? 'Untitled Event') ?></h6>
                                        <div class="event-date">
                                            <i class="fas fa-calendar-day me-2"></i>
                                            <?= date('M d, Y', strtotime($event['start_date'] ?? 'now')) ?>
                                        </div>
                                        <span class="status-badge bg-<?= $event['status'] === 'registered' ? 'primary' : ($event['status'] === 'confirmed' ? 'success' : ($event['status'] === 'attended' ? 'info' : 'secondary')) ?>">
                                            <?= ucfirst($event['status'] ?? 'unknown') ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'Location TBD') ?>
                                        </p>
                                        <p class="card-text">
                                            <?= strlen($event['description'] ?? '') > 100 ? substr($event['description'], 0, 100) . '...' : ($event['description'] ?? 'No description available') ?>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?= date('H:i', strtotime($event['start_date'] ?? 'now')) ?>
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-tag me-1"></i><?= $event['category_name'] ?? 'Event' ?>
                                            </small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="event-view.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-primary btn-sm flex-fill">
                                                <i class="fas fa-eye me-1"></i>View Details
                                            </a>
                                            <?php if ($event['status'] === 'registered'): ?>
                                            <form method="POST" action="event-handler.php" style="display: inline;">
                                                <input type="hidden" name="action" value="unregister">
                                                <input type="hidden" name="event_id" value="<?= $event['id'] ?? '' ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to unregister from this event?')">
                                                    <i class="fas fa-times me-1"></i>Unregister
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="mt-3 px-3">
                                        <small class="text-muted">
                                            Registered: <?= date('M d, Y H:i', strtotime($event['registration_date'] ?? 'now')) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterEvents() {
            const statusFilter = document.getElementById('status_filter').value.toLowerCase();
            const searchTerm = document.getElementById('search').value.toLowerCase();
            const events = document.querySelectorAll('#events-container > div');
            
            events.forEach(event => {
                const status = event.dataset.status.toLowerCase();
                const title = event.dataset.title;
                
                if ((statusFilter === '' || status === statusFilter) && 
                    (searchTerm === '' || title.includes(searchTerm))) {
                    event.style.display = 'block';
                } else {
                    event.style.display = 'none';
                }
            });
        }
        
        function sortEvents() {
            const sortBy = document.getElementById('sort').value;
            const container = document.getElementById('events-container');
            const events = Array.from(container.children);
            
            events.sort((a, b) => {
                const aTitle = a.dataset.title;
                const bTitle = b.dataset.title;
                const aDate = parseInt(a.dataset.date);
                const bDate = parseInt(b.dataset.date);
                
                switch(sortBy) {
                    case 'date_asc':
                        return aDate - bDate;
                    case 'date_desc':
                        return bDate - aDate;
                    case 'title_asc':
                        return aTitle.localeCompare(bTitle);
                    case 'title_desc':
                        return bTitle.localeCompare(aTitle);
                    default:
                        return 0;
                }
            });
            
            events.forEach(event => container.appendChild(event));
        }
    </script>
</body>
</html>