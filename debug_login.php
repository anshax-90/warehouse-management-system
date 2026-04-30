<?php
session_start();
require 'config/db.php';

echo "<h1>Login Debug Tool</h1>";

// Test 1: Check if form was submitted
echo "<h2>1. Form Submission Check</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "Method: POST<br>";
    echo "Username: " . ($_POST['username'] ?? 'not set') . "<br>";
    echo "Password: " . (empty($_POST['password']) ? 'empty' : 'provided') . "<br>";
    echo "CSRF Token: " . (empty($_POST['_csrf']) ? 'missing' : 'present') . "<br>";
} else {
    echo "Method: GET (not submitted)<br>";
}

// Test 2: Check session
echo "<h2>2. Session Status</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Admin ID: " . ($_SESSION['admin_id'] ?? 'not set') . "<br>";
echo "Session Username: " . ($_SESSION['admin_username'] ?? 'not set') . "<br>";

// Test 3: Database connection and user verification
echo "<h2>3. Database & User Test</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'] ?? '';
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "User found: " . htmlspecialchars($user['username']) . "<br>";
            echo "Password verify: " . (password_verify($password, $user['password']) ? 'SUCCESS' : 'FAILED') . "<br>";
            
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_login_time'] = time();
                session_regenerate_id(true);
                
                echo "<span style='color:green'>Session set successfully!</span><br>";
                echo "New Session ID: " . session_id() . "<br>";
                
                // Test redirect
                echo "<br><strong>Testing redirect...</strong><br>";
                echo "<a href='dashboard.php'>Go to Dashboard</a> (manual)<br>";
                echo "<a href='index.php'>Back to Login</a><br>";
                
                // Auto redirect after 3 seconds
                echo "<script>setTimeout(() => window.location.href='dashboard.php', 3000);</script>";
            }
        } else {
            echo "<span style='color:red'>User not found!</span><br>";
        }
    } catch (Exception $e) {
        echo "Database error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "Please submit the form to test authentication.<br>";
}

// Test 4: Check dashboard accessibility
echo "<h2>4. Dashboard Test</h2>";
if (isset($_SESSION['admin_id'])) {
    echo "Session exists - dashboard should be accessible<br>";
    echo "<a href='dashboard.php' target='_blank'>Open Dashboard</a><br>";
} else {
    echo "No session - need to login first<br>";
}

echo "<hr>";
echo "<h3>Quick Test Form</h3>";
echo "<form method='post'>";
echo "Username: <input type='text' name='username' value='admin'><br>";
echo "Password: <input type='password' name='password' value='admin123'><br>";
echo "<input type='hidden' name='_csrf' value='" . (bin2hex(random_bytes(32))) . "'>";
echo "<button type='submit'>Test Login</button>";
echo "</form>";
?>
