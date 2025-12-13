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

// Get event ID
$event_id = $_GET['id'] ?? null;

if (!$event_id) {
    header('Location: events.php');
    exit();
}

// Initialize models
$event = new Event();
$participant = new EventParticipant();

// Get event details
try {
    $event_details = $event->getById($event_id);
    if (!$event_details) {
        $_SESSION['error'] = "Event not found";
        header('Location: events.php');
        exit();
    }
    
    // Check if user is registered
    $is_registered = $participant->isRegistered($event_id, $current_user['id']);
    $participants = $participant->getParticipants($event_id);
    
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: events.php');
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'register':
                try {
                    $participant->register($event_id, $current_user['id'], $_POST['notes'] ?? null);
                    $_SESSION['success'] = "Successfully registered for event!";
                } catch (Exception $e) {
                    $_SESSION['error'] = $e->getMessage();
                }
                header("Location: event-view.php?id=$event_id");
                exit();
                break;
                
            case 'unregister':
                try {
                    $participant->unregister($event_id, $current_user['id']);
                    $_SESSION['success'] = "Successfully unregistered from event!";
                } catch (Exception $e) {
                    $_SESSION['error'] = $e->getMessage();
                }
                header("Location: event-view.php?id=$event_id");
                exit();
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event_details['title']) ?> - Event Details</title>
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
        .event-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .event-image {
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            border-radius: 15px;
            margin-bottom: 1rem;
        }
        .category-badge {
            background-color: <?= $event_details['category_color'] ?>;
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
        }
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        .participants-table {
            max-height: 400px;
            overflow-y: auto;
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
                        <small class="text-white-50">Welcome, <?= htmlspecialchars($current_user['full_name']) ?></small>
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
                    <h1 class="h2">Event Details</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="events.php" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Events
                            </a>
                            <?php if ($current_user['role'] === 'admin'): ?>
                            <a href="event-edit.php?id=<?= $event_id ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit me-1"></i>Edit Event
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <!-- Event Header -->
                <div class="event-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2><?= htmlspecialchars($event_details['title']) ?></h2>
                            <p class="lead mb-0">
                                <i class="fas fa-tag me-2"></i>
                                <span class="category-badge"><?= $event_details['category_name'] ?></span>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <h5 class="mb-1">
                                <?= $event_details['participant_count'] ?> / <?= $event_details['max_participants'] ?? '∞' ?>
                            </h5>
                            <small class="text-white-50">Participants</small>
                        </div>
                    </div>
                </div>

                <!-- Event Image -->
                <div class="event-image">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <!-- Event Info -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="info-card">
                            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Event Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Date & Time:</strong><br>
                                    <i class="fas fa-clock me-2 text-muted"></i>
                                    <?= date('l, F j, Y - H:i', strtotime($event_details['start_date'])) ?>
                                    <?php if ($event_details['end_date']): ?>
                                        <br>to <?= date('H:i', strtotime($event_details['end_date'])) ?>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Location:</strong><br>
                                    <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                    <?= htmlspecialchars($event_details['location']) ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Type:</strong><br>
                                    <i class="fas fa-laptop me-2 text-muted"></i>
                                    <?= ucfirst($event_details['event_type']) ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Status:</strong><br>
                                    <span class="badge bg-<?= $event_details['status'] === 'published' ? 'success' : ($event_details['status'] === 'draft' ? 'warning' : 'info') ?>">
                                        <?= ucfirst($event_details['status']) ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <strong>Description:</strong>
                                <p class="mt-2"><?= nl2br(htmlspecialchars($event_details['description'])) ?></p>
                            </div>
                            
                            <?php if ($event_details['registration_deadline']): ?>
                            <div class="mt-3">
                                <strong>Registration Deadline:</strong><br>
                                <i class="fas fa-calendar-times me-2 text-muted"></i>
                                <?= date('l, F j, Y - H:i', strtotime($event_details['registration_deadline'])) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="info-card">
                            <h5 class="mb-3"><i class="fas fa-user me-2"></i>Organizer</h5>
                            <p><strong>Name:</strong> <?= htmlspecialchars($event_details['organizer_name']) ?></p>
                            <p><strong>Username:</strong> <?= htmlspecialchars($event_details['organizer_username']) ?></p>
                            
                            <?php if ($event_details['meeting_link']): ?>
                            <div class="mt-3">
                                <strong>Meeting Link:</strong><br>
                                <a href="<?= htmlspecialchars($event_details['meeting_link']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-video me-1"></i>Join Meeting
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Registration Section -->
                <div class="info-card">
                    <h5 class="mb-3"><i class="fas fa-user-plus me-2"></i>Registration</h5>
                    
                    <?php if ($is_registered): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>You are registered for this event!</strong>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="unregister">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to unregister from this event?')">
                                <i class="fas fa-times me-2"></i>Unregister from Event
                            </button>
                        </form>
                    <?php else: ?>
                        <?php 
                        $is_full = $event_details['max_participants'] && $event_details['participant_count'] >= $event_details['max_participants'];
                        $deadline_passed = $event_details['registration_deadline'] && strtotime($event_details['registration_deadline']) < time();
                        ?>
                        
                        <?php if ($is_full): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>This event is full!</strong>
                            </div>
                        <?php elseif ($deadline_passed): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Registration deadline has passed!</strong>
                            </div>
                        <?php else: ?>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="register">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Additional Notes (Optional)</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any special requirements or notes..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-user-plus me-2"></i>Register for Event
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Participants List -->
                <?php if (!empty($participants) && ($current_user['role'] === 'admin' || $is_registered)): ?>
                <div class="info-card">
                    <h5 class="mb-3"><i class="fas fa-users me-2"></i>Participants (<?= count($participants) ?>)</h5>
                    
                    <div class="table-responsive participants-table">
                        <table class="table table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Registration Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($participants as $participant): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($participant['full_name']) ?></td>
                                        <td><?= htmlspecialchars($participant['username']) ?></td>
                                        <td><?= htmlspecialchars($participant['email']) ?></td>
                                        <td><?= htmlspecialchars($participant['phone'] ?? 'N/A') ?></td>
                                        <td><?= date('M d, Y H:i', strtotime($participant['registration_date'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $participant['status'] === 'registered' ? 'primary' : ($participant['status'] === 'confirmed' ? 'success' : ($participant['status'] === 'attended' ? 'info' : 'secondary')) ?>">
                                                <?= ucfirst($participant['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>