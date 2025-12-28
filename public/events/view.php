<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../models/Event.php';
require_once __DIR__ . '/../../services/GoogleService.php';

if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
    exit();
}

$current_user = [
    'id' => $_SESSION['user_id'] ?? 0,
    'username' => $_SESSION['username'] ?? 'User',
    'full_name' => $_SESSION['full_name'] ?? 'User',
    'role' => $_SESSION['role'] ?? 'user'
];

$event = new Event();
$participant = new EventParticipant();

$event_id = intval($_GET['id'] ?? 0);

try {
    if (!$event_id) {
        throw new Exception('Event not found');
    }

    $event_details = $event->getById($event_id);
    if (!$event_details) {
        throw new Exception('Event not found');
    }
    if (($event_details['status'] ?? '') !== 'published' && ($current_user['role'] ?? 'user') !== 'admin') {
        $_SESSION['error'] = 'Event tidak ditemukan atau belum dipublikasikan.';
        redirect('index.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    redirect('index.php');
    exit();
}

$now = time();
$hasStart = isset($event_details['start_date']) && !empty($event_details['start_date']);
$hasEnd = isset($event_details['end_date']) && !empty($event_details['end_date']);
$startTs = $hasStart ? strtotime($event_details['start_date']) : null;
$endTs = $hasEnd ? strtotime($event_details['end_date']) : null;

$isCompleted = $hasEnd && $endTs !== false && $endTs < $now;
$isOngoing = !$isCompleted && $hasStart && $startTs !== false && $startTs <= $now && (!$hasEnd || ($endTs !== false && $endTs >= $now));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    try {
        if ($action === 'register') {
            
            if ($isOngoing) {
                throw new Exception('Registration is closed because this event is currently happening!');
            }
            if ($isCompleted) {
                throw new Exception('Registration is closed because this event has already ended!');
            }
            $participant->register($event_id, $current_user['id'], $_POST['notes'] ?? null);
            $_SESSION['success'] = 'Berhasil mendaftar ke event!';

            
            try {
                $gs = new GoogleService();
                $tokenRow = $gs->getTokenRowForUser($current_user['id']);
                if ($tokenRow) {
                    $payload = [
                        'title' => $event_details['title'] ?? 'Event',
                        'summary' => $event_details['title'] ?? 'Event',
                        'description' => strip_tags($event_details['description'] ?? ''),
                        'start' => $event_details['start_date'] ? substr($event_details['start_date'],0,19) : null,
                        'end' => $event_details['end_date'] ? substr($event_details['end_date'],0,19) : null,
                        'location' => $event_details['location'] ?? null,
                        'timezone' => 'Asia/Jakarta'
                    ];
                    $res = $gs->createEventForUser(intval($current_user['id']), $payload);
                    if ($res) {
                        error_log('Google event created for user=' . $current_user['id'] . ' event=' . ($res['id'] ?? ''));
                    } else {
                        error_log('Failed to create Google event for user=' . $current_user['id'] . ' event_id=' . $event_id);
                    }
                }
            } catch (Exception $e) {
                error_log('Error pushing event to Google for user=' . ($current_user['id'] ?? 'unknown') . ': ' . $e->getMessage());
            }
        } elseif ($action === 'unregister') {
            $participant->unregister($event_id, $current_user['id']);
            $_SESSION['success'] = 'Berhasil membatalkan pendaftaran event!';
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    redirect('view.php?id=' . $event_id);
    exit();
}


try {
    $participants = $participant->getParticipants($event_id);
} catch (Exception $e) {
    $participants = [];
}

try {
    $is_registered = $participant->isRegistered($event_id, $current_user['id']);
} catch (Exception $e) {
    $is_registered = false;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event_details['title']) ?> - Event Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/app.css') ?>" rel="stylesheet">
    <link rel="icon" href="<?= asset_url('assets/images/logo.png') ?>" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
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
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .event-image {
            height: 300px;
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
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
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Event Details</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                            <a href="index.php" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Events
                            </a>
                            <?php if ($current_user['role'] === 'admin'): ?>
                            <a href="<?= APP_BASE_URL ?>events/edit.php?id=<?= $event_id ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit me-1"></i>Edit Event
                            </a>
                            <form method="POST" action="<?= APP_BASE_URL ?>api/event-handler.php" style="display:inline;margin-left:8px;">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus event ini?')">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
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

                <div class="event-image">
                    <i class="fas fa-calendar-alt"></i>
                </div>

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

                <div class="info-card">
                    <h5 class="mb-3"><i class="fas fa-user-plus me-2"></i>Registration</h5>
                    
                    <?php if ($is_registered): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Anda sudah terdaftar untuk event ini!</strong>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="unregister">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin membatalkan pendaftaran event ini?')">
                                <i class="fas fa-times me-2"></i>Batalkan Pendaftaran
                            </button>
                        </form>
                    <?php else: ?>
                        <?php 
                        $is_full = $event_details['max_participants'] && $event_details['participant_count'] >= $event_details['max_participants'];
                        $deadline_passed = $event_details['registration_deadline'] && strtotime($event_details['registration_deadline']) < time();
                        ?>
                        
                        <?php if ($isOngoing): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Pendaftaran Ditutup!</strong> Acara sedang berlangsung.
                            </div>
                        <?php elseif ($isCompleted): ?>
                            <div class="alert alert-secondary">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Event Completed!</strong> This event has already finished.
                            </div>
                        <?php elseif ($is_full): ?>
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

                <?php if (!empty($participants) && $current_user['role'] === 'admin'): ?>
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
                                            <span class="badge bg-<?= $participant['status'] === 'registered' ? 'primary' : ($participant['status'] === 'attended' ? 'info' : 'secondary') ?>">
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

    <?php include __DIR__ . '/../../partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>