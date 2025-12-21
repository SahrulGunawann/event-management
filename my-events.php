<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/models/Event.php';

$current_user = [
    'id' => $_SESSION['user_id'] ?? 0,
    'username' => $_SESSION['username'] ?? 'User',
    'full_name' => $_SESSION['full_name'] ?? 'User',
    'role' => $_SESSION['role'] ?? 'user'
];


$event = new Event();
$participant = new EventParticipant();
$category = new EventCategory();

try {
    $uid = $current_user['id'];
    $my_events = $participant->getUserEvents($uid) ?: [];
    $registered_count = count($my_events);
    $attended_count = count($participant->getUserEvents($uid, 'attended'));
    $cancelled_count = count($participant->getUserEvents($uid, 'cancelled'));
    $total_events = count($event->getAll(1000, 0, null, null, 'date_asc', 'published'));
} catch (Exception $e) {
    $my_events = [];
    $registered_count = 0;
    $attended_count = 0;
    $cancelled_count = 0;
    $total_events = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php $cssPath = __DIR__ . '/assets/css/app.css'; ?>
    <link href="/assets/css/app.css?v=<?= file_exists(
        $cssPath
    ) ? filemtime($cssPath) : time() ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Match dashboard mobile stats layout: two-up grid, equal height */
        .stats-row > [class*='col-'] { display: flex; }
        .stats-row .stats-card { width: 100%; height: 100%; }
        
        /* Stats card styling */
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
        
        /* Card base styles and hover animation (desktop) */
        .event-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        /* Apply lift-on-hover / touch feedback for all devices (desktop + mobile) */
        .event-card:hover,
        .event-card:focus-within {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        /* Slightly smaller lift while pressing on touch devices */
        .event-card:active {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        /* Event card components */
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
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            z-index: 3;
        }
        
        .event-card .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 1rem;
        }
        
        .event-card .card-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .event-card .btn {
            border-radius: 8px;
        }
        
        .filter-section {
            background: #fff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 2rem;
        }
        
        .no-events {
            text-align: center;
            padding: 4rem 2rem;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        
        .no-events i {
            color: #6c757d;
            opacity: 0.5;
        }
        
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

        /* Match All Events card sizing on mobile */
        @media (max-width: 576px) {
            #events-container .col-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                padding-left: 0.2rem !important;
                padding-right: 0.2rem !important;
                margin-bottom: 0.4rem !important;
            }
            .event-card {
                border-radius: 10px;
            }
            .event-image {
                height: 120px !important;
                font-size: 2rem !important;
            }
            .category-badge {
                padding: 3px 8px !important;
                font-size: 0.65rem !important;
            }
            .status-badge {
                padding: 3px 8px !important;
                font-size: 0.65rem !important;
            }
            .event-card .card-body {
                padding: 0.6rem !important;
            }
            .event-card .card-title {
                font-size: 0.85rem !important;
                margin-bottom: 0.5rem !important;
                line-height: 1.3 !important;
                display: -webkit-box !important;
                line-clamp: 2 !important;
                -webkit-line-clamp: 2 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
            }
            .event-card .card-text,
            .event-card p,
            .event-card small {
                font-size: 0.7rem !important;
                line-height: 1.3 !important;
            }
            .event-card .description-section .card-text {
                display: -webkit-box;
                line-clamp: 2;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                margin-bottom: 0.5rem !important;
            }
            .event-card .btn {
                padding: 0.35rem 0.5rem !important;
                font-size: 0.72rem !important;
            }
            .event-card .d-flex.gap-2 {
                gap: 0.3rem !important;
            }
            .event-card .meta-section {
                margin-bottom: 0.5rem !important;
            }
            .no-events {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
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
                <div class="row mb-4 stats-row">
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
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
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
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
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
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
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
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
                        <div class="col-lg-4 col-md-6 col-12 mb-2 mb-md-0">
                            <label for="status_filter" class="form-label">Status</label>
                            <select class="form-select" id="status_filter" onchange="filterEvents()">
                                <option value="">All Status</option>
                                <option value="registered">Registered</option>
                                <option value="attended">Attended</option>
                                <option value="ongoing">On Going</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" placeholder="Search events..." onkeyup="filterEvents()">
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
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
                            <div class="col-lg-4 col-xl-3 col-md-6 col-6 mb-2 mb-md-4" data-status="<?= $event['status'] ?>" data-title="<?= strtolower($event['title'] ?? '') ?>" data-date="<?= strtotime($event['start_date'] ?? 'now') ?>">
                                <div class="card event-card h-100">
                                    <div class="event-image position-relative">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span class="status-badge bg-<?= $event['status'] === 'registered' ? 'info' : ($event['status'] === 'attended' ? 'success' : ($event['status'] === 'ongoing' ? 'warning' : 'secondary')) ?>">
                                            <?= ucfirst(str_replace('_', ' ', $event['status'] ?? 'unknown')) ?>
                                        </span>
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
                                                    <i class="fas fa-clock me-1"></i><?= date('H:i', strtotime($event['start_date'] ?? 'now')) ?>
                                                </small>
                                                <small class="text-muted">
                                                    Registered: <?= date('d M Y', strtotime($event['registration_date'] ?? 'now')) ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="button-section mt-auto">
                                            <div class="d-flex gap-2">
                                                <a href="event-view.php?id=<?= $event['event_id'] ?? $event['id'] ?? '' ?>" class="btn btn-primary btn-sm flex-fill">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                                <?php if ($event['status'] === 'registered'): ?>
                                                <form method="POST" action="event-handler.php" style="display:inline;margin:0;">
                                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                                    <input type="hidden" name="action" value="unregister">
                                                    <input type="hidden" name="event_id" value="<?= $event['event_id'] ?? $event['id'] ?? '' ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to unregister from this event?')">
                                                        <i class="fas fa-times me-1"></i>Unregister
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
        </main>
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
    
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>