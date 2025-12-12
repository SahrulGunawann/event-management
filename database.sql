-- Database: event_management
CREATE DATABASE IF NOT EXISTS event_management;

USE event_management;
-- Tabel Users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    avatar VARCHAR(255) NULL,
    phone VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
);

-- Tabel Event Categories
CREATE TABLE event_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    color VARCHAR(7) DEFAULT '#007bff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Events
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category_id INT NOT NULL,
    organizer_id INT NOT NULL,
    location VARCHAR(255) NOT NULL,
    max_participants INT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    registration_deadline DATETIME NULL,
    image VARCHAR(255) NULL,
    status ENUM('draft', 'published', 'ongoing', 'completed', 'cancelled') DEFAULT 'draft',
    event_type ENUM('online', 'offline', 'hybrid') DEFAULT 'offline',
    meeting_link VARCHAR(255) NULL,
    google_calendar_id VARCHAR(255) NULL,
    eventbrite_id VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES event_categories(id),
    FOREIGN KEY (organizer_id) REFERENCES users(id),
    INDEX idx_start_date (start_date),
    INDEX idx_status (status),
    INDEX idx_organizer (organizer_id)
);

-- Tabel Event Participants
CREATE TABLE event_participants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('registered', 'confirmed', 'attended', 'cancelled') DEFAULT 'registered',
    notes TEXT NULL,
    UNIQUE KEY unique_participant (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_event (event_id),
    INDEX idx_user (user_id)
);

-- Tabel Notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('reminder', 'announcement', 'update', 'alert') DEFAULT 'reminder',
    related_event_id INT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    sent_via ENUM('push', 'email', 'both') DEFAULT 'push',
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (related_event_id) REFERENCES events(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_type (type)
);

-- Tabel API Cache
CREATE TABLE api_cache (
    id INT PRIMARY KEY AUTO_INCREMENT,
    api_name VARCHAR(50) NOT NULL,
    cache_key VARCHAR(255) NOT NULL,
    response_data LONGTEXT NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cache (api_name, cache_key),
    INDEX idx_expires (expires_at)
);

-- Tabel Analytics
CREATE TABLE analytics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    metric_name VARCHAR(100) NOT NULL,
    metric_value DECIMAL(10,2) NOT NULL,
    metric_type ENUM('count', 'percentage', 'average') DEFAULT 'count',
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    additional_data JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_metric (metric_name),
    INDEX idx_period (period_start, period_end)
);

-- Tabel Push Subscriptions
CREATE TABLE push_subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    endpoint VARCHAR(500) NOT NULL,
    p256dh_key VARCHAR(255) NOT NULL,
    auth_key VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_subscription (user_id, endpoint)
);

-- Insert Default Categories
INSERT INTO event_categories (name, description, color) VALUES
('Seminar', 'Academic seminars and workshops', '#007bff'),
('Workshop', 'Hands-on training sessions', '#28a745'),
('Competition', 'Various competitions and contests', '#dc3545'),
('Cultural', 'Cultural events and performances', '#ffc107'),
('Sports', 'Sports activities and tournaments', '#17a2b8'),
('Social', 'Social gatherings and networking', '#6f42c1'),
('Career', 'Career fairs and recruitment events', '#fd7e14'),
('Volunteer', 'Volunteer activities and community service', '#20c997');

-- Insert Default Admin User (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin');

-- Insert Sample Events
INSERT INTO events (title, description, category_id, organizer_id, location, max_participants, start_date, end_date, registration_deadline, status, event_type) VALUES
('Web Development Workshop', 'Learn modern web development with React and Node.js', 2, 1, 'Computer Lab A', 30, '2024-02-15 09:00:00', '2024-02-15 17:00:00', '2024-02-14 23:59:59', 'published', 'offline'),
('Annual Cultural Festival', 'Showcase of cultural performances and exhibitions', 4, 1, 'Main Auditorium', 500, '2024-03-01 18:00:00', '2024-03-03 22:00:00', '2024-02-28 23:59:59', 'published', 'offline'),
('Career Fair 2024', 'Connect with top companies and explore career opportunities', 7, 1, 'Convention Center', 1000, '2024-02-20 10:00:00', '2024-02-20 16:00:00', '2024-02-19 23:59:59', 'published', 'offline'),
('Photography Competition', 'Annual photography competition for amateur photographers', 3, 1, 'Campus Ground', 100, '2024-02-25 08:00:00', '2024-02-25 18:00:00', '2024-02-24 23:59:59', 'published', 'offline');

-- Insert Sample Participants
INSERT INTO event_participants (event_id, user_id, status) VALUES
(1, 1, 'attended'),
(2, 1, 'confirmed'),
(3, 1, 'registered'),
(4, 1, 'registered');