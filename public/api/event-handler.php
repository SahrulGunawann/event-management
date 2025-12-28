<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../models/Event.php';
require_once __DIR__ . '/../../services/GoogleService.php';

requireLogin();


function normalize_redirect_target($target, $default = 'events/index.php')
{
    $target = trim((string)$target);
    if ($target === '') return $default;

    $base = Config::get('app')['base_url'] ?? '';

    
    if (preg_match('#^https?://#i', $target)) {
        if ($base) {
            $baseParts = parse_url($base);
            $tParts = parse_url($target);
            if (($baseParts['host'] ?? '') === ($tParts['host'] ?? '')) {
                $path = $tParts['path'] ?? '/';
                $query = isset($tParts['query']) ? '?' . $tParts['query'] : '';
                return ltrim($path, '/') . $query;
            }
        }
        
        return $default;
    }

    
    return ltrim($target, '/');
}

$event = new Event();
$category = new EventCategory();
$participant = new EventParticipant();

$categories = $category->getAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $csrf = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($csrf)) {
        $_SESSION['error'] = 'Invalid CSRF token. Please try again.';
        
        $back = $_SERVER['HTTP_REFERER'] ?? '';
        $back = normalize_redirect_target($back, 'events/index.php');
        $target = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . ltrim($back, '/');
        redirect($target);
    }

    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'create':
                    $data = [
                        'title' => sanitize($_POST['title']),
                        'description' => $_POST['description'],
                        'category_id' => $_POST['category_id'],
                        'organizer_id' => $_SESSION['user_id'],
                        'location' => sanitize($_POST['location']),
                        'max_participants' => !empty($_POST['max_participants']) ? $_POST['max_participants'] : null,
                        'start_date' => $_POST['start_date'],
                        'end_date' => $_POST['end_date'],
                        'registration_deadline' => $_POST['registration_deadline'],
                        'image' => sanitize($_POST['image'] ?? ''),
                        'status' => 'published',
                        'event_type' => $_POST['event_type'],
                        'meeting_link' => sanitize($_POST['meeting_link'] ?? '')
                    ];
                    
                    $event_id = $event->create($data);

                    
                    try {
                        $bgScript = __DIR__ . '/../../scripts/broadcast_event.php';
                        $cmd = 'php ' . escapeshellarg($bgScript) . ' ' . escapeshellarg($event_id);
                        if (strtoupper(substr(PHP_OS,0,3)) === 'WIN') {
                            pclose(popen('start /B ' . $cmd, 'r'));
                        } else {
                            exec($cmd . ' > /dev/null 2>&1 &');
                        }
                    } catch (Exception $e) {
                        error_log('Failed to spawn broadcast job: ' . $e->getMessage());
                    }

                    $_SESSION['success'] = "Event berhasil dibuat!";
                    redirect('../events/view.php?id=' . urlencode($event_id));
                    break;
                    
                case 'update':
                    $event_id = $_POST['event_id'];
                    $data = [
                        'title' => sanitize($_POST['title']),
                        'description' => $_POST['description'],
                        'category_id' => $_POST['category_id'],
                        'location' => sanitize($_POST['location']),
                        'max_participants' => !empty($_POST['max_participants']) ? $_POST['max_participants'] : null,
                        'start_date' => $_POST['start_date'],
                        'end_date' => $_POST['end_date'],
                        'registration_deadline' => $_POST['registration_deadline'],
                        'image' => sanitize($_POST['image'] ?? ''),
                        'status' => $_POST['status'],
                        'event_type' => $_POST['event_type'],
                        'meeting_link' => sanitize($_POST['meeting_link'] ?? '')
                    ];
                    
                    $event->update($event_id, $data);
                    $_SESSION['success'] = "Event berhasil diperbarui!";
                    redirect('../events/view.php?id=' . urlencode($event_id));
                    break;
                    
                case 'delete':
                    $event_id = $_POST['event_id'];
                    $event->delete($event_id);
                    $_SESSION['success'] = "Event berhasil dihapus!";
                    $target = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'events/index.php';
                    redirect($target);
                    break;
                    
                case 'register':
                    $event_id = $_POST['event_id'];
                    
                    
                    $event_data = $event->getById($event_id);
                    if (!$event_data) {
                        throw new Exception('Event not found');
                    }
                    
                    
                    $isCompleted = !empty($event_data['is_completed']);
                    $isOngoing = !empty($event_data['is_ongoing']);
                    
                    if ($isOngoing) {
                        throw new Exception('Registration is closed because this event is currently happening!');
                    }
                    if ($isCompleted) {
                        throw new Exception('Registration is closed because this event has already ended!');
                    }
                    
                    $participant->register($event_id, $_SESSION['user_id'], $_POST['notes'] ?? null);
                    $_SESSION['success'] = "Berhasil mendaftar ke event!";

                    
                    try {
                        $db = getDBConnection();
                        $gs = new GoogleService($db);
                        $tokenRow = $gs->getTokenRowForUser($_SESSION['user_id']);
                        if ($tokenRow) {
                            $payload = [
                                'title' => $event_data['title'] ?? 'Event',
                                'summary' => $event_data['title'] ?? 'Event',
                                'description' => strip_tags($event_data['description'] ?? ''),
                                'start' => $event_data['start_date'] ? substr($event_data['start_date'],0,19) : null,
                                'end' => $event_data['end_date'] ? substr($event_data['end_date'],0,19) : null,
                                'location' => $event_data['location'] ?? null,
                                'timezone' => 'Asia/Jakarta'
                            ];
                            $res = $gs->createEventForUser(intval($_SESSION['user_id']), $payload);
                            if ($res) {
                                
                                error_log('Google event created for user=' . $_SESSION['user_id'] . ' event=' . ($res['id'] ?? '')); 
                            } else {
                                error_log('Failed to create Google event for user=' . $_SESSION['user_id'] . ' event_id=' . $event_id);
                            }
                        }
                    } catch (Exception $e) {
                        error_log('Error pushing event to Google for user=' . ($_SESSION['user_id'] ?? 'unknown') . ': ' . $e->getMessage());
                    }

                    redirect('../events/view.php?id=' . urlencode($event_id));
                    break;
                    
                case 'unregister':
                    $event_id = $_POST['event_id'] ?? null;
                    if (empty($event_id)) {
                        throw new Exception('Invalid event');
                    }

                    $affected = $participant->unregister($event_id, $_SESSION['user_id']);
                        if ($affected > 0) {
                            $_SESSION['success'] = "Berhasil membatalkan pendaftaran event!";
                    } else {
                        
                        $_SESSION['error'] = "Tidak dapat membatalkan pendaftaran: Anda mungkin belum terdaftar atau sudah membatalkan pendaftaran.";

                        
                        try {
                            
                            $row = $participant->getParticipant($event_id, $_SESSION['user_id']);
                            error_log("[Unregister Debug] event_id={$event_id} user_id={$_SESSION['user_id']} affected={$affected} row=" . json_encode($row));
                        } catch (Exception $e) {
                            error_log("[Unregister Debug] failed to query participant row: " . $e->getMessage());
                        }
                    }

                    
                    $target = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'my-events.php';
                    redirect($target);
                    break;

                
                case 'create_category':
                    if ($_SESSION['role'] !== 'admin') throw new Exception('Unauthorized');
                    $name = trim($_POST['name'] ?? '');
                    if ($name === '') throw new Exception('Category name cannot be empty');
                    $category->create($name);
                    $_SESSION['success'] = 'Category created.';
                    redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
                    break;

                case 'update_category':
                    if ($_SESSION['role'] !== 'admin') throw new Exception('Unauthorized');
                    $cid = $_POST['category_id'] ?? null;
                    $name = trim($_POST['name'] ?? '');
                    if (!$cid || $name === '') throw new Exception('Invalid input');
                    $category->update($cid, $name);
                    $_SESSION['success'] = 'Category updated.';
                    redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
                    break;

                case 'delete_category':
                    if ($_SESSION['role'] !== 'admin') throw new Exception('Unauthorized');
                    $cid = $_POST['category_id'] ?? null;
                    if (!$cid) throw new Exception('Invalid category');
                    $category->delete($cid);
                    $_SESSION['success'] = 'Category deleted.';
                    redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
                    break;
            }
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'delete') {
        $event_id = $_GET['id'];
        try {
            $event->delete($event_id);
            $_SESSION['success'] = "Event deleted successfully!";
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        $target = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'events.php';
        redirect($target);
    }
}
?>