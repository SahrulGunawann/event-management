<?php
session_start();
require_once 'config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function register($username, $email, $password, $full_name, $phone = null) {
        try {
            // Check if user already exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Username or email already exists'];
            }
            
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $stmt = $this->db->prepare("INSERT INTO users (username, email, password_hash, full_name, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$username, $email, $password_hash, $full_name, $phone]);
            
            $user_id = $this->db->lastInsertId();
            
            // Log in the user
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['role'] = 'user';
            
            return ['success' => true, 'message' => 'Registration successful'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    public function login($username, $password) {
        try {
            $stmt = $this->db->prepare("SELECT id, username, email, password_hash, full_name, role FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                
                return ['success' => true, 'message' => 'Login successful', 'user' => $user];
            } else {
                return ['success' => false, 'message' => 'Invalid username or password'];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email'],
                'full_name' => $_SESSION['full_name'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            redirect('login.php');
        }
    }
    
    public function requireAdmin() {
        if (!$this->isLoggedIn() || $_SESSION['role'] !== 'admin') {
            redirect('login.php');
        }
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth();
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'register':
                $username = sanitize($_POST['username']);
                $email = sanitize($_POST['email']);
                $password = $_POST['password'];
                $full_name = sanitize($_POST['full_name']);
                $phone = sanitize($_POST['phone'] ?? '');
                
                $result = $auth->register($username, $email, $password, $full_name, $phone);
                
                if ($result['success']) {
                    $_SESSION['success'] = $result['message'];
                    redirect('dashboard.php');
                } else {
                    $_SESSION['error'] = $result['message'];
                    redirect('register.php');
                }
                break;
                
            case 'login':
                $username = sanitize($_POST['username']);
                $password = $_POST['password'];
                
                $result = $auth->login($username, $password);
                
                if ($result['success']) {
                    $_SESSION['success'] = $result['message'];
                    redirect('dashboard.php');
                } else {
                    $_SESSION['error'] = $result['message'];
                    redirect('login.php');
                }
                break;
                
            case 'logout':
                $auth->logout();
                redirect('login.php?logout=success');
                break;
        }
    }
}

// Handle logout GET request
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth = new Auth();
    $auth->logout();
    redirect('login.php?logout=success');
}
?>