<?php
require_once 'config.php';

class NotificationService {
    private $db;
    private $emailConfig;
    
    public function __construct() {
        $this->db = getDBConnection();
        $this->emailConfig = Config::get('email');
    }
    
    public function createNotification($userId, $title, $message, $type = 'reminder', $eventId = null, $sendVia = 'both') {
        try {
            // Insert notification into database
            $sql = "INSERT INTO notifications (user_id, title, message, type, related_event_id, sent_via, status) 
                    VALUES (?, ?, ?, ?, ?, ?, 'pending')";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $title, $message, $type, $eventId, $sendVia]);
            
            $notificationId = $this->db->lastInsertId();
            
            // Send notification based on preferred method
            $this->sendNotification($notificationId, $userId, $title, $message, $sendVia);
            
            return $notificationId;
            
        } catch (Exception $e) {
            throw new Exception("Error creating notification: " . $e->getMessage());
        }
    }
    
    public function sendEventReminder($eventId, $hoursBefore = 24) {
        try {
            // Get event details
            $stmt = $this->db->prepare("
                SELECT e.*, ec.name as category_name, u.email, u.full_name, u.username
                FROM events e
                LEFT JOIN event_categories ec ON e.category_id = ec.id
                LEFT JOIN event_participants ep ON e.id = ep.event_id
                LEFT JOIN users u ON ep.user_id = u.id
                WHERE e.id = ? AND e.status = 'published' AND ep.status = 'registered'
            ");
            $stmt->execute([$eventId]);
            $participants = $stmt->fetchAll();
            
            if (empty($participants)) {
                return 0; // No participants to notify
            }
            
            $event = $participants[0];
            $sentCount = 0;
            
            foreach ($participants as $participant) {
                $title = "Event Reminder: {$event['title']}";
                $message = "Hi {$participant['full_name']},\n\n" .
                          "This is a reminder that you are registered for the following event:\n\n" .
                          "Event: {$event['title']}\n" .
                          "Date: " . formatDate($event['start_date']) . "\n" .
                          "Location: {$event['location']}\n\n" .
                          "We look forward to seeing you there!\n\n" .
                          "Best regards,\nEvent Management Team";
                
                try {
                    $this->createNotification(
                        $participant['id'],
                        $title,
                        $message,
                        'reminder',
                        $eventId,
                        'both'
                    );
                    $sentCount++;
                } catch (Exception $e) {
                    error_log("Failed to send reminder to user {$participant['id']}: " . $e->getMessage());
                }
            }
            
            return $sentCount;
            
        } catch (Exception $e) {
            throw new Exception("Error sending event reminder: " . $e->getMessage());
        }
    }
    
    public function sendEventUpdate($eventId, $updateMessage) {
        try {
            // Get event details and participants
            $stmt = $this->db->prepare("
                SELECT e.*, ec.name as category_name, u.email, u.full_name, u.username
                FROM events e
                LEFT JOIN event_categories ec ON e.category_id = ec.id
                LEFT JOIN event_participants ep ON e.id = ep.event_id
                LEFT JOIN users u ON ep.user_id = u.id
                WHERE e.id = ? AND ep.status != 'cancelled'
            ");
            $stmt->execute([$eventId]);
            $participants = $stmt->fetchAll();
            
            if (empty($participants)) {
                return 0;
            }
            
            $event = $participants[0];
            $sentCount = 0;
            
            foreach ($participants as $participant) {
                $title = "Event Update: {$event['title']}";
                $message = "Hi {$participant['full_name']},\n\n" .
                          "There is an update for the event you're registered for:\n\n" .
                          "Event: {$event['title']}\n" .
                          "Update: $updateMessage\n\n" .
                          "If you have any questions, please contact us.\n\n" .
                          "Best regards,\nEvent Management Team";
                
                try {
                    $this->createNotification(
                        $participant['id'],
                        $title,
                        $message,
                        'update',
                        $eventId,
                        'both'
                    );
                    $sentCount++;
                } catch (Exception $e) {
                    error_log("Failed to send update to user {$participant['id']}: " . $e->getMessage());
                }
            }
            
            return $sentCount;
            
        } catch (Exception $e) {
            throw new Exception("Error sending event update: " . $e->getMessage());
        }
    }
    
    private function sendNotification($notificationId, $userId, $title, $message, $sendVia) {
        try {
            $sentPush = false;
            $sentEmail = false;
            
            if ($sendVia === 'push' || $sendVia === 'both') {
                $sentPush = $this->sendPushNotification($userId, $title, $message);
            }
            
            if ($sendVia === 'email' || $sendVia === 'both') {
                $sentEmail = $this->sendEmailNotification($userId, $title, $message);
            }
            
            // Update notification status
            $status = ($sentPush || $sentEmail) ? 'sent' : 'failed';
            $sentAt = ($sentPush || $sentEmail) ? date('Y-m-d H:i:s') : null;
            
            $stmt = $this->db->prepare("UPDATE notifications SET status = ?, sent_at = ? WHERE id = ?");
            $stmt->execute([$status, $sentAt, $notificationId]);
            
        } catch (Exception $e) {
            // Update status to failed
            $stmt = $this->db->prepare("UPDATE notifications SET status = 'failed' WHERE id = ?");
            $stmt->execute([$notificationId]);
            
            throw $e;
        }
    }
    
    private function sendPushNotification($userId, $title, $message) {
        try {
            // Get user's push subscriptions
            $stmt = $this->db->prepare("SELECT * FROM push_subscriptions WHERE user_id = ?");
            $stmt->execute([$userId]);
            $subscriptions = $stmt->fetchAll();
            
            if (empty($subscriptions)) {
                return false; // No push subscriptions for this user
            }
            
            $payload = json_encode([
                'title' => $title,
                'body' => $message,
                'icon' => '/icon-192x192.png',
                'badge' => '/badge-72x72.png',
                'tag' => 'event-notification',
                'requireInteraction' => true,
                'actions' => [
                    [
                        'action' => 'view',
                        'title' => 'View Details'
                    ]
                ]
            ]);
            
            $vapidKeys = Config::get('notification');
            
            foreach ($subscriptions as $subscription) {
                $this->sendWebPush($subscription, $payload, $vapidKeys);
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Push notification failed: " . $e->getMessage());
            return false;
        }
    }
    
    private function sendWebPush($subscription, $payload, $vapidKeys) {
        // This is a simplified version - in production, you'd use a proper Web Push library
        $endpoint = $subscription['endpoint'];
        $keys = [
            'p256dh' => $subscription['p256dh_key'],
            'auth' => $subscription['auth_key']
        ];
        
        // For now, we'll just log the push notification
        error_log("Push notification sent to: $endpoint");
        
        // In a real implementation, you would use a library like minishlink/web-push
        // This requires additional dependencies and setup
        return true;
    }
    
    private function sendEmailNotification($userId, $title, $message) {
        try {
            // Get user email
            $stmt = $this->db->prepare("SELECT email, full_name FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return false;
            }
            
            // Use PHPMailer to send email
            return $this->sendEmail($user['email'], $title, $message, $user['full_name']);
            
        } catch (Exception $e) {
            error_log("Email notification failed: " . $e->getMessage());
            return false;
        }
    }
    
    private function sendEmail($to, $subject, $message, $recipientName = '') {
        try {
            // Import PHPMailer
            require_once 'vendor/autoload.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = $this->emailConfig['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->emailConfig['smtp_username'];
            $mail->Password = $this->emailConfig['smtp_password'];
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->emailConfig['smtp_port'];
            
            // Recipients
            $mail->setFrom($this->emailConfig['from_email'], $this->emailConfig['from_name']);
            $mail->addAddress($to, $recipientName);
            
            // Content
            $mail->isHTML(false);
            $mail->Subject = $subject;
            $mail->Body = $message;
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function getUserNotifications($userId, $limit = 20, $unreadOnly = false) {
        try {
            $sql = "SELECT n.*, e.title as event_title 
                    FROM notifications n 
                    LEFT JOIN events e ON n.related_event_id = e.id 
                    WHERE n.user_id = ?";
            
            $params = [$userId];
            
            if ($unreadOnly) {
                $sql .= " AND n.is_read = FALSE";
            }
            
            $sql .= " ORDER BY n.created_at DESC LIMIT ?";
            $params[] = $limit;
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            throw new Exception("Error fetching notifications: " . $e->getMessage());
        }
    }
    
    public function markAsRead($notificationId, $userId) {
        try {
            $stmt = $this->db->prepare("UPDATE notifications SET is_read = TRUE WHERE id = ? AND user_id = ?");
            return $stmt->execute([$notificationId, $userId]);
            
        } catch (Exception $e) {
            throw new Exception("Error marking notification as read: " . $e->getMessage());
        }
    }
    
    public function markAllAsRead($userId) {
        try {
            $stmt = $this->db->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = ?");
            return $stmt->execute([$userId]);
            
        } catch (Exception $e) {
            throw new Exception("Error marking all notifications as read: " . $e->getMessage());
        }
    }
    
    public function getUnreadCount($userId) {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = FALSE");
            $stmt->execute([$userId]);
            $result = $stmt->fetch();
            
            return $result['count'];
            
        } catch (Exception $e) {
            throw new Exception("Error getting unread count: " . $e->getMessage());
        }
    }
    
    public function deleteNotification($notificationId, $userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
            return $stmt->execute([$notificationId, $userId]);
            
        } catch (Exception $e) {
            throw new Exception("Error deleting notification: " . $e->getMessage());
        }
    }
}
?>