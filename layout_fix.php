<?php
require_once 'includes/auth_check.php';
require 'config/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layout Test - Warehouse Management</title>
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
        
        /* Simple Layout Structure */
        .layout-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 256px;
            background: white;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 40;
        }
        
        .main-content {
            flex: 1;
            margin-left: 256px;
            padding-top: 64px;
            min-height: 100vh;
        }
        
        .header {
            position: fixed;
            top: 0;
            right: 0;
            left: 256px;
            height: 64px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            z-index: 30;
            display: flex;
            align-items: center;
            padding: 0 2rem;
        }
        
        .content-area {
            padding: 2rem;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50">
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="p-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 cute-gradient rounded-full flex items-center justify-center">
                    <i class="fas fa-warehouse text-white"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Warehouse</h1>
                    <p class="text-xs text-gray-500">Management System</p>
                </div>
            </div>
        </div>
        
        <nav class="px-4 pb-4">
            <ul class="space-y-2">
                <li>
                    <a href="dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="products.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-box-open w-5"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li>
                    <a href="customers.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-purple-100 text-purple-700">
                        <i class="fas fa-users w-5"></i>
                        <span>Customers</span>
                    </a>
                </li>
                <li>
                    <a href="sales.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span>Sales</span>
                    </a>
                </li>
                <li>
                    <a href="reports.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Reports</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
            <form method="POST" action="logout.php">
                <button type="submit" class="w-full flex items-center justify-center space-x-2 px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>
    
    <!-- Header -->
    <header class="header">
        <div class="flex-1 max-w-xl">
            <div class="relative">
                <input type="text" placeholder="Search products, customers, sales..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            <button class="p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-bell"></i>
            </button>
            
            <button onclick="window.location.href='sales.php'" class="px-4 py-2 cute-button text-white rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i>New Sale
            </button>
            
            <div class="flex items-center space-x-3">
                <div class="text-right">
                    <p class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
                <div class="w-10 h-10 cute-gradient rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white"></i>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="content-area">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Layout Test</h1>
                <p class="text-gray-600">Testing the fixed layout structure</p>
            </div>
            
            <div class="cute-card rounded-2xl p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Layout Status</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <span class="text-green-700">Sidebar Position</span>
                        <span class="text-green-600 font-bold">Fixed</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <span class="text-green-700">Header Position</span>
                        <span class="text-green-600 font-bold">Fixed</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <span class="text-green-700">Content Area</span>
                        <span class="text-green-600 font-bold">Properly Spaced</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="cute-card rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Test Card 1</h3>
                    <p class="text-gray-600">This is a test card to verify layout is working properly.</p>
                </div>
                <div class="cute-card rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Test Card 2</h3>
                    <p class="text-gray-600">The layout should be clean and properly aligned.</p>
                </div>
                <div class="cute-card rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Test Card 3</h3>
                    <p class="text-gray-600">No content should overlap or be hidden.</p>
                </div>
            </div>
        </div>
    </main>
    
</body>
</html>
