<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    try {
        $db = getDBConnection();
        
        
        $stmt = $db->prepare("SELECT id, username, email, password_hash, full_name, role FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            
            session_regenerate_id(true);
            
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            if (!empty($_POST['remember'])) {
                $cookieVal = $user['username'] ?? $username;
                setcookie('remember_username', $cookieVal, time() + (30*24*60*60), '/');
            } else {
                
                if (isset($_COOKIE['remember_username'])) {
                    setcookie('remember_username', '', time() - 3600, '/');
                    unset($_COOKIE['remember_username']);
                }
            }

            $redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? '';
            if (!empty($redirect)) {
                $redirect = rawurldecode($redirect);
                if (preg_match('#^https?://#i', $redirect)) {
                    $hostOk = (parse_url($redirect, PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ?? ''));
                    if ($hostOk) {
                        header('Location: ' . $redirect);
                        exit();
                    }
                } else {
                    $base = defined('APP_BASE_URL') ? APP_BASE_URL : '/';
                    if (strpos($redirect, $base) !== 0) {
                        $r = ltrim($redirect, '/');
                        $redirect = rtrim($base, '/') . '/' . $r;
                    }
                    header('Location: ' . $redirect);
                    exit();
                }
            }
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
        
    } catch (PDOException $e) {
        $error = "Login failed: " . $e->getMessage();
    }
}


if ((isset($_GET['logout']) && $_GET['logout'] == '1') || 
    (isset($_POST['action']) && $_POST['action'] == 'logout')) {
    
    $userIdForCleanup = $_SESSION['user_id'] ?? null;

    
    session_unset();
    session_destroy();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    header("Location: index.php?logout=success");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/app.css') ?>" rel="stylesheet">
    <link rel="icon" href="<?= asset_url('assets/images/logo.png') ?>" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-body {
            padding: 2rem;
        }
        .form-control:focus {
            border-color: #2b6cb0;
            box-shadow: 0 0 0 0.2rem rgba(43, 108, 176, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1e5a8e 0%, #3b82f6 100%);
        }
        .alert {
            border-radius: 10px;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border: 1px solid #c3e6cb;
        }
        /* Mobile responsive */
        @media (max-width: 576px) {
            body {
                padding: 1rem;
            }
            .login-container {
                margin: 0 0.5rem;
            }
            .login-header {
                padding: 1.5rem 1rem;
            }
            .login-header h3 {
                font-size: 1.25rem;
            }
            .login-header p {
                font-size: 0.9rem;
            }
            .login-header i {
                font-size: 2rem !important;
            }
            .login-body {
                padding: 1.25rem;
            }
            .form-label {
                font-size: 0.9rem;
            }
            .input-group-text {
                padding: 0.5rem 0.75rem;
            }
            .btn-login {
                padding: 10px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-calendar-alt fa-3x mb-3"></i>
            <h3>Sistem Manajemen Event</h3>
            <p class="mb-0">Portal Mahasiswa</p>
        </div>
        <div class="login-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle me-2"></i>You have been logged out successfully. Please login again.
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <?php $redirVal = $_GET['redirect'] ?? '' ; ?>
            <form method="POST" action="">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirVal, ENT_QUOTES, 'UTF-8') ?>">
                <div class="mb-3">
                    <label for="username" class="form-label">Username atau Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" required
                               value="<?= htmlspecialchars(
                                   $_COOKIE['remember_username'] ?? ''
                               , ENT_QUOTES) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1"
                        <?= !empty($_COOKIE['remember_username']) ? 'checked' : '' ?> >
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary btn-login w-100">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="mb-2">Belum punya akun?</p>
                <a href="<?= APP_BASE_URL ?>register.php" class="btn btn-outline-primary">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>