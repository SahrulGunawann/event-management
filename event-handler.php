<?php
session_start();
require_once 'config.php';
require_once 'models/Event.php';

requireLogin();

$event = new Event();
$category = new EventCategory();
$participant = new EventParticipant();

$categories = $category->getAll();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                    $_SESSION['success'] = "Event created successfully!";
                    redirect("event-view.php?id=$event_id");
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
                    $_SESSION['success'] = "Event updated successfully!";
                    redirect("event-view.php?id=$event_id");
                    break;
                    
                case 'delete':
                    $event_id = $_POST['event_id'];
                    $event->delete($event_id);
                    $_SESSION['success'] = "Event deleted successfully!";
                    redirect('events.php');
                    break;
                    
                case 'register':
                    $event_id = $_POST['event_id'];
                    $participant->register($event_id, $_SESSION['user_id'], $_POST['notes'] ?? null);
                    $_SESSION['success'] = "Successfully registered for event!";
                    redirect("event-view.php?id=$event_id");
                    break;
                    
                case 'unregister':
                    $event_id = $_POST['event_id'];
                    $participant->unregister($event_id, $_SESSION['user_id']);
                    $_SESSION['success'] = "Successfully unregistered from event!";
                    redirect("event-view.php?id=$event_id");
                    break;
            }
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'delete') {
        $event_id = $_GET['id'];
        try {
            $event->delete($event_id);
            $_SESSION['success'] = "Event deleted successfully!";
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        redirect('events.php');
    }
}
?>