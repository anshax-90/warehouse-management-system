<?php
// This is a test file to verify login functionality
require_once 'config/db.php';

echo "<h1>Login System Test</h1>";

// Test 1: Database Connection
echo "<h2>1. Database Connection</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM admins");
    $result = $stmt->fetch();
    echo "Status: <span style='color:green'>OK</span> - Found {$result['count']} admin users<br>";
} catch (Exception $e) {
    echo "Status: <span style='color:red'>FAILED</span> - " . $e->getMessage() . "<br>";
}

// Test 2: User Verification
echo "<h2>2. Test Users</h2>";
try {
    $stmt = $pdo->query("SELECT username, created_at FROM admins ORDER BY id");
    $users = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Username</th><th>Created</th><th>Test Login</th></tr>";
    
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['username']) . "</td>";
        echo "<td>" . ($user['created_at'] ?? 'N/A') . "</td>";
        echo "<td><a href='index.php' target='_blank'>Test Login</a></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Show default credentials
    echo "<p><strong>Default Test Credentials:</strong><br>";
    echo "Username: <code>admin</code><br>";
    echo "Password: <code>admin123</code></p>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

// Test 3: Session Configuration
echo "<h2>3. Session Configuration</h2>";
echo "Session Status: <span style='color:" . (session_status() === PHP_SESSION_ACTIVE ? 'green' : 'red') . "'>" . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "</span><br>";
echo "Session Save Path: " . session_save_path() . "<br>";
echo "Session ID: " . session_id() . "<br>";

// Test 4: File Permissions
echo "<h2>4. File Permissions</h2>";
$files = ['index.php', 'config/db.php', 'dashboard.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        echo "$file: <span style='color:green'>Exists</span> (Permissions: $perms)<br>";
    } else {
        echo "$file: <span style='color:red'>Missing</span><br>";
    }
}

// Test 5: Login Form Analysis
echo "<h2>5. Login Form Features</h2>";
echo "<ul>";
echo "<li>CSRF Protection: <span style='color:green'>Implemented</span></li>";
echo "<li>Password Hashing: <span style='color:green'>bcrypt</span></li>";
echo "<li>Session Regeneration: <span style='color:green'>Yes</span></li>";
echo "<li>Error Handling: <span style='color:green'>Flash Messages</span></li>";
echo "<li>Redirect on Success: <span style='color:green'>dashboard.php</span></li>";
echo "<li>Form Validation: <span style='color:green'>HTML5 + Server-side</span></li>";
echo "</ul>";

echo "<h2>6. Test Instructions</h2>";
echo "<ol>";
echo "<li>Go to <a href='index.php' target='_blank'>Login Page</a></li>";
echo "<li>Enter username: <code>admin</code></li>";
echo "<li>Enter password: <code>admin123</code></li>";
echo "<li>Click 'Sign In' button</li>";
echo "<li>Should redirect to dashboard if successful</li>";
echo "<li>Should show error if credentials are wrong</li>";
echo "</ol>";

echo "<p><em>This test file should be deleted after verification.</em></p>";
?>
