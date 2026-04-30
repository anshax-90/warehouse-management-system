<?php
session_start();

// Set session automatically for direct entry
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'Direct User';
$_SESSION['admin_login_time'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direct Entry - Warehouse</title>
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
    
    <div class="w-full max-w-4xl mx-4">
        <div class="cute-card rounded-3xl p-8 border border-purple-100">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 cute-gradient rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-rocket text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Quick Entry Portal</h1>
                <p class="text-gray-600">Choose where you want to go</p>
            </div>
            
            <!-- Main Options -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                <!-- Dashboard -->
                <a href="simple_dashboard.php" class="block p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Dashboard</h3>
                    <p class="text-gray-600">Main control center with overview and quick actions</p>
                    <div class="mt-4 text-blue-600 font-medium">Go to Dashboard</div>
                </a>
                
                <!-- Products -->
                <a href="products.php" class="block p-6 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-box text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Products</h3>
                    <p class="text-gray-600">Manage inventory, add/edit products</p>
                    <div class="mt-4 text-green-600 font-medium">Manage Products</div>
                </a>
                
                <!-- Customers -->
                <a href="customers.php" class="block p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Customers</h3>
                    <p class="text-gray-600">Add, edit, manage customer information</p>
                    <div class="mt-4 text-purple-600 font-medium">Manage Customers</div>
                </a>
                
                <!-- Sales -->
                <a href="sales.php" class="block p-6 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-shopping-cart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sales</h3>
                    <p class="text-gray-600">Record sales transactions and receipts</p>
                    <div class="mt-4 text-orange-600 font-medium">Create Sales</div>
                </a>
                
            </div>
            
            <!-- Additional Options -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="reports.php" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <i class="fas fa-chart-bar text-gray-600 mr-2"></i>
                    Reports
                </a>
                <a href="stores.php" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <i class="fas fa-store text-gray-600 mr-2"></i>
                    Stores
                </a>
                <a href="simple_login.php" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <i class="fas fa-sign-in-alt text-gray-600 mr-2"></i>
                    Login Page
                </a>
            </div>
            
            <!-- Instructions -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800 text-center">
                    <strong>Quick Access:</strong> Click any module above to start managing your warehouse. 
                    No login required for this direct entry portal.
                </p>
            </div>
            
        </div>
    </div>

</body>
</html>
