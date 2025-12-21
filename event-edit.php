<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/models/Event.php';

requireLogin();

if ($_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = 'You do not have permission to edit events. Only administrators can edit events.';
    redirect('dashboard.php');
}

$eventModel = new Event();
$category = new EventCategory();

$categories = $category->getAll();

$event_id = $_GET['id'] ?? null;
if (!$event_id) {
    $_SESSION['error'] = 'No event specified.';
    redirect('events.php');
}

try {
    $event = $eventModel->getById($event_id);
    if (!$event) {
        $_SESSION['error'] = 'Event not found.';
        redirect('events.php');
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}


function dtLocal($d) {
    if (empty($d)) return '';
    $ts = strtotime($d);
    if ($ts === false) return '';
    return date('Y-m-d\TH:i', $ts);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .main-content { padding: 2rem; }
        .form-container { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); padding: 2rem; }
        .btn-primary { background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%); border: none; }
        @media (max-width: 576px) {
            .preview-card { display: none !important; }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Event</h1>
                <a href="events.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST" action="event-handler.php">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="event_id" value="<?= htmlspecialchars($event['id']) ?>">

                        <div class="row">
                            <div class="col-md-8">
                                <h5>Basic Information</h5>
                                <div class="mb-3">
                                    <label class="form-label">Event Title *</label>
                                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($event['title'] ?? '') ?>">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category *</label>
                                        <select name="category_id" class="form-select" required>
                                            <option value="">Select Category</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat['id'] ?>" <?= ($event['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Event Type *</label>
                                        <select name="event_type" class="form-select" required>
                                            <option value="offline" <?= ($event['event_type']==='offline')? 'selected':'' ?>>Offline</option>
                                            <option value="online" <?= ($event['event_type']==='online')? 'selected':'' ?>>Online</option>
                                            <option value="hybrid" <?= ($event['event_type']==='hybrid')? 'selected':'' ?>>Hybrid</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description *</label>
                                    <textarea name="description" class="form-control" rows="6" required><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
                                </div>

                                <h5 class="mt-4">Location & Schedule</h5>

                                <div class="mb-3">
                                    <label class="form-label">Location *</label>
                                    <input type="text" name="location" class="form-control" required value="<?= htmlspecialchars($event['location'] ?? '') ?>">
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Start Date & Time *</label>
                                        <input type="datetime-local" name="start_date" class="form-control" required value="<?= dtLocal($event['start_date'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">End Date & Time *</label>
                                        <input type="datetime-local" name="end_date" class="form-control" required value="<?= dtLocal($event['end_date'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Registration Deadline</label>
                                        <input type="datetime-local" name="registration_deadline" class="form-control" value="<?= dtLocal($event['registration_deadline'] ?? '') ?>">
                                    </div>
                                </div>

                                <h5 class="mt-4">Additional Settings</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Max Participants</label>
                                        <input type="number" name="max_participants" class="form-control" min="1" value="<?= htmlspecialchars($event['max_participants'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status *</label>
                                        <select name="status" class="form-select" required>
                                            <option value="draft" <?= ($event['status']==='draft')? 'selected':'' ?>>Draft</option>
                                            <option value="published" <?= ($event['status']==='published')? 'selected':'' ?>>Published</option>
                                            <option value="ongoing" <?= ($event['status']==='ongoing')? 'selected':'' ?>>Ongoing</option>
                                            <option value="completed" <?= ($event['status']==='completed')? 'selected':'' ?>>Completed</option>
                                            <option value="cancelled" <?= ($event['status']==='cancelled')? 'selected':'' ?>>Cancelled</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Event Image URL</label>
                                    <input type="url" name="image" class="form-control" value="<?= htmlspecialchars($event['image'] ?? '') ?>">
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Event</button>
                                    <a href="events.php" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-info preview-card">
                                    <div class="card-header bg-info text-white">
                                        <i class="fas fa-info-circle me-2"></i>Event Preview
                                    </div>
                                    <div class="card-body">
                                        <h5><?= htmlspecialchars($event['title'] ?? '') ?></h5>
                                        <p class="small text-muted">Category: <?= htmlspecialchars($event['category_name'] ?? 'N/A') ?></p>
                                        <p class="small text-muted">Organizer: <?= htmlspecialchars($event['organizer_name'] ?? '') ?></p>
                                        <p class="small text-muted">Start: <?= htmlspecialchars($event['start_date'] ?? '') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
        </main>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
