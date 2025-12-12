# Buat file test.php
<?php
require_once 'config.php';
try {
    $db = getDBConnection();
    echo "Database connection: SUCCESS\n";
    
    // Test query
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "Users in database: " . $result['count'] . "\n";
} catch (Exception $e) {
    echo "Database connection: FAILED - " . $e->getMessage() . "\n";
}
?>