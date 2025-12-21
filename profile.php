<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/models/Event.php';

requireLogin();


$db = getDBConnection();


$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    redirect('login.php');
}


$error = '';
$success = '';

$stmt = $db->prepare("SELECT id, username, full_name, email, phone, role, avatar FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Check whether this user has a google_tokens row (connected)
try {
    $tokStmt = $db->prepare("SELECT COUNT(*) AS cnt FROM google_tokens WHERE user_id = ?");
    $tokStmt->execute([$user_id]);
    $tokRow = $tokStmt->fetch();
    $google_connected = intval($tokRow['cnt'] ?? 0) > 0;
} catch (Exception $e) {
    $google_connected = false;
}


if (!empty($user['avatar'])) {
    $avatarFs = __DIR__ . '/' . $user['avatar'];
    if (!file_exists($avatarFs)) {
        $clearStmt = $db->prepare("UPDATE users SET avatar = NULL WHERE id = ?");
        $clearStmt->execute([$user_id]);
        $user['avatar'] = null;
        unset($_SESSION['avatar']);
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!empty($_POST['delete_avatar'])) {
        try {
            $currentAvatar = $user['avatar'] ?? null;
            if ($currentAvatar) {
                $fs = __DIR__ . '/' . $currentAvatar;
                if (file_exists($fs)) @unlink($fs);
            }

            $delStmt = $db->prepare("UPDATE users SET avatar = NULL WHERE id = ?");
            $delStmt->execute([$user_id]);
            $user['avatar'] = null;
            unset($_SESSION['avatar']);
            $success = 'Avatar deleted.';
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
    try {
        
        $full_name = sanitize($_POST['full_name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');

        
        if (empty($full_name) || empty($email)) {
            throw new Exception('Full name and email are required.');
        }

        
        $avatar_db_path = $user['avatar'] ?? null;
        if (!empty($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['avatar'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Error uploading file.');
            }

            if ($file['size'] > 2 * 1024 * 1024) { 
                throw new Exception('Avatar file is too large (max 2MB).');
            }

            
            $finfoObj = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfoObj->file($file['tmp_name']);

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed[$mime])) {
                throw new Exception('Unsupported avatar file type. Use JPG, PNG or WEBP.');
            }

            $ext = $allowed[$mime];
            $dstDir = __DIR__ . '/uploads/avatars';
            if (!is_dir($dstDir)) mkdir($dstDir, 0755, true);

            $filename = $user_id . '_' . time() . '.' . $ext;
            $destPath = $dstDir . '/' . $filename;

            if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                throw new Exception('Failed to save uploaded avatar.');
            }

            
            $avatar_db_path = 'uploads/avatars/' . $filename;
        }

        
        $stmt = $db->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, avatar = ? WHERE id = ?");
        $stmt->execute([$full_name, $email, $phone, $avatar_db_path, $user_id]);

        
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        if ($avatar_db_path) $_SESSION['avatar'] = $avatar_db_path;

        $success = 'Profile updated successfully.';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$stmt = $db->prepare("SELECT id, username, full_name, email, phone, role, avatar FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        /* Sidebar styles moved to shared stylesheet */
        .main-content { padding: 2rem; }
        .avatar { width:96px; height:96px; border-radius:50%; object-fit:cover; transform: rotate(-8deg); box-shadow: 0 6px 18px rgba(2,6,23,0.08); transition: box-shadow 220ms ease; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                <h1 class="h2">Profile</h1>
                <a href="dashboard.php" class="btn btn-outline-secondary">Back</a>
            </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-body d-flex align-items-center gap-3">
                            <?php
                                
                                $avatar_src = 'assets/images/default-avatar.png';
                                $defaultPngFs = __DIR__ . '/assets/images/default-avatar.png';
                                $defaultSvgFs = __DIR__ . '/assets/images/default-avatar.svg';

                                if (!empty($user['avatar'])) {
                                    
                                    $stored = str_replace('\\', '/', $user['avatar']);
                                    $storedFs = __DIR__ . '/' . ltrim($stored, '/');
                                    if (file_exists($storedFs)) {
                                        
                                        $avatar_src = htmlspecialchars($stored);
                                    } else {
                                        
                                        $clearStmt = $db->prepare("UPDATE users SET avatar = NULL WHERE id = ?");
                                        $clearStmt->execute([$user_id]);
                                        $user['avatar'] = null;
                                        unset($_SESSION['avatar']);
                                    }
                                }

                                if ($avatar_src === 'assets/images/default-avatar.png' && file_exists($defaultPngFs)) {
                                    
                                } elseif ($avatar_src === 'assets/images/default-avatar.png' && file_exists($defaultSvgFs)) {
                                    $avatar_src = 'assets/images/default-avatar.svg';
                                }
                            ?>
                            <img src="<?= $avatar_src ?>" alt="avatar" class="avatar">
                        <div>
                            <h5 class="mb-0"><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></h5>
                            <small class="text-muted"><?= htmlspecialchars($user['role']) ?></small>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="profile.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Avatar (JPG / PNG / WEBP, max 2MB)</label>
                                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control">
                                <div class="form-text">Leave empty to keep current avatar.</div>
                            </div>

                            <?php
                                
                                $hasCustomAvatar = !empty($user['avatar']) && file_exists(__DIR__ . '/' . $user['avatar']);
                            ?>
                            <?php if ($hasCustomAvatar): ?>
                            <div class="mb-3">
                                <button type="submit" name="delete_avatar" value="1" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete avatar? This cannot be undone.');">Delete Avatar</button>
                            </div>
                            <?php endif; ?>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                        <hr>
                        <div class="mt-3">
                            <h6>Google Calendar</h6>
                            <?php if ($google_connected): ?>
                                <p class="small text-success">Connected to Google Calendar.</p>
                                <form method="POST" action="google-disconnect.php" onsubmit="return confirm('Disconnect Google Calendar?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Disconnect Google Calendar</button>
                                </form>
                            <?php else: ?>
                                <p class="small text-muted">Not connected.</p>
                                <a class="btn btn-sm btn-primary" href="google-auth.php">Connect Google Calendar</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

        </main>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>