<?php
require_once 'config.php';

class Event {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function create($data) {
        try {
            $sql = "INSERT INTO events (title, description, category_id, organizer_id, location, max_participants, 
                    start_date, end_date, registration_deadline, image, status, event_type, meeting_link) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['title'],
                $data['description'],
                $data['category_id'],
                $data['organizer_id'],
                $data['location'],
                $data['max_participants'],
                $data['start_date'],
                $data['end_date'],
                $data['registration_deadline'],
                $data['image'],
                $data['status'],
                $data['event_type'],
                $data['meeting_link']
            ]);
            
            return $this->db->lastInsertId();
            
        } catch (PDOException $e) {
            throw new Exception("Error creating event: " . $e->getMessage());
        }
    }
    
    public function getAll($limit = null, $offset = 0, $category_id = null, $status = 'published') {
        try {
            $sql = "SELECT e.*, ec.name as category_name, ec.color as category_color, 
                    u.full_name as organizer_name, u.username as organizer_username,
                    (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count
                    FROM events e 
                    LEFT JOIN event_categories ec ON e.category_id = ec.id 
                    LEFT JOIN users u ON e.organizer_id = u.id 
                    WHERE e.status = ?";
            
            $params = [$status];
            
            if ($category_id) {
                $sql .= " AND e.category_id = ?";
                $params[] = $category_id;
            }
            
            $sql .= " ORDER BY e.start_date ASC";
            
            if ($limit) {
                $sql .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching events: " . $e->getMessage());
        }
    }
    
    public function getById($id) {
        try {
            $sql = "SELECT e.*, ec.name as category_name, ec.color as category_color, 
                    u.full_name as organizer_name, u.username as organizer_username,
                    (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count
                    FROM events e 
                    LEFT JOIN event_categories ec ON e.category_id = ec.id 
                    LEFT JOIN users u ON e.organizer_id = u.id 
                    WHERE e.id = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching event: " . $e->getMessage());
        }
    }
    
    public function update($id, $data) {
        try {
            $sql = "UPDATE events SET title = ?, description = ?, category_id = ?, location = ?, 
                    max_participants = ?, start_date = ?, end_date = ?, registration_deadline = ?, 
                    image = ?, status = ?, event_type = ?, meeting_link = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['title'],
                $data['description'],
                $data['category_id'],
                $data['location'],
                $data['max_participants'],
                $data['start_date'],
                $data['end_date'],
                $data['registration_deadline'],
                $data['image'],
                $data['status'],
                $data['event_type'],
                $data['meeting_link'],
                $id
            ]);
            
        } catch (PDOException $e) {
            throw new Exception("Error updating event: " . $e->getMessage());
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
            return $stmt->execute([$id]);
            
        } catch (PDOException $e) {
            throw new Exception("Error deleting event: " . $e->getMessage());
        }
    }
    
    public function getUpcomingEvents($limit = 5) {
        try {
            $sql = "SELECT e.*, ec.name as category_name, ec.color as category_color,
                    (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count
                    FROM events e 
                    LEFT JOIN event_categories ec ON e.category_id = ec.id 
                    WHERE e.status = 'published' AND e.start_date > NOW() 
                    ORDER BY e.start_date ASC 
                    LIMIT ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$limit]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching upcoming events: " . $e->getMessage());
        }
    }
    
    public function search($keyword, $category_id = null) {
        try {
            $sql = "SELECT e.*, ec.name as category_name, ec.color as category_color,
                    (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count
                    FROM events e 
                    LEFT JOIN event_categories ec ON e.category_id = ec.id 
                    WHERE e.status = 'published' AND (e.title LIKE ? OR e.description LIKE ?)";
            
            $params = ["%$keyword%", "%$keyword%"];
            
            if ($category_id) {
                $sql .= " AND e.category_id = ?";
                $params[] = $category_id;
            }
            
            $sql .= " ORDER BY e.start_date ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new Exception("Error searching events: " . $e->getMessage());
        }
    }
}

class EventParticipant {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function register($event_id, $user_id, $notes = null) {
        try {
            // Check if user is already registered
            $stmt = $this->db->prepare("SELECT id FROM event_participants WHERE event_id = ? AND user_id = ?");
            $stmt->execute([$event_id, $user_id]);
            
            if ($stmt->fetch()) {
                throw new Exception("You are already registered for this event");
            }
            
            // Check if event has max participants limit
            $event_stmt = $this->db->prepare("SELECT max_participants FROM events WHERE id = ?");
            $event_stmt->execute([$event_id]);
            $event = $event_stmt->fetch();
            
            if ($event && $event['max_participants']) {
                $count_stmt = $this->db->prepare("SELECT COUNT(*) as count FROM event_participants WHERE event_id = ? AND status != 'cancelled'");
                $count_stmt->execute([$event_id]);
                $count = $count_stmt->fetch()['count'];
                
                if ($count >= $event['max_participants']) {
                    throw new Exception("This event is already full");
                }
            }
            
            $sql = "INSERT INTO event_participants (event_id, user_id, notes) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$event_id, $user_id, $notes]);
            
        } catch (PDOException $e) {
            throw new Exception("Error registering for event: " . $e->getMessage());
        }
    }
    
    public function unregister($event_id, $user_id) {
        try {
            $sql = "UPDATE event_participants SET status = 'cancelled' WHERE event_id = ? AND user_id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$event_id, $user_id]);
            
        } catch (PDOException $e) {
            throw new Exception("Error unregistering from event: " . $e->getMessage());
        }
    }
    
    public function getParticipants($event_id) {
        try {
            $sql = "SELECT ep.*, u.username, u.full_name, u.email, u.phone
                    FROM event_participants ep 
                    LEFT JOIN users u ON ep.user_id = u.id 
                    WHERE ep.event_id = ? AND ep.status != 'cancelled'
                    ORDER BY ep.registration_date ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$event_id]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching participants: " . $e->getMessage());
        }
    }
    
    public function getUserEvents($user_id, $status = null) {
        try {
            $sql = "SELECT ep.*, e.title, e.start_date, e.end_date, e.location, e.status as event_status,
                    ec.name as category_name, ec.color as category_color
                    FROM event_participants ep 
                    LEFT JOIN events e ON ep.event_id = e.id 
                    LEFT JOIN event_categories ec ON e.category_id = ec.id 
                    WHERE ep.user_id = ?";
            
            $params = [$user_id];
            
            if ($status) {
                $sql .= " AND ep.status = ?";
                $params[] = $status;
            }
            
            $sql .= " ORDER BY e.start_date DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching user events: " . $e->getMessage());
        }
    }
    
    public function updateStatus($event_id, $user_id, $status) {
        try {
            $sql = "UPDATE event_participants SET status = ? WHERE event_id = ? AND user_id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$status, $event_id, $user_id]);
            
        } catch (PDOException $e) {
            throw new Exception("Error updating participant status: " . $e->getMessage());
        }
    }
    
    public function isRegistered($event_id, $user_id) {
        try {
            $sql = "SELECT id FROM event_participants WHERE event_id = ? AND user_id = ? AND status != 'cancelled'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$event_id, $user_id]);
            
            return $stmt->fetch() !== false;
            
        } catch (PDOException $e) {
            throw new Exception("Error checking registration: " . $e->getMessage());
        }
    }
}

class EventCategory {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function getAll() {
        try {
            $sql = "SELECT ec.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = ec.id AND e.status = 'published') as event_count
                    FROM event_categories ec 
                    ORDER BY ec.name ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching categories: " . $e->getMessage());
        }
    }
    
    public function getById($id) {
        try {
            $sql = "SELECT * FROM event_categories WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching category: " . $e->getMessage());
        }
    }
}
?>