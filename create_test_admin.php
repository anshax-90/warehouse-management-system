<?php
// Temporary script to create test admin user
require 'config/db.php';

$username = 'admin';
$password = 'admin123'; // Change this in production

try {
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo "Admin user '$username' already exists.\n";
    } else {
        // Create new admin
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        echo "Admin user created successfully!\n";
        echo "Username: $username\n";
        echo "Password: $password\n";
    }
    
    // Verify the user was created
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "\nVerification:\n";
        echo "User ID: " . $user['id'] . "\n";
        echo "Username: " . $user['username'] . "\n";
        echo "Password Hash: " . substr($user['password'], 0, 20) . "...\n";
        
        // Test password verification
        if (password_verify($password, $user['password'])) {
            echo "Password verification: SUCCESS\n";
        } else {
            echo "Password verification: FAILED\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
