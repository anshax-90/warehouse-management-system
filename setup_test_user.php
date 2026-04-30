<?php
require_once 'config/db.php';

try {
    // Check if users exist
    $stmt = $pdo->query("SELECT username FROM admins LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Found users: " . implode(', ', $users) . "\n";
    
    if (empty($users)) {
        echo "No users found. Creating test user...\n";
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hash]);
        echo "Test user created: admin / admin123\n";
    } else {
        echo "Users already exist in database.\n";
    }
    
    // Test database connection
    echo "Database connection: OK\n";
    echo "Database name: sales_management\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
