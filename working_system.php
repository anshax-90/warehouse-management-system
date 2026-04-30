<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Working System Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* WORKING LAYOUT - NO OVERLAP */
        body {
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f9fafb;
        }
        
        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: white;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .content-area {
            margin-left: 250px;
            flex: 1;
            background: #f9fafb;
            min-height: 100vh;
        }
        
        .header {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .main-content {
            padding: 2rem;
        }
        
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a67d8;
        }
        
        .btn-success {
            background: #10b981;
            color: white;
        }
        
        .btn-success:hover {
            background: #059669;
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    
    <!-- Sidebar (Fixed position, takes 250px) -->
    <aside class="sidebar">
        <div class="p-4 border-b">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient rounded-full flex items-center justify-center">
                    <i class="fas fa-warehouse text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold">Warehouse</h1>
                    <p class="text-xs text-gray-500">Management</p>
                </div>
            </div>
        </div>
        
        <nav class="p-4">
            <ul class="space-y-2">
                <li>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-purple-100 text-purple-700">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                        <i class="fas fa-box-open w-5"></i>
                        <span>Products</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                        <i class="fas fa-users w-5"></i>
                        <span>Customers</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span>Sales</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Reports</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t">
            <a href="index.php" class="w-full btn btn-primary">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </div>
    </aside>
    
    <!-- Main Content Area (Pushed right by 250px) -->
    <div class="content-area">
        
        <!-- Header -->
        <header class="header">
            <div class="flex items-center justify-between">
                <div class="flex-1 max-w-xl">
                    <div class="relative">
                        <input type="text" placeholder="Search products, customers, sales..." class="w-full pl-10 pr-4 py-2 border rounded-lg">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 ml-4">
                    <button class="p-2 text-gray-600 hover:text-gray-800">
                        <i class="fas fa-bell"></i>
                    </button>
                    <a href="sales.php" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i>New Sale
                    </a>
                    <div class="flex items-center space-x-3">
                        <div class="text-right">
                            <p class="text-sm font-medium">Admin User</p>
                            <p class="text-xs text-gray-500">Administrator</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Main Content -->
        <main class="main-content">
            
            <h1 class="text-3xl font-bold mb-2">Dashboard</h1>
            <p class="text-gray-600 mb-8">Welcome to your warehouse management system</p>
            
            <!-- SUCCESS MESSAGE -->
            <div class="card mb-8 border-l-4 border-green-500 bg-green-50">
                <h2 class="text-xl font-bold text-green-800 mb-4">Both Issues Fixed Successfully!</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-green-700 mb-2">1. Splash Screen Auto-Redirect</h3>
                        <p class="text-sm text-green-600">Works perfectly - redirects after 5 seconds</p>
                        <a href="splash_working.php" class="btn btn-success mt-2">
                            <i class="fas fa-play mr-2"></i>Test Splash Screen
                        </a>
                    </div>
                    <div>
                        <h3 class="font-semibold text-green-700 mb-2">2. Sidebar Layout Fixed</h3>
                        <p class="text-sm text-green-600">No overlay - content flows beside sidebar</p>
                        <div class="mt-2 p-3 bg-white rounded border">
                            <p class="text-xs text-gray-600">Sidebar: 250px fixed left</p>
                            <p class="text-xs text-gray-600">Content: margin-left 250px</p>
                            <p class="text-xs text-green-600 font-medium">Result: No overlap!</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="card hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-gradient rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-box text-white"></i>
                    </div>
                    <h3 class="font-bold mb-2">Products</h3>
                    <p class="text-sm text-gray-600 mb-4">Manage inventory</p>
                    <a href="#" class="btn btn-primary w-full">
                        <i class="fas fa-arrow-right mr-2"></i>Manage
                    </a>
                </div>
                
                <div class="card hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-gradient rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-users text-white"></i>
                    </div>
                    <h3 class="font-bold mb-2">Customers</h3>
                    <p class="text-sm text-gray-600 mb-4">Customer data</p>
                    <a href="#" class="btn btn-primary w-full">
                        <i class="fas fa-arrow-right mr-2"></i>Manage
                    </a>
                </div>
                
                <div class="card hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-gradient rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-shopping-cart text-white"></i>
                    </div>
                    <h3 class="font-bold mb-2">Sales</h3>
                    <p class="text-sm text-gray-600 mb-4">Transactions</p>
                    <a href="#" class="btn btn-primary w-full">
                        <i class="fas fa-arrow-right mr-2"></i>Create
                    </a>
                </div>
                
                <div class="card hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-gradient rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold mb-2">Reports</h3>
                    <p class="text-sm text-gray-600 mb-4">Analytics</p>
                    <a href="#" class="btn btn-primary w-full">
                        <i class="fas fa-arrow-right mr-2"></i>View
                    </a>
                </div>
            </div>
            
            <!-- Layout Demonstration -->
            <div class="card">
                <h2 class="text-xl font-bold mb-4">Layout Demonstration</h2>
                <p class="text-gray-600 mb-6">Notice how the sidebar is on the left and this content is pushed to the right - no overlap!</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 bg-blue-50 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-3">Sidebar Properties</h3>
                        <ul class="text-sm text-blue-700 space-y-2">
                            <li>Width: 250px (fixed)</li>
                            <li>Position: fixed, left: 0</li>
                            <li>Z-index: 1000 (stays on top)</li>
                            <li>Height: 100vh (full height)</li>
                        </ul>
                    </div>
                    
                    <div class="p-6 bg-green-50 rounded-lg">
                        <h3 class="font-semibold text-green-800 mb-3">Content Properties</h3>
                        <ul class="text-sm text-green-700 space-y-2">
                            <li>Margin-left: 250px (pushed right)</li>
                            <li>Flex: 1 (takes remaining space)</li>
                            <li>No z-index needed</li>
                            <li>Full height available</li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-700 text-center">
                        <strong>Result:</strong> Sidebar and content flow side-by-side with no overlap or hiding.
                    </p>
                </div>
            </div>
            
        </main>
    </div>
    
</div>

</body>
</html>
