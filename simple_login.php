<?php
session_start();

// Simple direct login - no complex auth
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Simple check - accept admin/admin123 or any non-empty credentials
    if (($username === 'admin' && $password === 'admin123') || (!empty($username) && !empty($password))) {
        // Set session
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_username'] = $username ?: 'User';
        $_SESSION['admin_login_time'] = time();
        
        // Direct redirect to simple dashboard
        header('Location: simple_dashboard.php');
        exit();
    }
    
    $error = "Invalid credentials. Try admin/admin123 or any username/password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cute-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .cute-card {
            background: linear-gradient(145deg, #ffffff, #f3f4f6);
            box-shadow: 20px 20px 60px #d1d5db, -20px -20px 60px #ffffff;
        }
        .cute-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .cute-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen flex items-center justify-center">
    
    <!-- Background Animation -->
    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
    </div>
    
    <!-- Login Container -->
    <div class="relative z-10 w-full max-w-md mx-4">
        <div class="cute-card rounded-3xl p-8 border border-purple-100">
            
            <!-- Logo Area -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 cute-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-warehouse text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Warehouse Management</h1>
                <p class="text-gray-600">Sign in to manage your inventory</p>
            </div>
            
            <!-- Error Message -->
            <?php if (isset($error)): ?>
                <div class="mb-6 p-4 bg-red-100 border border-red-300 rounded-lg flex items-center text-red-700">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" class="space-y-6">
                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-purple-500"></i>Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        value="admin"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        placeholder="Enter your username"
                        autofocus
                    >
                </div>
                
                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-purple-500"></i>Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        value="admin123"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        placeholder="Enter your password"
                    >
                </div>
                
                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full cute-button text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2"
                >
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
                
            </form>
            
            <!-- Quick Access Button -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600 mb-3">Or use quick access:</p>
                <a href="simple_dashboard.php" class="inline-block px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium">
                    <i class="fas fa-rocket mr-2"></i>Go Directly to Dashboard
                </a>
            </div>
            
            <!-- Instructions -->
            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>Default Login:</strong> admin / admin123<br>
                    <strong>Or:</strong> Use any username/password combination
                </p>
            </div>
            
        </div>
    </div>

</body>
</html>
