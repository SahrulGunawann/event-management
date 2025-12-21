<?php
require_once __DIR__ . '/../config/config.php';

class Event {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function create($data) {
        try {
            
            $startDate = empty($data['start_date']) ? null : $data['start_date'];
            $endDate = empty($data['end_date']) ? null : $data['end_date'];
            $registrationDeadline = empty($data['registration_deadline']) ? null : $data['registration_deadline'];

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
                $startDate,
                $endDate,
                $registrationDeadline,
                $data['image'],
                $data['status'],
                $data['event_type'],
                $data['meeting_link']
            ]);

            
            try {
                $eventId = $this->db->lastInsertId();
                $slugStmt = $this->db->prepare("UPDATE events SET slug = COALESCE(slug, CONCAT('event-', id)) WHERE id = ? AND (slug IS NULL OR slug = '')");
                $slugStmt->execute([$eventId]);
            } catch (Exception $e) {
                // ignore slug errors
            }

            $lastId = $this->db->lastInsertId();

            // Best-effort: sync new event to organizer's Google Calendar
            try {
                require_once __DIR__ . '/../services/GoogleService.php';
                $gs = new GoogleService($this->db);
                $createdEvent = $this->getById($lastId);
                if ($createdEvent && !empty($createdEvent['organizer_id'])) {
                    $payload = [
                        'title' => $createdEvent['title'] ?? 'Event',
                        'summary' => $createdEvent['title'] ?? 'Event',
                        'description' => strip_tags($createdEvent['description'] ?? ''),
                        'start' => $createdEvent['start_date'] ? substr($createdEvent['start_date'],0,19) : null,
                        'end' => $createdEvent['end_date'] ? substr($createdEvent['end_date'],0,19) : null,
                        'location' => $createdEvent['location'] ?? null,
                        'timezone' => 'Asia/Jakarta'
                    ];
                    $gs->createEventForUser(intval($createdEvent['organizer_id']), $payload);
                }
            } catch (Throwable $t) {
                @file_put_contents(__DIR__ . '/../logs/google_sync.log', date('c') . ' Event create sync failed: ' . $t->getMessage() . PHP_EOL, FILE_APPEND | LOCK_EX);
            }

            return $lastId;
            
        } catch (PDOException $e) {
            throw new Exception("Error creating event: " . $e->getMessage());
        }
    }
    
    public function getCount($category_id = null, $search = null, $status = null) {
        try {
            $sql = "SELECT COUNT(*) as total FROM events e WHERE 1=1";
            $params = [];

            if ($status !== null && $status !== '') {
                $sql .= " AND e.status = ?";
                $params[] = $status;
            }

            if ($category_id) {
                $sql .= " AND e.category_id = ?";
                $params[] = $category_id;
            }

            if ($search) {
                $sql .= " AND (e.title LIKE ? OR e.description LIKE ? OR e.location LIKE ?)";
                $searchTerm = '%' . $search . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch();
            
            return $result['total'] ?? 0;
            
        } catch (PDOException $e) {
            throw new Exception("Error counting events: " . $e->getMessage());
        }
    }
    
    public function getAll($limit = null, $offset = 0, $category_id = null, $search = null, $sort = 'date_asc', $status = null) {
        try {
                $sql = "SELECT e.*, ec.name as category_name, ec.color as category_color, 
                    u.full_name as organizer_name, u.username as organizer_username,
                    (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count,
                    CASE WHEN e.end_date IS NOT NULL AND e.end_date < NOW() THEN 1 ELSE 0 END AS is_completed,
                    CASE WHEN e.start_date IS NOT NULL AND e.start_date <= NOW() AND (e.end_date IS NULL OR e.end_date >= NOW()) THEN 1 ELSE 0 END AS is_ongoing,
                    CASE 
                    WHEN e.end_date IS NOT NULL AND e.end_date < NOW() THEN 'completed'
                    WHEN e.start_date IS NOT NULL AND e.start_date <= NOW() AND (e.end_date IS NULL OR e.end_date >= NOW()) THEN 'ongoing'
                    ELSE e.status
                    END AS computed_status
                    FROM events e 
                    LEFT JOIN event_categories ec ON e.category_id = ec.id 
                    LEFT JOIN users u ON e.organizer_id = u.id 
                    WHERE 1=1";

            $params = [];

            if ($status !== null && $status !== '') {
                $sql .= " AND e.status = ?";
                $params[] = $status;
            }

            if ($category_id) {
                $sql .= " AND e.category_id = ?";
                $params[] = $category_id;
            }

            if ($search) {
                $sql .= " AND (e.title LIKE ? OR e.description LIKE ? OR e.location LIKE ?)";
                $searchTerm = '%' . $search . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            
            switch ($sort) {
                case 'date_desc':
                    $order = 'e.start_date DESC';
                    break;
                case 'title_asc':
                    $order = 'e.title ASC';
                    break;
                case 'title_desc':
                    $order = 'e.title DESC';
                    break;
                case 'date_asc':
                default:
                    $order = 'e.start_date ASC';
            }

            $sql .= " ORDER BY " . $order;
            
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
                    (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count,
                    CASE WHEN e.end_date IS NOT NULL AND e.end_date < NOW() THEN 1 ELSE 0 END AS is_completed,
                    CASE WHEN e.start_date IS NOT NULL AND e.start_date <= NOW() AND (e.end_date IS NULL OR e.end_date >= NOW()) THEN 1 ELSE 0 END AS is_ongoing,
                    CASE 
                        WHEN e.end_date IS NOT NULL AND e.end_date < NOW() THEN 'completed'
                        WHEN e.start_date IS NOT NULL AND e.start_date <= NOW() AND (e.end_date IS NULL OR e.end_date >= NOW()) THEN 'ongoing'
                        ELSE e.status
                    END AS computed_status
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
            $ok = $stmt->execute([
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
            if ($ok) {
                try {
                    require_once __DIR__ . '/../services/GoogleService.php';
                    $gs = new GoogleService($this->db);
                    $updatedEvent = $this->getById($id);
                    if ($updatedEvent && !empty($updatedEvent['organizer_id'])) {
                        $payload = [
                            'title' => $updatedEvent['title'] ?? 'Event',
                            'summary' => $updatedEvent['title'] ?? 'Event',
                            'description' => strip_tags($updatedEvent['description'] ?? ''),
                            'start' => $updatedEvent['start_date'] ? substr($updatedEvent['start_date'],0,19) : null,
                            'end' => $updatedEvent['end_date'] ? substr($updatedEvent['end_date'],0,19) : null,
                            'location' => $updatedEvent['location'] ?? null,
                            'timezone' => 'Asia/Jakarta'
                        ];
                        $gs->createEventForUser(intval($updatedEvent['organizer_id']), $payload);
                    }
                } catch (Throwable $t) {
                    @file_put_contents(__DIR__ . '/../logs/google_sync.log', date('c') . ' Event update sync failed: ' . $t->getMessage() . PHP_EOL, FILE_APPEND | LOCK_EX);
                }
            }

            return $ok;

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
                u.full_name as organizer_name, u.username as organizer_username,
                (SELECT COUNT(*) FROM event_participants ep WHERE ep.event_id = e.id AND ep.status != 'cancelled') as participant_count
                FROM events e 
                LEFT JOIN event_categories ec ON e.category_id = ec.id 
                LEFT JOIN users u ON e.organizer_id = u.id 
                WHERE e.status = 'published' AND e.start_date > NOW() 
                ORDER BY e.start_date ASC";

            
            if ($limit !== null) {
            $sql .= " LIMIT " . intval($limit);
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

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
                    WHERE (e.title LIKE ? OR e.description LIKE ?)";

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
            
            $stmt = $this->db->prepare("SELECT id, status FROM event_participants WHERE event_id = ? AND user_id = ? LIMIT 1");
            $stmt->execute([$event_id, $user_id]);
            $existing = $stmt->fetch();

            if ($existing) {
                
                if ($existing['status'] !== 'cancelled') {
                    throw new Exception("You are already registered for this event");
                }

                
                $update = $this->db->prepare("UPDATE event_participants SET status = 'registered', notes = ?, registration_date = CURRENT_TIMESTAMP WHERE id = ?");
                $update->execute([$notes, $existing['id']]);
                return $update->rowCount();
            }
            
            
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
            $stmt->execute([$event_id, $user_id, $notes]);
            return $this->db->lastInsertId();
            
        } catch (PDOException $e) {
            throw new Exception("Error registering for event: " . $e->getMessage());
        }
    }
    
    public function unregister($event_id, $user_id) {
        try {
            $sql = "UPDATE event_participants SET status = 'cancelled' WHERE event_id = ? AND user_id = ? AND status != 'cancelled'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$event_id, $user_id]);

            
            return $stmt->rowCount();
            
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
            
            $sql .= " ORDER BY e.start_date DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            $rows = $stmt->fetchAll();

            
            
            $out = [];
            $now = time();
            foreach ($rows as $r) {
                $computed = $r['status'] ?? null;

                if (($r['status'] ?? '') === 'registered') {
                    if (!empty($r['end_date']) && strtotime($r['end_date']) < $now) {
                        $computed = 'attended';
                    } elseif (!empty($r['start_date']) && strtotime($r['start_date']) <= $now && (empty($r['end_date']) || strtotime($r['end_date']) >= $now)) {
                        $computed = 'ongoing';
                    }
                }

                
                $r['computed_status'] = $computed;
                $r['status'] = $computed;

                if ($status) {
                    if ($computed === $status) {
                        $out[] = $r;
                    }
                } else {
                    $out[] = $r;
                }
            }

            return $out;
            
        } catch (PDOException $e) {
            throw new Exception("Error fetching user events: " . $e->getMessage());
        }
    }

    
    public function getParticipant($event_id, $user_id) {
        try {
            $sql = "SELECT ep.*, u.username, u.full_name, u.email, u.phone
                    FROM event_participants ep
                    LEFT JOIN users u ON ep.user_id = u.id
                    WHERE ep.event_id = ? AND ep.user_id = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$event_id, $user_id]);
            $row = $stmt->fetch();
            return $row ?: null;
        } catch (PDOException $e) {
            throw new Exception("Error fetching participant: " . $e->getMessage());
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

    public function create($name)
    {
        try {
            $sql = "INSERT INTO event_categories (name, slug) VALUES (?, ?)";
            $slug = slugify($name);
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$name, $slug]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Error creating category: " . $e->getMessage());
        }
    }

    public function update($id, $name)
    {
        try {
            $slug = slugify($name);
            $sql = "UPDATE event_categories SET name = ?, slug = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$name, $slug, $id]);
        } catch (PDOException $e) {
            throw new Exception("Error updating category: " . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            
            $sql = "SELECT COUNT(*) as cnt FROM events WHERE category_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row && intval($row['cnt']) > 0) {
                throw new Exception("Cannot delete category with existing events.");
            }

            $sql = "DELETE FROM event_categories WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            throw new Exception("Error deleting category: " . $e->getMessage());
        }
    }
}
?>