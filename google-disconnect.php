<?php
require_once __DIR__ . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) @session_start();
requireLogin();

try {
    $db = getDBConnection();
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        redirect('login.php');
    }

    $stmt = $db->prepare('DELETE FROM google_tokens WHERE user_id = ?');
    $stmt->execute([$userId]);

    // Optionally revoke via Google API if tokens present (best-effort)
    // Redirect back to profile with a simple message via session
    $_SESSION['google_disconnect_msg'] = 'Disconnected from Google Calendar.';
    redirect('profile.php');
} catch (Exception $e) {
    $_SESSION['google_disconnect_msg'] = 'Error disconnecting: ' . $e->getMessage();
    redirect('profile.php');
}
