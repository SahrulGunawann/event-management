<?php



$compact = $compact ?? false;
$show_actions = $show_actions ?? true;
$ev = $event ?? [];

if (!function_exists('esc')) {
    function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
}

?>
<div class="card event-card h-100">
    <div class="event-image position-relative">
        <div class="logo">
            <?php if (!empty($ev['image'])): ?>
                <img src="<?= esc('uploads/' . $ev['image']) ?>" alt="<?= esc($ev['title'] ?? 'Event') ?>">
            <?php else: ?>
                <i class="fas fa-calendar fa-2x"></i>
            <?php endif; ?>
        </div>
        <?php if (!empty($ev['category_color']) || !empty($ev['category_name'])): ?>
            <span class="category-badge" style="background-color: <?= esc($ev['category_color'] ?? '#007bff') ?>; color: white;">
                <?= esc($ev['category_name'] ?? 'Event') ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="card-body d-flex flex-column<?= $compact ? ' p-2' : '' ?>">
        <div>
            <h5 class="card-title mb-2"><?= esc($ev['title'] ?? 'Untitled Event') ?></h5>
            <p class="card-text text-muted small mb-2">
                <?php if (!empty($ev['start_date'])): ?>
                    <i class="fas fa-calendar me-1"></i><?= esc(date('d M Y', strtotime($ev['start_date']))) ?>
                <?php else: ?>
                    <i class="fas fa-calendar me-1"></i>TBD
                <?php endif; ?>
            </p>
            <?php if (!empty($ev['location'])): ?>
                <p class="card-text text-muted small mb-2">
                    <i class="fas fa-map-marker-alt me-1"></i><?= esc($ev['location']) ?>
                </p>
            <?php endif; ?>
            <p class="card-text small text-truncate-mobile"><?= esc(mb_substr(strip_tags($ev['description'] ?? ''), 0, 80)) ?><?= strlen(strip_tags($ev['description'] ?? '')) > 80 ? '...' : '' ?></p>
        </div>

        <div class="mt-auto">
            <?php
            $currentUserId = $_SESSION['user_id'] ?? null;
            $currentUserRole = $_SESSION['role'] ?? '';
            $canManage = $currentUserId && ($currentUserRole === 'admin' || (isset($ev['organizer_id']) && $currentUserId == $ev['organizer_id']));
            if ($currentUserId):
                if ($show_actions):
            ?>
                <div class="d-flex gap-2">
                    <a href="event-view.php?id=<?= urlencode($ev['id'] ?? '') ?>" class="btn btn-outline-primary btn-sm flex-grow-1">
                        <i class="fas fa-eye me-1"></i>Lihat
                    </a>
                    <?php if ($canManage): ?>
                        <a href="event-edit.php?id=<?= urlencode($ev['id'] ?? '') ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <form method="POST" action="event-handler.php" onsubmit="return confirm('Hapus event ini? Tindakan ini tidak dapat dibatalkan.');" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="event_id" value="<?= esc($ev['id'] ?? '') ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt me-1"></i>Hapus
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php
                else:
            ?>
                <a href="event-view.php?id=<?= urlencode($ev['id'] ?? '') ?>" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-eye me-1"></i>Lihat
                </a>
            <?php
                endif;
            else:
                $redirect = rawurlencode('event-view.php?id=' . ($ev['id'] ?? ''));
            ?>
                <a href="login.php?redirect=<?= $redirect ?>" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-sign-in-alt me-1"></i>Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<style>
    @media (max-width: 576px) {
        .text-truncate-mobile {
            display: -webkit-box;
            line-clamp: 1;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }
    }
</style>
