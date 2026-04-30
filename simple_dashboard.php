<?php
session_start();

// Simple auth check - no includes to avoid issues
if (!isset($_SESSION['admin_id'])) {
    echo "<h1>Access Denied</h1>";
    echo "<p>Please <a href='simple_login.php'>login</a> first.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Warehouse Management</title>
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
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen">
    
    <!-- Simple Layout -->
    <div class="container mx-auto px-4 py-8">
        
        <!-- Welcome Header -->
        <div class="cute-card rounded-3xl p-8 mb-8 border border-purple-100">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-sun text-yellow-500 mr-3"></i>
                        Good Morning, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!
                    </h1>
                    <p class="text-gray-600 mt-2">Welcome to your warehouse management system</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500"><?php echo date('l, F j, Y'); ?></p>
                    <p class="text-lg font-semibold text-gray-700"><?php echo date('g:i A'); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <a href="products.php" class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 cute-gradient rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-box text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Products</h3>
                <p class="text-gray-600 mt-2">Manage inventory items</p>
            </a>
            
            <a href="customers.php" class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 cute-gradient rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Customers</h3>
                <p class="text-gray-600 mt-2">Manage customer data</p>
            </a>
            
            <a href="sales.php" class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 cute-gradient rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-shopping-cart text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Sales</h3>
                <p class="text-gray-600 mt-2">Record transactions</p>
            </a>
            
            <a href="reports.php" class="cute-card rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 cute-gradient rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-chart-bar text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Reports</h3>
                <p class="text-gray-600 mt-2">View analytics</p>
            </a>
        </div>
        
        <!-- Quick Actions -->
        <div class="cute-card rounded-2xl p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="products.php" class="block p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-plus text-blue-600 mr-2"></i>
                    Add New Product
                </a>
                <a href="customers.php" class="block p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-user-plus text-green-600 mr-2"></i>
                    Add New Customer
                </a>
                <a href="sales.php" class="block p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-shopping-cart text-purple-600 mr-2"></i>
                    Create Sale
                </a>
            </div>
        </div>
        
        <!-- System Info -->
        <div class="cute-card rounded-2xl p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">System Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center">
                    <p class="text-sm text-gray-600">Logged in as</p>
                    <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600">Session ID</p>
                    <p class="font-mono text-xs text-gray-800"><?php echo substr(session_id(), 0, 8); ?>...</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600">Login time</p>
                    <p class="font-semibold text-gray-800"><?php echo date('H:i', $_SESSION['admin_login_time']); ?></p>
                </div>
            </div>
            
            <div class="mt-6 flex justify-center space-x-4">
                <a href="simple_login.php" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
                <a href="index.php" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg">
                    <i class="fas fa-home mr-2"></i>Main Login
                </a>
            </div>
        </div>
        
    </div>

</body>
</html>
