<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Warehouse Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cute-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-pulse-slow {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .7; }
        }
        .countdown-circle {
            stroke-dasharray: 283;
            stroke-dashoffset: 0;
            animation: countdown 5s linear forwards;
        }
        @keyframes countdown {
            from { stroke-dashoffset: 0; }
            to { stroke-dashoffset: 283; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen flex items-center justify-center">
    
    <!-- Background Animation -->
    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 4s;"></div>
    </div>
    
    <!-- Splash Content -->
    <div class="relative z-10 text-center">
        
        <!-- Logo -->
        <div class="w-32 h-32 cute-gradient rounded-full flex items-center justify-center mx-auto mb-8 animate-float">
            <i class="fas fa-warehouse text-white text-5xl"></i>
        </div>
        
        <!-- Title -->
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Warehouse Management</h1>
        <p class="text-xl text-gray-600 mb-12">Streamline your inventory operations</p>
        
        <!-- Loading Animation -->
        <div class="flex items-center justify-center mb-8">
            <div class="relative">
                <svg class="w-16 h-16 transform -rotate-90">
                    <circle cx="32" cy="32" r="45" stroke="#e5e7eb" stroke-width="8" fill="none"></circle>
                    <circle cx="32" cy="32" r="45" stroke="#667eea" stroke-width="8" fill="none" 
                            class="countdown-circle"></circle>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span id="countdown" class="text-2xl font-bold text-purple-600">5</span>
                </div>
            </div>
        </div>
        
        <!-- Status Messages -->
        <div class="space-y-2">
            <p class="text-lg text-gray-700 animate-pulse-slow">Initializing system...</p>
            <p class="text-sm text-gray-500">Redirecting to login page</p>
        </div>
        
        <!-- Skip Button -->
        <div class="mt-8">
            <button onclick="goToLogin()" class="px-6 py-3 bg-white hover:bg-gray-50 text-purple-600 rounded-lg font-medium border border-purple-200 transition-colors">
                Skip to Login
            </button>
        </div>
        
    </div>

    <script>
        // Countdown timer
        let count = 5;
        const countdownElement = document.getElementById('countdown');
        
        const countdownInterval = setInterval(() => {
            count--;
            if (countdownElement) {
                countdownElement.textContent = count;
            }
            
            if (count <= 0) {
                clearInterval(countdownInterval);
                goToLogin();
            }
        }, 1000);
        
        // Redirect function
        function goToLogin() {
            // Add fade out effect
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
        
        // Status message updates
        const messages = [
            "Initializing system...",
            "Loading modules...",
            "Preparing workspace...",
            "Almost ready..."
        ];
        
        let messageIndex = 0;
        const statusElement = document.querySelector('.animate-pulse-slow');
        
        const messageInterval = setInterval(() => {
            if (statusElement && messageIndex < messages.length) {
                statusElement.textContent = messages[messageIndex];
                messageIndex++;
            } else {
                clearInterval(messageInterval);
            }
        }, 1200);
    </script>
    
</body>
</html>
