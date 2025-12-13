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
 $limit = 8; // Ubah dari 12 jadi 8 card per halaman (2 baris × 4 kolom)
 $offset = ($page - 1) * $limit;

try {
    if ($search) {
        $events = $event->search($search, $category_id);
        $total_events = count($events); // For search, get all results
    } else {
        $events = $event->getAll($limit, $offset, $category_id);
        // Get total count for pagination
        $all_events = $event->getAll(1000, 0, $category_id); // Get all events for count
        $total_events = count($all_events);
    }
    
    $categories = $category->getAll();
    
    // Calculate total pages for pagination
    $total_pages = ceil($total_events / $limit);
    
} catch (Exception $e) {
    $error = $e->getMessage();
    $events = [];
    $categories = [];
    $total_pages = 1;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Events - Sistem Manajemen Event Mahasiswa</title>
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
        .event-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .event-card .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .event-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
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
        
        /* Fix card width consistency */
        .row.g-4 {
            display: flex;
            flex-wrap: wrap;
        }
        
        .row.g-4 > * {
            display: flex;
            flex: 0 0 auto; /* Biar width menyesuaikan content */
            width: 100%; /* Force full width dari parent */
        }
        
        /* Force consistent column widths */
        .col-lg-4 {
            flex: 0 0 25% !important; /* Force 25% width */
            max-width: 25% !important;
            width: 25% !important;
        }
        
        .col-xl-3 {
            flex: 0 0 25% !important; /* Force 25% width */
            max-width: 25% !important;
            width: 25% !important;
        }
        
        .col-md-6 {
            flex: 0 0 50% !important; /* Force 50% width */
            max-width: 50% !important;
            width: 50% !important;
        }
        
        /* Card content alignment */
        .event-card {
            width: 100%; /* Full width dari container */
            min-height: 480px; /* Tinggi tetap */
            max-height: 480px; /* Maksimal height */
            display: flex;
            flex-direction: column;
        }
        
        .event-card .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 1.25rem; /* Padding yang konsisten */
        }
        
        .event-card .card-title {
            font-size: 1rem; /* Font size yang konsisten */
            font-weight: 600;
            margin-bottom: 0.75rem;
            line-height: 1.3;
            min-height: 2.6rem; /* Minimal height untuk title */
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Maksimal 2 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .event-card .card-text {
            flex: 1; /* Biar description mengisi sisa space */
            font-size: 0.9rem;
            line-height: 1.4;
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 4; /* Maksimal 4 baris description */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .event-card .flex-grow-1 {
            flex-grow: 1;
            min-height: 80px; /* Minimal height untuk description */
        }
        
        /* Card sections styling */
        .title-section {
            margin-bottom: 0.5rem;
        }
        
        .info-section {
            margin-bottom: 0.5rem;
        }
        
        .description-section {
            margin-bottom: 0.75rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .meta-section {
            margin-bottom: 0.5rem;
        }
        
        .button-section {
            margin-top: auto;
        }
        
        /* Responsive Grid Improvements */
        @media (max-width: 576px) {
            .row.g-4 > * {
                padding: 0.5rem !important;
            }
            .event-card .card-body {
                padding: 1rem !important;
            }
            .event-card h6 {
                font-size: 0.9rem !important;
            }
            .event-card p {
                font-size: 0.8rem !important;
            }
            /* Mobile: 1 column - force full width */
            .col-md-6,
            .col-lg-4,
            .col-xl-3 {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                width: 100% !important;
            }
            .event-card {
                min-height: 380px;
                max-height: 380px;
            }
        }
        
        @media (min-width: 577px) and (max-width: 768px) {
            .row.g-4 > * {
                padding: 0.75rem !important;
            }
            /* Tablet: 2 columns - force consistent width */
            .col-md-6,
            .col-lg-4,
            .col-xl-3 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
            }
            .event-card {
                min-height: 420px;
                max-height: 420px;
            }
        }
        
        @media (min-width: 769px) and (max-width: 992px) {
            .row.g-4 > * {
                padding: 1rem !important;
            }
            /* Small Desktop: 2 columns - force consistent width */
            .col-lg-4,
            .col-xl-3 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
            }
            .col-md-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
            }
        }
        
        @media (min-width: 993px) and (max-width: 1200px) {
            /* Medium Desktop: 3 columns - force consistent width */
            .col-lg-4,
            .col-xl-3 {
                flex: 0 0 33.333333% !important;
                max-width: 33.333333% !important;
                width: 33.333333% !important;
            }
            .col-md-6 {
                flex: 0 0 33.333333% !important;
                max-width: 33.333333% !important;
                width: 33.333333% !important;
            }
        }
        
        @media (min-width: 1201px) {
            /* Large Desktop: 4 columns - force consistent width */
            .col-xl-3 {
                flex: 0 0 25% !important;
                max-width: 25% !important;
                width: 25% !important;
            }
            .col-lg-4 {
                flex: 0 0 25% !important;
                max-width: 25% !important;
                width: 25% !important;
            }
            .col-md-6 {
                flex: 0 0 25% !important;
                max-width: 25% !important;
                width: 25% !important;
            }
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
                                <i class="fas fa-list me-2"></i>My Events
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
                <div class="row g-4">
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
                            <div class="col-lg-4 col-xl-3 col-md-6 mb-4">
                                <div class="card event-card h-100">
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
                                        <div class="title-section">
                                            <h6 class="card-title"><?= htmlspecialchars($event['title'] ?? 'Untitled Event') ?></h6>
                                        </div>
                                        <div class="info-section">
                                            <p class="card-text text-muted small mb-2">
                                                <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'Location TBD') ?>
                                            </p>
                                        </div>
                                        <div class="description-section flex-grow-1">
                                            <p class="card-text">
                                                <?= strlen($event['description'] ?? '') > 150 ? substr($event['description'], 0, 150) . '...' : ($event['description'] ?? 'No description available') ?>
                                            </p>
                                        </div>
                                        <div class="meta-section mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-users me-1"></i><?= $event['participant_count'] ?? 0 ?> / <?= $event['max_participants'] ?? '∞' ?>
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i><?= date('M d, H:i', strtotime($event['start_date'] ?? 'now')) ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="button-section mt-auto">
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
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Events pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page - 1 ?><?= $category_id ? "&category=$category_id" : '' ?><?= $search ? "&search=" . urlencode($search) : '' ?>">Previous</a>
                                </li>
                            <?php endif; ?>
                            
                            <?php 
                            // Show page numbers
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            
                            if ($start_page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=1<?= $category_id ? "&category=$category_id" : '' ?><?= $search ? "&search=" . urlencode($search) : '' ?>">1</a>
                                </li>
                                <?php if ($start_page > 2): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <?php if ($i == $page): ?>
                                        <span class="page-link"><?= $i ?></span>
                                    <?php else: ?>
                                        <a class="page-link" href="?page=<?= $i ?><?= $category_id ? "&category=$category_id" : '' ?><?= $search ? "&search=" . urlencode($search) : '' ?>"><?= $i ?></a>
                                    <?php endif; ?>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($end_page < $total_pages): ?>
                                <?php if ($end_page < $total_pages - 1): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $total_pages ?><?= $category_id ? "&category=$category_id" : '' ?><?= $search ? "&search=" . urlencode($search) : '' ?>"><?= $total_pages ?></a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page + 1 ?><?= $category_id ? "&category=$category_id" : '' ?><?= $search ? "&search=" . urlencode($search) : '' ?>">Next</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    
                    <!-- Page info -->
                    <div class="text-center mt-2">
                        <small class="text-muted">
                            Showing <?= count($events) ?> of <?= $total_events ?> events - Page <?= $page ?> of <?= $total_pages ?>
                        </small>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>