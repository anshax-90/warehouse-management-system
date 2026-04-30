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
        
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 flex items-center justify-center overflow-hidden">
    
    <!-- Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-72 h-72 bg-pink-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse" style="animation-delay: 4s;"></div>
    </div>
    
    <!-- Main Content -->
    <div class="relative z-10 text-center fade-in">
        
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
            <p class="text-sm text-gray-500 mt-2">Redirecting to login page</p>
        </div>
        
        <!-- Skip Button -->
        <div>
            <button onclick="goToLogin()" class="px-8 py-3 bg-white hover:bg-gray-50 text-purple-600 rounded-full font-medium shadow-lg border border-purple-200 transition-all duration-300 hover:shadow-xl">
                <i class="fas fa-arrow-right mr-2"></i>Go to Login Now
            </button>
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
            "Redirecting now..."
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
                goToLogin();
            }
        }, 1000);
        
        // Redirect function
        function goToLogin() {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 500);
        }
        
        // Auto-redirect after 5 seconds
        setTimeout(() => {
            goToLogin();
        }, 5000);
        
        // Prevent going back
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function () {
            window.history.pushState(null, null, window.location.href);
        };
    </script>
    
</body>
</html>
