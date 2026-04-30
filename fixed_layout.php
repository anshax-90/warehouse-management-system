<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixed Layout Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* WORKING LAYOUT - NO OVERLAP */
        body {
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, sans-serif;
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
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .content-area {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block !important;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none !important;
            }
        }
        
        /* Visual styles */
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
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a67d8;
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
            <button class="w-full btn btn-primary">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </button>
        </div>
    </aside>
    
    <!-- Main Content Area (Pushed right by 250px) -->
    <div class="content-area">
        
        <!-- Mobile Menu Button -->
        <button class="mobile-menu-btn fixed top-4 left-4 z-50 p-2 bg-white rounded-lg shadow-lg border" style="display: none;">
            <i class="fas fa-bars text-gray-700"></i>
        </button>
        
        <!-- Header -->
        <header class="header">
            <div class="flex items-center justify-between">
                <div class="flex-1 max-w-xl">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2 border rounded-lg">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 ml-4">
                    <button class="p-2 text-gray-600 hover:text-gray-800">
                        <i class="fas fa-bell"></i>
                    </button>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i>New Sale
                    </button>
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
            
            <h1 class="text-3xl font-bold mb-8">Dashboard</h1>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-green-600"></i>
                        </div>
                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Revenue</span>
                    </div>
                    <h3 class="text-2xl font-bold">$1,234</h3>
                    <p class="text-sm text-gray-600 mt-1">Total Revenue</p>
                </div>
                
                <div class="card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-600"></i>
                        </div>
                        <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Sales</span>
                    </div>
                    <h3 class="text-2xl font-bold">45</h3>
                    <p class="text-sm text-gray-600 mt-1">Total Sales</p>
                </div>
                
                <div class="card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-box text-purple-600"></i>
                        </div>
                        <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Products</span>
                    </div>
                    <h3 class="text-2xl font-bold">128</h3>
                    <p class="text-sm text-gray-600 mt-1">In Inventory</p>
                </div>
                
                <div class="card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-orange-600"></i>
                        </div>
                        <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Customers</span>
                    </div>
                    <h3 class="text-2xl font-bold">89</h3>
                    <p class="text-sm text-gray-600 mt-1">Total Customers</p>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="card">
                <h2 class="text-xl font-bold mb-4">Layout Test</h2>
                <p class="text-gray-600 mb-4">This demonstrates the fixed layout where the sidebar does NOT overlay the content.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-green-50 rounded-lg">
                        <h3 class="font-semibold text-green-800 mb-2">Sidebar Position</h3>
                        <p class="text-sm text-green-600">Fixed at 250px from left</p>
                    </div>
                    <div class="p-4 bg-blue-50 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-2">Content Position</h3>
                        <p class="text-sm text-blue-600">Margin-left: 250px (pushed right)</p>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-lg">
                        <h3 class="font-semibold text-purple-800 mb-2">No Overlap</h3>
                        <p class="text-sm text-purple-600">Content flows beside sidebar</p>
                    </div>
                    <div class="p-4 bg-orange-50 rounded-lg">
                        <h3 class="font-semibold text-orange-800 mb-2">Full Width</h3>
                        <p class="text-sm text-orange-600">Content takes remaining space</p>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
    
</div>

<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const sidebar = document.querySelector('.sidebar');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }
    
    // Close menu on resize
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 769) {
            sidebar.classList.remove('open');
        }
    });
</script>

</body>
</html>
