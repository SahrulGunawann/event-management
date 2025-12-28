<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../models/Event.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = 'Access denied.';
    redirect('dashboard.php');
}

$id = $_GET['id'] ?? null;
if (!$id) {
  $_SESSION['error'] = 'Kategori tidak ditentukan.';
  redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
}

$cat = new EventCategory();
$category = $cat->getById($id);
if (!$category) {
  $_SESSION['error'] = 'Kategori tidak ditemukan.';
  redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $csrf = $_POST['csrf_token'] ?? '';
    if (!verifyCSRFToken($csrf)) {
      $_SESSION['error'] = 'Invalid CSRF token.';
      redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
    }
    if ($name === '') {
        $error = 'Nama kategori tidak boleh kosong.';
    } else {
        try {
            $cat->update($id, $name);
            $_SESSION['success'] = 'Kategori diperbarui.';
            redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Category - Sistem Manajemen Event Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="<?= asset_url('assets/css/app.css') ?>" rel="stylesheet">
  <link rel="icon" href="<?= asset_url('assets/images/logo.png') ?>" type="image/png">
  <style>
    body { background: #f8f9fa; }
    .form-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      padding: 2rem;
      max-width: 600px;
      margin: 2rem auto;
    }
    @media (max-width: 767px) {
      .form-card { padding: 1.5rem; margin: 1rem; }
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../../partials/navbar.php'; ?>
<div class="container">
  <div class="form-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3><i class="fas fa-edit me-2"></i>Edit Category</h3>
      <a href="<?= APP_BASE_URL ?>categories/index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back
      </a>
    </div>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
    </div>
    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-primary">
        <i class="fas fa-save me-1"></i>Save Changes
      </button>
      <a href="<?= APP_BASE_URL ?>categories/index.php" class="btn btn-outline-secondary">
        <i class="fas fa-times me-1"></i>Cancel
      </a>
    </div>
  </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../../partials/footer.php'; ?>
</body>
</html>
