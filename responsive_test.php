<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Responsive Test';
$page_description = 'Testing the new responsive design';
$page_icon = 'mobile-alt';
$show_add_button = true;
$add_button_action = 'alert("Add button clicked!")';
$add_button_icon = 'plus';
$add_button_text = 'Add Item';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Test - Warehouse Management</title>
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
    
    <!-- Responsive Sidebar -->
    <?php include 'includes/responsive_sidebar.php'; ?>
    
    <!-- Responsive Header -->
    <?php include 'includes/responsive_header.php'; ?>
    
    <!-- Main Content -->
    <?php 
    $content = '
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-white text-sm sm:text-base"></i>
                    </div>
                    <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">+12%</span>
                </div>
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">$1,234</h3>
                <p class="text-sm text-gray-600 mt-1">Total Revenue</p>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-white text-sm sm:text-base"></i>
                    </div>
                    <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Today</span>
                </div>
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">45</h3>
                <p class="text-sm text-gray-600 mt-1">Total Sales</p>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-box text-white text-sm sm:text-base"></i>
                    </div>
                    <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">5 low</span>
                </div>
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">128</h3>
                <p class="text-sm text-gray-600 mt-1">Products</p>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-white text-sm sm:text-base"></i>
                    </div>
                    <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Active</span>
                </div>
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">89</h3>
                <p class="text-sm text-gray-600 mt-1">Customers</p>
            </div>
        </div>

        <!-- Responsive Grid Test -->
        <div class="cute-card rounded-2xl p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Responsive Grid Test</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div class="bg-purple-50 rounded-lg p-4 text-center">
                    <i class="fas fa-mobile-alt text-2xl text-purple-600 mb-2"></i>
                    <p class="text-sm font-medium">Mobile</p>
                    <p class="text-xs text-gray-500">1 column</p>
                </div>
                <div class="bg-blue-50 rounded-lg p-4 text-center">
                    <i class="fas fa-tablet-alt text-2xl text-blue-600 mb-2"></i>
                    <p class="text-sm font-medium">Tablet</p>
                    <p class="text-xs text-gray-500">2 columns</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4 text-center">
                    <i class="fas fa-laptop text-2xl text-green-600 mb-2"></i>
                    <p class="text-sm font-medium">Small Desktop</p>
                    <p class="text-xs text-gray-500">3 columns</p>
                </div>
                <div class="bg-orange-50 rounded-lg p-4 text-center">
                    <i class="fas fa-desktop text-2xl text-orange-600 mb-2"></i>
                    <p class="text-sm font-medium">Large Desktop</p>
                    <p class="text-xs text-gray-500">4 columns</p>
                </div>
            </div>
        </div>

        <!-- Responsive Table Test -->
        <div class="cute-card rounded-2xl p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Responsive Table Test</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Product</th>
                            <th class="text-left py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Price</th>
                            <th class="text-center py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Stock</th>
                            <th class="text-right py-2 px-2 sm:py-3 sm:px-4 font-semibold text-gray-700 text-xs sm:text-sm">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-2 px-2 sm:py-3 sm:px-4">
                                <div class="font-medium text-gray-900 text-xs sm:text-sm">Laptop Pro</div>
                            </td>
                            <td class="py-2 px-2 sm:py-3 sm:px-4">
                                <span class="text-xs sm:text-sm">$999.99</span>
                            </td>
                            <td class="py-2 px-2 sm:py-3 sm:px-4 text-center">
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">10</span>
                            </td>
                            <td class="py-2 px-2 sm:py-3 sm:px-4 text-right">
                                <button class="text-blue-500 hover:text-blue-700 text-xs sm:text-sm">Edit</button>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-2 px-2 sm:py-3 sm:px-4">
                                <div class="font-medium text-gray-900 text-xs sm:text-sm">Wireless Mouse</div>
                            </td>
                            <td class="py-2 px-2 sm:py-3 sm:px-4">
                                <span class="text-xs sm:text-sm">$29.99</span>
                            </td>
                            <td class="py-2 px-2 sm:py-3 sm:px-4 text-center">
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">50</span>
                            </td>
                            <td class="py-2 px-2 sm:py-3 sm:px-4 text-right">
                                <button class="text-blue-500 hover:text-blue-700 text-xs sm:text-sm">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Feature Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-mobile-alt text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Mobile First</h3>
                <p class="text-gray-600 text-sm">Perfectly optimized for mobile devices with touch-friendly interfaces.</p>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-expand-arrows-alt text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Fully Responsive</h3>
                <p class="text-gray-600 text-sm">Adapts seamlessly to any screen size from mobile to desktop.</p>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-bolt text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Fast & Smooth</h3>
                <p class="text-gray-600 text-sm">Optimized performance with smooth animations and transitions.</p>
            </div>
        </div>
    ';
    include 'includes/responsive_layout.php';
    ?>

</body>
</html>
