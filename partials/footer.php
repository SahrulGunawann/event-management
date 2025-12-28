<footer class="footer mt-auto bg-dark text-white">
    <div class="container">
        <div class="row g-2 g-md-3">
            <div class="col-md-4 col-12">
                <h5 class="mb-2 fs-6">Sistem Manajemen Event</h5>
                <p class="text-white-50 small">Platform manajemen event kampus yang memudahkan mahasiswa untuk mengikuti dan mengelola berbagai acara.</p>
            </div>
            <div class="col-md-4 col-12 d-none d-md-block">
                <h5 class="mb-2 fs-6">Menu Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= APP_BASE_URL ?>dashboard.php" class="text-white-50 text-decoration-none hover-link small"><i class="fas fa-home me-2"></i>Beranda</a></li>
                    <li class="mb-2">
                        <?php $allEventsRedirect = rawurlencode(rtrim(APP_BASE_URL, '/') . '/events/index.php'); ?>
                        <?php if (!empty($_SESSION['user_id'])): ?>
                            <a href="<?= APP_BASE_URL ?>events/index.php" class="text-white-50 text-decoration-none hover-link small"><i class="fas fa-calendar me-2"></i>Semua Event</a>
                        <?php else: ?>
                            <a href="<?= APP_BASE_URL ?>login.php?redirect=<?= $allEventsRedirect ?>" class="text-white-50 text-decoration-none hover-link small"><i class="fas fa-calendar me-2"></i>Semua Event</a>
                        <?php endif; ?>
                    </li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="mb-2"><a href="<?= APP_BASE_URL ?>categories/index.php" class="text-white-50 text-decoration-none hover-link small"><i class="fas fa-tags me-2"></i>Kategori</a></li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="mb-2"><a href="<?= APP_BASE_URL ?>my-events.php" class="text-white-50 text-decoration-none hover-link small"><i class="fas fa-user me-2"></i>Event Saya</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4 col-12">
                <h5 class="mb-2 fs-6">Hubungi Kami</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i>ubp.event.management@gmail.com</li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Karawang, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr class="my-2 my-md-4 bg-secondary">
        <div class="row">
            <div class="col-md-6 col-12 text-center text-md-start">
                <p class="mb-0 text-white-50 small">&copy; <?= date('Y') ?> Sistem Manajemen Event Mahasiswa. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<style>
.footer {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%) !important;
    margin-top: auto;
    padding: 2rem 0 !important;
}

.footer h5 {
    font-size: 1rem;
    font-weight: 600;
}

.footer .hover-link:hover {
    color: #60a5fa !important;
    transition: color 0.3s ease;
}

.footer a i {
    transition: transform 0.3s ease;
}

.footer a:hover i {
    transform: scale(1.2);
}

.footer p {
    line-height: 1.5;
}

.footer .small {
    font-size: 0.85rem;
}

@media (min-width: 768px) and (max-width: 991px) {
    .footer {
        padding: 1.75rem 0 !important;
    }
    
    .footer h5 {
        font-size: 0.95rem;
    }
    
    .footer .small {
        font-size: 0.8rem;
    }
}

@media (max-width: 767px) {
    .footer {
        padding: 0.75rem 0 !important;
        margin-top: 1rem;
    }
    
    .footer .container {
        padding: 0 0.75rem !important;
    }
    
    .footer h5 {
        font-size: 0.8rem;
        margin-bottom: 0.4rem;
        font-weight: 600;
        line-height: 1.2;
    }
    
    .footer p {
        font-size: 0.7rem;
        line-height: 1.3;
        margin-bottom: 0.3rem !important;
    }
    
    .footer a,
    .footer li {
        font-size: 0.7rem;
        line-height: 1.3;
    }
    
    .footer .row {
        gap: 0.25rem;
    }
    
    .footer .col-12 {
        margin-bottom: 0.4rem;
    }
    
    .footer hr {
        margin: 0.5rem 0 !important;
    }
    
    .footer ul {
        padding-left: 0;
    }
    
    .footer ul li {
        margin-bottom: 0.25rem !important;
    }
    
    .footer a i {
        margin-right: 0.3rem;
    }
    
    .footer .small {
        font-size: 0.65rem !important;
    }
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.container-fluid,
main.main-content {
    flex: 1;
}
</style>