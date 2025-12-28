<?php
require_once __DIR__ . '/../config/config.php';

try {
    $db = getDBConnection();
    $stmt = $db->prepare('DELETE FROM api_cache WHERE expires_at <= NOW()');
    $stmt->execute();
    $count = $stmt->rowCount();
    echo "Deleted $count expired cache rows.\n";
    exit(0);
} catch (Exception $e) {
    echo "Error cleaning cache: " . $e->getMessage() . "\n";
    exit(1);
}
