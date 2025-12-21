<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/models/Event.php';


requireLogin();


 $current_user = [
    'id' => $_SESSION['user_id'] ?? 0,
    'username' => $_SESSION['username'] ?? 'Unknown',
    'full_name' => $_SESSION['full_name'] ?? 'Unknown User',
    'role' => $_SESSION['role'] ?? 'user'
];


 $event = new Event();
 $category = new EventCategory();


 $category_id = $_GET['category'] ?? null;
 $search = $_GET['search'] ?? null;
 $status = $_GET['status'] ?? null;
 $sort = $_GET['sort'] ?? 'date_desc';
 $page = max(1, intval($_GET['page'] ?? 1));
 $limit = 12; 
 $offset = ($page - 1) * $limit;

try {
    
    $total_events = $event->getCount($category_id, $search, $status);
    $total_pages = max(1, ceil($total_events / $limit));
    
    
    if ($page > $total_pages) {
        $page = $total_pages;
        $offset = ($page - 1) * $limit;
    }
    
    
    $events = $event->getAll($limit, $offset, $category_id, $search, $sort, $status);
    $categories = $category->getAll();
} catch (Exception $e) {
    $error = $e->getMessage();
    $events = [];
    $categories = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Events - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        /* Sidebar styles are centralized in assets/css/app.css */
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
        @media (max-width: 767px) {
            .main-content {
                padding: 1rem;
            }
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
        /* Completed badge */
        .completed-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            z-index: 3;
        }
        /* On Going badge */
        .ongoing-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            z-index: 3;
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
            height: 150px;
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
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
        /* Filter Section - Desktop */
        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        
        .filter-section .form-label {
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #495057;
        }
        
        .filter-section .form-control,
        .filter-section .form-select {
            font-size: 0.9rem;
            padding: 0.6rem 0.75rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        
        .filter-section .form-control:focus,
        .filter-section .form-select:focus {
            border-color: #4299e1;
            box-shadow: 0 0 0 0.2rem rgba(66, 153, 225, 0.25);
        }
        
        .filter-section .input-group-text {
            font-size: 0.9rem;
            padding: 0.6rem 0.75rem;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        
        .filter-section .input-group .form-control {
            border-left: none;
            border-radius: 0 8px 8px 0;
        }
        
        /* Filter Section - Mobile */
        @media (max-width: 767px) {
            .filter-section {
                padding: 0.75rem;
                margin-bottom: 1rem;
                border-radius: 10px;
            }
            
            .filter-section .row {
                row-gap: 0.5rem;
            }
            
            .filter-section .form-control,
            .filter-section .form-select {
                font-size: 0.85rem;
                padding: 0.55rem 0.65rem;
                border-radius: 8px;
            }
            
            .filter-section .input-group-text {
                font-size: 0.85rem;
                padding: 0.55rem 0.65rem;
                border-radius: 8px 0 0 8px;
            }
            
            .filter-section .input-group .form-control {
                border-radius: 0 8px 8px 0;
            }
            
            /* Full width search on mobile */
            .filter-section .col-12 {
                margin-bottom: 0.25rem;
            }
            
            /* Side by side category and sort - exactly 50% each */
            .filter-section .col-6 {
                padding-left: 0.25rem;
                padding-right: 0.25rem;
                flex: 0 0 50%;
                max-width: 50%;
            }
        }
        
        .no-events {
            text-align: center;
            padding: 4rem 2rem;
            color: #6c757d;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            max-width: 600px;
            margin: 2rem auto;
        }
        
        .no-events i {
            color: #6c757d;
            opacity: 0.5;
        }
        
        .no-events h5 {
            font-weight: 600;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .no-events p {
            margin-bottom: 1rem;
        }
        
        @media (max-width: 767px) {
            .no-events {
                padding: 2rem 1rem;
                margin: 1rem auto;
            }
            
            .no-events i {
                font-size: 2.5rem !important;
            }
            
            .no-events h5 {
                font-size: 1rem;
            }
            
            .no-events p {
                font-size: 0.85rem;
            }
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
        
        /* Force consistent column widths on desktop only */
        @media (min-width: 992px) {
            .col-lg-4 {
                flex: 0 0 25% !important;
                max-width: 25% !important;
                width: 25% !important;
            }
            
            .col-xl-3 {
                flex: 0 0 25% !important;
                max-width: 25% !important;
                width: 25% !important;
            }
        }
        
        @media (min-width: 768px) and (max-width: 991px) {
            .col-md-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
            }
        }
        
        /* Mobile: full width */
        @media (max-width: 767px) {
            .event-card {
                min-height: auto;
                max-height: none;
            }
        }
        
        /* Card content alignment */
        .event-card {
            width: 100%; /* Full width dari container */
            min-height: 350px; /* Tinggi tetap */
            height: auto; /* Allow content to size card on desktop */
            max-height: none; /* Prevent buttons from being clipped */
            display: flex;
            flex-direction: column;
        }
        
        .event-card .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 1rem; /* Padding yang konsisten */
        }
        
        .event-card .card-title {
            font-size: 0.9rem; /* Font size yang konsisten */
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            min-height: 2.3rem; /* Minimal height untuk title */
            display: -webkit-box;
            line-clamp: 2;
            -webkit-line-clamp: 2; /* Maksimal 2 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .event-card .card-text {
            flex: 1; /* Biar description mengisi sisa space */
            font-size: 0.8rem;
            line-height: 1.35;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            line-clamp: 3;
            -webkit-line-clamp: 3; /* Maksimal 3 baris description */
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
            margin-bottom: 0.4rem;
        }
        
        .info-section {
            margin-bottom: 0.35rem;
        }
        
        .description-section {
            margin-bottom: 0.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .meta-section {
            margin-bottom: 0.4rem;
        }
        
        .button-section {
            margin-top: auto;
        }
        
        /* Responsive Grid Improvements */
        @media (max-width: 576px) {
            .row.g-4 {
                margin: 0 -0.2rem;
            }
            
            .row.g-4 > * {
                padding-left: 0.2rem;
                padding-right: 0.2rem;
                margin-bottom: 0.4rem;
            }
            
            /* Mobile: 2 columns - force 50% width */
            .col-md-6,
            .col-lg-4,
            .col-xl-3,
            .col-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
            }
            
            .event-card {
                height: auto !important;
                min-height: unset !important;
                max-height: none !important;
                border-radius: 10px;
                margin: 0;
                display: flex;
                flex-direction: column;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            }
            
            .event-card .card-body {
                padding: 0.4rem !important;
                display: flex;
                flex-direction: column;
                flex: 1;
                gap: 0.25rem;
            }
            
            .event-card h6,
            .event-card .card-title {
                font-size: 0.72rem !important;
                line-height: 1.1 !important;
                margin-bottom: 0 !important;
                min-height: unset !important;
                max-height: unset !important;
                overflow: hidden;
                text-overflow: ellipsis;
                display: -webkit-box;
                line-clamp: 2;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                font-weight: 600;
            }
            
            .event-card p,
            .event-card .card-text {
                font-size: 0.58rem !important;
                line-height: 1.15 !important;
                margin-bottom: 0 !important;
                overflow: visible !important;
                text-overflow: clip !important;
                display: block !important;
                line-clamp: unset !important;
                -webkit-line-clamp: unset !important;
                -webkit-box-orient: unset !important;
            }
            
            .event-card .info-section {
                display: block !important;
            }
            
            .event-card .info-section .card-text {
                display: block !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                margin-bottom: 0.15rem !important;
            }
            
            .event-card .btn {
                font-size: 0.6rem !important;
                padding: 0.25rem 0.3rem !important;
                margin-top: 0 !important;
            }
            
            .event-card small {
                font-size: 0.5rem !important;
            }
            
            /* Header size per breakpoint: keep mobile short, extend desktop */
            @media (max-width: 576px) {
                .event-image {
                    height: 35px !important;
                    min-height: 35px !important;
                    font-size: 0.85rem !important;
                }
                .event-image i.fas { font-size: 0.85rem !important; }
            }
            @media (min-width: 768px) and (max-width: 991px) {
                .event-image { height: 100px !important; font-size: 1.5rem !important; }
                .event-image i.fas { font-size: 1.5rem !important; }
            }
            @media (min-width: 992px) {
                .event-image { height: 180px !important; font-size: 2.4rem !important; }
                .event-image i.fas { font-size: 2.4rem !important; }
            }
            
            .category-badge,
            .status-badge,
            .completed-badge,
            .ongoing-badge {
                font-size: 0.48rem !important;
                padding: 1px 4px !important;
                border-radius: 6px !important;
            }
            
            .title-section {
                margin-bottom: 0 !important;
            }
            
            .info-section {
                margin-bottom: 0 !important;
            }
            
            .description-section {
                display: none !important;
            }
            
            .meta-section {
                display: none !important;
            }
            
            .button-section {
                margin-top: 0 !important;
            }
            
            .button-section .d-flex {
                gap: 0.12rem !important;
                align-items: center !important;
            }
            
            .button-section form {
                display: inline-flex !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .button-section .btn {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            
            /* Compact icon spacing */
            .event-card i.fas {
                margin-right: 0.12rem !important;
            }
            
            /* Page header mobile */
            .d-flex.justify-content-between.flex-wrap h1 {
                font-size: 1.3rem;
                margin-bottom: 0.5rem;
            }
            
            .btn-toolbar {
                width: 100%;
            }
            
            .btn-toolbar .btn {
                font-size: 0.8rem;
                padding: 0.4rem 0.6rem;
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
                min-height: 320px;
                max-height: none;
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
            .event-card {
                min-height: 340px;
                max-height: none;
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
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="row align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div class="col">
                    <h1 class="h2 mb-0">All Events</h1>
                </div>
                <div class="col-auto">
                    <?php if ($current_user['role'] === 'admin'): ?>
                        <a href="event-create.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Create Event
                        </a>
                    <?php endif; ?>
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
                    <form method="GET" class="row g-2 align-items-end" id="filter-form">
                        <!-- Search - Full Width on Top -->
                        <div class="col-12 col-md-4">
                            <label for="search" class="form-label d-none d-md-block">Search</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search events...">
                            </div>
                        </div>
                        
                        <!-- Category and Sort - Below Search -->
                        <div class="col-6 col-md-4">
                            <label for="category" class="form-label d-none d-md-block">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($category_id == $cat['id']) ? 'selected' : '' ?>>
                                        <?= $cat['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label for="sort" class="form-label d-none d-md-block">Sort By</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="date_desc" <?= ($sort === 'date_desc') ? 'selected' : '' ?>>Newest</option>
                                <option value="date_asc" <?= ($sort === 'date_asc') ? 'selected' : '' ?>>Oldest</option>
                                <option value="title_asc" <?= ($sort === 'title_asc') ? 'selected' : '' ?>>A-Z</option>
                                <option value="title_desc" <?= ($sort === 'title_desc') ? 'selected' : '' ?>>Z-A</option>
                            </select>
                        </div>
                    </form>
                </div>

                <!-- Events Grid -->
                <div class="row g-4" id="events-grid">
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
                            <?php 
                                
                                $isCompleted = !empty($event['is_completed']);
                                $isOngoing = !empty($event['is_ongoing']);
                            ?>
                            <div class="col-lg-4 col-xl-3 col-md-6 col-6 mb-2 mb-md-4" data-title="<?= strtolower(htmlspecialchars($event['title'] ?? '')) ?>" data-date="<?= strtotime($event['start_date'] ?? 'now') ?>" data-category="<?= $event['category_id'] ?? '' ?>" data-status="<?= $event['status'] ?? '' ?>">
                                <div class="card event-card h-100">
                                    <div class="event-image position-relative">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php if (!$isCompleted && !$isOngoing): ?>
                                        <span class="status-badge bg-<?= $event['status'] === 'draft' ? 'warning' : ($event['status'] === 'cancelled' ? 'danger' : 'info') ?>">
                                            <?= $event['status'] === 'published' ? 'Published' : ucfirst($event['status']) ?>
                                        </span>
                                        <?php endif; ?>
                                        <?php if ($isCompleted): ?>
                                        <span class="completed-badge bg-info">Completed</span>
                                        <?php elseif ($isOngoing): ?>
                                        <span class="ongoing-badge bg-info">On Going</span>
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
                                                <i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($event['start_date'] ?? 'now')) ?>
                                            </p>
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
                                        <div class="button-section mt-auto" style="display:block !important; position:relative; z-index:2;">
                                            <div class="d-flex gap-2">
                                                <a href="event-view.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-primary btn-sm flex-fill">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                                <?php if ($current_user['role'] === 'admin'): ?>
                                                <a href="event-edit.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-secondary btn-sm" style="flex: 0 0 auto;">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form method="POST" action="event-handler.php" style="display:inline;margin:0;">
                                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="event_id" value="<?= $event['id'] ?? '' ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this event? This cannot be undone.')" style="flex: 0 0 auto;">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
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
                <div class="d-flex justify-content-between align-items-center mt-4 pagination-wrapper">
                    <div class="text-muted pagination-info">
                        Showing <?= min($offset + 1, $total_events) ?> - <?= min($offset + $limit, $total_events) ?> of <?= $total_events ?> events
                    </div>
                    <nav aria-label="Page navigation">
                        <ul class="pagination mb-0">
                            <!-- Previous Button -->
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= max(1, $page - 1) ?><?= $category_id ? '&category=' . $category_id : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort ? '&sort=' . $sort : '' ?>" aria-label="Previous">
                                    <span aria-hidden="true" class="d-none d-md-inline">&laquo; Previous</span>
                                    <span aria-hidden="true" class="d-inline d-md-none">&laquo;</span>
                                </a>
                            </li>
                            
                            <?php
                            
                            $range = 2; 
                            $start = max(1, $page - $range);
                            $end = min($total_pages, $page + $range);
                            
                            
                            if ($start > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=1<?= $category_id ? '&category=' . $category_id : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort ? '&sort=' . $sort : '' ?>">1</a>
                                </li>
                                <?php if ($start > 2): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <!-- Page Numbers -->
                            <?php for ($i = $start; $i <= $end; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?><?= $category_id ? '&category=' . $category_id : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort ? '&sort=' . $sort : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <!-- Last page -->
                            <?php if ($end < $total_pages): ?>
                                <?php if ($end < $total_pages - 1): ?>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                <?php endif; ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $total_pages ?><?= $category_id ? '&category=' . $category_id : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort ? '&sort=' . $sort : '' ?>"><?= $total_pages ?></a>
                                </li>
                            <?php endif; ?>
                            
                            <!-- Next Button -->
                            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= min($total_pages, $page + 1) ?><?= $category_id ? '&category=' . $category_id : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort ? '&sort=' . $sort : '' ?>" aria-label="Next">
                                    <span aria-hidden="true" class="d-none d-md-inline">Next &raquo;</span>
                                    <span aria-hidden="true" class="d-inline d-md-none">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
                
                <style>
                    @media (max-width: 767px) {
                        .pagination-wrapper {
                            flex-direction: column;
                            gap: 1rem;
                        }
                        
                        .pagination-info {
                            font-size: 0.75rem;
                            width: 100%;
                            text-align: center;
                        }
                        
                        .pagination {
                            font-size: 0.8rem;
                        }
                        
                        .pagination .page-link {
                            padding: 0.35rem 0.6rem;
                            font-size: 0.8rem;
                        }
                        
                        .pagination .page-item.disabled .page-link {
                            display: none;
                        }
                    }
                </style>
                <?php endif; ?>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Keep category/sort server-submission, but make search local and smooth (debounced)
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('filter-form');
            const category = document.getElementById('category');
            const sort = document.getElementById('sort');
            const search = document.getElementById('search');

            if (category) {
                category.addEventListener('change', function() { form.submit(); });
            }

            if (sort) {
                sort.addEventListener('change', function() { form.submit(); });
            }

            // Local, debounced filtering for smoother UX (matches my-events)
            if (search) {
                const container = document.getElementById('events-grid');
                function filterLocal() {
                    const term = search.value.trim().toLowerCase();
                    if (!container) return;
                    const items = container.querySelectorAll(':scope > div');
                    items.forEach(item => {
                        const title = (item.dataset.title || '').toLowerCase();
                        if (term === '' || title.includes(term)) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                }

                // simple debounce
                let debounceTimer = null;
                search.addEventListener('input', function (e) {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(filterLocal, 180);
                });

                // Submit on Enter (allow server search when user explicitly presses Enter)
                search.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        form.submit();
                    }
                });
            }
        });
    </script>
    
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>