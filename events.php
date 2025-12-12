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

// Get events with filters
$category_id = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

try {
    if ($search) {
        $events = $event->search($search, $category_id);
    } else {
        $events = $event->getAll($limit, $offset, $category_id);
    }
    
    $categories = $category->getAll();
    
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    $events = [];
    $categories = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Events - Sistem Manajemen Event Mahasiswa <!-- Events count: <?php echo count($events); ?> --></title>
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
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .main-content {
            padding: 2rem;
        }
        .event-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .event-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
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
        .status-badge {
            position: absolute;
            top: 10px;
            left: 10px;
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
        .col-xl-4 {
            display: inline-block !important;
            width: 33.333% !important;
            vertical-align: top !important;
            margin-right: 0 !important;
            margin-bottom: 1rem !important;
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
                            <a class="nav-link active" href="events.php">
                                <i class="fas fa-calendar me-2"></i>All Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my-events.php">
                                <i class="fas fa-user-calendar me-2"></i>My Events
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
                            <a class="nav-link text-danger" href="auth.php?action=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">All Events</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <?php if ($current_user['role'] === 'admin'): ?>
                            <a href="event-create.php" class="btn btn-primary">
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

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <!-- Filters -->
                <div class="filter-section">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search Events</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search by title or description...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($category_id == $cat['id']) ? 'selected' : '' ?>>
                                        <?= $cat['name'] ?> (<?= $cat['event_count'] ?? 0 ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="events.php" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times me-2"></i>Clear
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Events Grid -->
                <div class="row">
                    <?php if (empty($events)): ?>
                        <div class="col-12">
                            <div class="no-events">
                                <i class="fas fa-calendar-times fa-4x mb-3"></i>
                                <h5>No events found</h5>
                                <p>Try adjusting your filters or check back later!</p>
                                <?php if ($current_user['role'] === 'admin'): ?>
                                <a href="event-create.php" class="btn btn-primary mt-3">
                                    <i class="fas fa-plus me-2"></i>Create First Event
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($events as $event): ?>
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="card event-card">
                                    <div class="event-image position-relative">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php if ($event['status'] !== 'published'): ?>
                                        <span class="status-badge bg-<?= $event['status'] === 'draft' ? 'warning' : ($event['status'] === 'cancelled' ? 'danger' : 'info') ?>">
                                            <?= ucfirst($event['status']) ?>
                                        </span>
                                        <?php endif; ?>
                                        <span class="category-badge" style="background-color: <?= $event['category_color'] ?? '#007bff' ?>; color: white;">
                                            <?= $event['category_name'] ?? 'Event' ?>
                                        </span>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title text-truncate"><?= htmlspecialchars($event['title'] ?? 'Untitled Event') ?></h6>
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'Location TBD') ?>
                                        </p>
                                        <p class="card-text flex-grow-1">
                                            <?= strlen($event['description'] ?? '') > 120 ? substr($event['description'], 0, 120) . '...' : ($event['description'] ?? 'No description available') ?>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-users me-1"></i><?= $event['participant_count'] ?? 0 ?> / <?= $event['max_participants'] ?? '∞' ?>
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?= date('M d, H:i', strtotime($event['start_date'] ?? 'now')) ?>
                                            </small>
                                        </div>
                                    </div>
                                        <div class="d-flex gap-2">
                                            <a href="event-view.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-primary btn-sm flex-fill">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                            <?php if ($current_user['role'] === 'admin'): ?>
                                            <a href="event-edit.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if (!$search && !empty($events) && count($events) >= $limit): ?>
                    <nav aria-label="Events pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page - 1 ?><?= $category_id ? "&category=$category_id" : '' ?>">Previous</a>
                                </li>
                            <?php endif; ?>
                            
                            <li class="page-item active">
                                <span class="page-link"><?= $page ?></span>
                            </li>
                            
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?><?= $category_id ? "&category=$category_id" : '' ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>