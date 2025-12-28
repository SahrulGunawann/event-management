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

$categoryModel = new EventCategory();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $csrf = $_POST['csrf_token'] ?? '';
    $id = $_POST['category_id'] ?? null;
    
    if (!verifyCSRFToken($csrf)) {
        $_SESSION['error'] = 'Invalid CSRF token.';
        redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
    }
    
        if ($id) {
        try {
            $categoryModel->delete($id);
            $_SESSION['success'] = 'Kategori berhasil dihapus.';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Gagal menghapus kategori: ' . $e->getMessage();
        }
        redirect((defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'categories/index.php');
    }
}


try {
    $categories = $categoryModel->getAll();
} catch (Exception $e) {
    $categories = [];
    $error = 'Gagal memuat kategori: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/app.css') ?>" rel="stylesheet">
    <link rel="icon" href="<?= asset_url('assets/images/logo.png') ?>" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .main-content {
            padding: 2rem;
        }
        @media (max-width: 767px) {
            .main-content {
                padding: 1rem;
            }
        }
        .category-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
            background: #fff;
        }
        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .category-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .category-body {
            padding: 1.25rem;
        }
        .category-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .category-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            flex: 1;
            margin-left: 1rem;
        }
        .stats-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .no-categories {
            text-align: center;
            padding: 4rem 2rem;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .no-categories i {
            color: #6c757d;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Event Categories</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="<?= APP_BASE_URL ?>categories/create.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Category
                    </a>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <?php if (empty($categories)): ?>
                    <div class="col-12">
                        <div class="no-categories">
                            <i class="fas fa-folder-open fa-4x mb-3"></i>
                            <h5>No categories found</h5>
                            <p>Create your first category to organize events better!</p>
                            <a href="<?= APP_BASE_URL ?>categories/create.php" class="btn btn-primary mt-3">
                                <i class="fas fa-plus me-2"></i>Create First Category
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($categories as $category): ?>
                        <?php
                            
                            $eventModel = new Event();
                            try {
                                $eventCount = $eventModel->getCount($category['id'], null, null);
                            } catch (Exception $e) {
                                $eventCount = 0;
                            }
                        ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="category-card">
                                <div class="category-header">
                                    <div class="category-icon">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                    <h5 class="category-name"><?= htmlspecialchars($category['name']) ?></h5>
                                    <span class="stats-badge">
                                        <?= $eventCount ?> <?= $eventCount === 1 ? 'event' : 'events' ?>
                                    </span>
                                </div>
                                <div class="category-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            Created: <?= date('d M Y', strtotime($category['created_at'] ?? 'now')) ?>
                                        </small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= APP_BASE_URL ?>events/index.php?category=<?= $category['id'] ?>" class="btn btn-sm btn-outline-primary flex-fill">
                                            <i class="fas fa-eye me-1"></i>View Events
                                        </a>
                                                    <a href="<?= APP_BASE_URL ?>categories/edit.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </a>
                                        <?php if ($eventCount === 0): ?>
                                        <form method="POST" action="" style="display: inline; margin: 0;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete category with events">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php include __DIR__ . '/../../partials/footer.php'; ?>
</body>
</html>
