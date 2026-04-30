<?php
session_start();
require 'config/db.php';

/* ========= CSRF ========= */
function csrf_token() {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_check($token) {
    return isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
}

/* ========= FLASH ========= */
function flash_set($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}

function flash_get($key) {
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

/* ========= ESCAPE ========= */
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/* ========= ALREADY LOGGED IN ========= */
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

/* ========= LOGIN PROCESS ========= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!csrf_check($_POST['_csrf'] ?? '')) {
        flash_set('error', 'Invalid session. Please try again.');
        header('Location: index_splash.php');
        exit();
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find user
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Success: Set session and redirect
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_login_time'] = time();
        
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        header('Location: dashboard.php');
        exit();
    }

    // Failed: Show error
    flash_set('error', 'Invalid username or password.');
    header("Location: index_splash.php");
    exit();
}

$flash = flash_get('error');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        
        @keyframes countdown {
            from { stroke-dashoffset: 0; }
            to { stroke-dashoffset: 283; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 1s ease-out;
        }
        
        .pulse {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .countdown-circle {
            stroke-dasharray: 283;
            stroke-dashoffset: 0;
            animation: countdown 5s linear forwards;
        }
        
        .slide-up {
            animation: slideUp 0.5s ease-out;
        }
        
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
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
        
        .hidden {
            display: none;
        }
        
        .visible {
            display: block;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen flex items-center justify-center overflow-hidden">
    
    <!-- Background Animation -->
    <div class="absolute inset-0">
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-72 h-72 bg-pink-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 4s;"></div>
    </div>
    
    <!-- Splash Screen -->
    <div id="splashScreen" class="relative z-10 text-center fade-in">
        
        <!-- Logo -->
        <div class="mb-8">
            <div class="w-24 h-24 bg-gradient rounded-full flex items-center justify-center mx-auto pulse shadow-2xl">
                <i class="fas fa-warehouse text-white text-4xl"></i>
            </div>
        </div>
        
        <!-- Title -->
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Warehouse Management</h1>
        <p class="text-xl text-gray-600 mb-12">Streamline your inventory operations</p>
        
        <!-- Countdown Timer -->
        <div class="mb-8">
            <div class="relative inline-block">
                <svg class="w-20 h-20 transform -rotate-90">
                    <circle cx="40" cy="40" r="45" stroke="#e5e7eb" stroke-width="6" fill="none"></circle>
                    <circle cx="40" cy="40" r="45" stroke="#667eea" stroke-width="6" fill="none" class="countdown-circle"></circle>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span id="countdown" class="text-3xl font-bold text-purple-600">5</span>
                </div>
            </div>
        </div>
        
        <!-- Status Message -->
        <div class="mb-8">
            <p id="status" class="text-lg text-gray-700 font-medium">Initializing system...</p>
            <p class="text-sm text-gray-500 mt-2">Preparing login form</p>
        </div>
        
        <!-- Skip Button -->
        <div>
            <button onclick="showLoginForm()" class="px-8 py-3 bg-white hover:bg-gray-50 text-purple-600 rounded-full font-medium shadow-lg border border-purple-200 transition-all duration-300 hover:shadow-xl">
                <i class="fas fa-arrow-right mr-2"></i>Go to Login Now
            </button>
        </div>
        
    </div>
    
    <!-- Login Form (Initially Hidden) -->
    <div id="loginForm" class="hidden relative z-10 w-full max-w-md mx-4">
        <div class="cute-card rounded-3xl p-8 border border-purple-100 slide-up">
            
            <!-- Logo Area -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 cute-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-warehouse text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Warehouse Management</h1>
                <p class="text-gray-600">Sign in to manage your inventory</p>
            </div>
            
            <!-- Time-based greeting -->
            <div class="text-center mb-6">
                <p id="time-greeting" class="text-purple-600 font-medium">
                    <i class="fas fa-sun mr-2"></i>
                    <span id="greeting-text">Good Morning!</span>
                </p>
            </div>

            <!-- Login Form -->
            <form method="POST" class="space-y-6">
                <input type="hidden" name="_csrf" value="<?php echo e(csrf_token()); ?>">
                
                <!-- Error Message -->
                <?php if ($flash): ?>
                    <div class="p-4 bg-red-100 border border-red-300 rounded-lg flex items-center text-red-700">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <?php echo e($flash); ?>
                    </div>
                <?php endif; ?>
                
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
                        value="<?php echo e(old('username')); ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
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
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                        placeholder="Enter your password"
                    >
                </div>
                
                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-purple-600 hover:text-purple-800">Forgot password?</a>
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
            
            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-500">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Secure Access Required
                </p>
                <p class="text-xs text-gray-400 mt-2"> 2024 Warehouse Management System</p>
            </div>
            
        </div>
        
        <!-- System Status -->
        <div class="mt-6 text-center">
            <div class="inline-flex items-center space-x-2 text-xs text-gray-500 px-4 py-2 bg-white rounded-full shadow-md">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span>System Online</span>
                <span class="text-gray-300">|</span>
                <span>Version 2.0</span>
            </div>
        </div>
        
    </div>

    <script>
        // Countdown timer
        let count = 5;
        const countdownElement = document.getElementById('countdown');
        const statusElement = document.getElementById('status');
        
        const messages = [
            "Initializing system...",
            "Loading modules...",
            "Preparing workspace...",
            "Almost ready...",
            "Redirecting to login..."
        ];
        
        // Update countdown and status
        const interval = setInterval(() => {
            count--;
            if (countdownElement) {
                countdownElement.textContent = count;
            }
            
            if (statusElement && messages[5 - count - 1]) {
                statusElement.textContent = messages[5 - count - 1];
            }
            
            if (count <= 0) {
                clearInterval(interval);
                showLoginForm();
            }
        }, 1000);
        
        // Show login form function
        function showLoginForm() {
            const splashScreen = document.getElementById('splashScreen');
            const loginForm = document.getElementById('loginForm');
            
            // Hide splash screen
            splashScreen.style.opacity = '0';
            splashScreen.style.transition = 'opacity 0.5s ease';
            
            // Show login form after transition
            setTimeout(() => {
                splashScreen.style.display = 'none';
                loginForm.classList.remove('hidden');
                loginForm.classList.add('visible');
            }, 500);
        }
        
        // Auto-redirect after 5 seconds
        setTimeout(() => {
            showLoginForm();
        }, 5000);
        
        // Time-based greeting
        function updateTimeGreeting() {
            const hour = new Date().getHours();
            let greeting = '';
            let icon = '';
            
            if (hour >= 0 && hour < 6) {
                greeting = 'Night Owl Mode';
                icon = 'moon';
            } else if (hour >= 6 && hour < 12) {
                greeting = 'Morning Operations';
                icon = 'sun';
            } else if (hour >= 12 && hour < 17) {
                greeting = 'Afternoon Analytics';
                icon = 'chart-line';
            } else if (hour >= 17 && hour < 21) {
                greeting = 'Evening Reports';
                icon = 'chart-bar';
            } else {
                greeting = 'Late Night Coding';
                icon = 'moon';
            }
            
            const greetingElement = document.getElementById('greeting-text');
            const iconElement = document.querySelector('#time-greeting i');
            
            if (greetingElement && iconElement) {
                greetingElement.textContent = greeting;
                iconElement.className = `fas fa-${icon} mr-2`;
            }
        }
        
        // Update greeting every minute
        updateTimeGreeting();
        setInterval(updateTimeGreeting, 60000);
        
        // Add input focus effects
        const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('transform', 'scale-[1.02]');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('transform', 'scale-[1.02]');
            });
        });
        
        // Form submission animation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function() {
                const button = form.querySelector('button[type="submit"]');
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Authenticating...';
                button.disabled = true;
            });
        }
    </script>
    
</body>
</html>
