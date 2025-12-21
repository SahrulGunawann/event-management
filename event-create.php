<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/models/Event.php';

requireLogin();

if ($_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = 'You do not have permission to create events. Only administrators can create events.';
    redirect('dashboard.php');
}

$event = new Event();
$category = new EventCategory();

$categories = $category->getAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($csrf)) {
        $error = 'Invalid CSRF token. Please reload the page and try again.';
    } else {
        try {
            error_log('=== Event creation started by user ' . $_SESSION['user_id']);
            $data = [
                'title' => sanitize($_POST['title']),
                'description' => $_POST['description'],
                'category_id' => $_POST['category_id'],
                'organizer_id' => $_SESSION['user_id'],
                'location' => sanitize($_POST['location']),
                'max_participants' => !empty($_POST['max_participants']) ? intval($_POST['max_participants']) : null,
                'start_date' => str_replace('T', ' ', $_POST['start_date']),
                'end_date' => str_replace('T', ' ', $_POST['end_date']),
                'registration_deadline' => str_replace('T', ' ', $_POST['registration_deadline']),
                'image' => sanitize($_POST['image'] ?? ''),
                'status' => $_POST['status'],
                'event_type' => $_POST['event_type'],
                'meeting_link' => sanitize($_POST['meeting_link'] ?? '')
            ];

            $event_id = $event->create($data);
            error_log('Event ' . $event_id . ' created. Scheduling background broadcast...');

            try {
                $bgScript = __DIR__ . '/scripts/broadcast_event.php';
                $cmd = 'php ' . escapeshellarg($bgScript) . ' ' . escapeshellarg($event_id);
                if (strtoupper(substr(PHP_OS,0,3)) === 'WIN') {
                    pclose(popen('start /B ' . $cmd, 'r'));
                } else {
                    exec($cmd . ' > /dev/null 2>&1 &');
                }
            } catch (Exception $e) {
                error_log('Failed to spawn broadcast job: ' . $e->getMessage());
            }

            $_SESSION['success'] = "Event created successfully!";
            redirect('event-view.php?id=' . $event_id);

        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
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
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .form-control:focus {
            border-color: #2b6cb0;
            box-shadow: 0 0 0 0.25rem rgba(43, 108, 176, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1e5a8e 0%, #3b82f6 100%);
        }
        @media (max-width: 767px) {
            .quick-tips-col {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Create New Event</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                            <a href="events.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Events
                            </a>
                        </div>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Event Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category_id" class="form-label">Category *</label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="event_type" class="form-label">Event Type *</label>
                                        <select class="form-select" id="event_type" name="event_type" required>
                                            <option value="offline">Offline</option>
                                            <option value="online">Online</option>
                                            <option value="hybrid">Hybrid</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                                </div>

                                <h5 class="mb-3 mt-4"><i class="fas fa-map-marked-alt me-2"></i>Location & Schedule</h5>
                                
                                <div class="mb-3">
                                    <label for="location" class="form-label">Location *</label>
                                    <input type="text" class="form-control" id="location" name="location" required>
                                </div>

                                <div class="mb-3" id="meeting_link_group" style="display: none;">
                                    <label for="meeting_link" class="form-label">Meeting Link</label>
                                    <input type="url" class="form-control" id="meeting_link" name="meeting_link" 
                                           placeholder="https://zoom.us/j/...">
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="start_date" class="form-label">Start Date & Time *</label>
                                        <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="end_date" class="form-label">End Date & Time *</label>
                                        <input type="datetime-local" class="form-control" id="end_date" name="end_date" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="registration_deadline" class="form-label">Registration Deadline</label>
                                        <input type="datetime-local" class="form-control" id="registration_deadline" name="registration_deadline">
                                    </div>
                                </div>

                                <h5 class="mb-3 mt-4"><i class="fas fa-cog me-2"></i>Additional Settings</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="max_participants" class="form-label">Max Participants</label>
                                        <input type="number" class="form-control" id="max_participants" name="max_participants" 
                                               min="1" placeholder="Leave empty for unlimited">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label">Status *</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="draft">Draft</option>
                                            <option value="published" selected>Published</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Event Image URL</label>
                                    <input type="url" class="form-control" id="image" name="image" 
                                           placeholder="https://example.com/image.jpg">
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Create Event
                                    </button>
                                    <a href="events.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-4 quick-tips-col">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <i class="fas fa-lightbulb me-2"></i>Quick Tips
                                    </div>
                                    <div class="card-body">
                                            <h6>Judul Acara</h6>
                                            <p class="small text-muted">Buat judul yang menarik dan deskriptif. Sertakan informasi penting tentang apa yang dapat peserta harapkan.</p>

                                            <h6>Deskripsi</h6>
                                            <p class="small text-muted">Berikan informasi rinci tentang acara, agenda, pembicara, dan apa yang akan dipelajari peserta.</p>

                                            <h6>Lokasi</h6>
                                            <p class="small text-muted">Tuliskan alamat lengkap. Untuk acara online, sertakan platform dan tautan pertemuan.</p>

                                            <h6>Waktu</h6>
                                            <p class="small text-muted">Pilih tanggal dan waktu yang sesuai untuk audiens target Anda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('event_type').addEventListener('change', function() {
            const meetingLinkGroup = document.getElementById('meeting_link_group');
            const location = document.getElementById('location');
            
            if (this.value === 'online' || this.value === 'hybrid') {
                meetingLinkGroup.style.display = 'block';
                if (this.value === 'online') {
                    location.placeholder = 'Online Event';
                    location.required = false;
                } else {
                    location.placeholder = 'Physical location for hybrid event';
                    location.required = true;
                }
            } else {
                meetingLinkGroup.style.display = 'none';
                location.placeholder = 'Event location';
                location.required = true;
            }
        });

        const today = new Date().toISOString().slice(0, 16);
        document.getElementById('start_date').min = today;
        document.getElementById('end_date').min = today;
        document.getElementById('registration_deadline').min = today;

        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });
    </script>
    
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>