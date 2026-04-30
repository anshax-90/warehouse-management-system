<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables for layout
$page_title = 'Layout Test';
$page_description = 'Testing the proper sidebar and content layout';
$page_icon = 'layout';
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
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-50 min-h-screen">
    
    <!-- Responsive Header -->
    <?php include 'includes/responsive_header.php'; ?>
    
    <!-- Main Container with Sidebar and Content -->
    <?php 
    $content = '
        <!-- Layout Status Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-white text-sm sm:text-base"></i>
                    </div>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Sidebar</h3>
                <p class="text-sm text-gray-600 mt-1">Fixed position</p>
                <div class="mt-2 text-xs text-green-600">Beside content</div>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-arrows-alt-h text-white text-sm sm:text-base"></i>
                    </div>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Content</h3>
                <p class="text-sm text-gray-600 mt-1">Properly aligned</p>
                <div class="mt-2 text-xs text-blue-600">No overlap</div>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-mobile-alt text-white text-sm sm:text-base"></i>
                    </div>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Mobile</h3>
                <p class="text-sm text-gray-600 mt-1">Responsive</p>
                <div class="mt-2 text-xs text-purple-600">Slide menu</div>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-desktop text-white text-sm sm:text-base"></i>
                    </div>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-800">Desktop</h3>
                <p class="text-sm text-gray-600 mt-1">Full layout</p>
                <div class="mt-2 text-xs text-orange-600">Side by side</div>
            </div>
        </div>

        <!-- Layout Visualization -->
        <div class="cute-card rounded-2xl p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Layout Structure</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-3">Desktop Layout</h3>
                    <div class="bg-gray-100 rounded-lg p-4">
                        <div class="flex h-32">
                            <!-- Sidebar Area -->
                            <div class="w-1/4 bg-purple-200 rounded-l-lg flex items-center justify-center">
                                <span class="text-xs font-medium text-purple-800">Sidebar</span>
                            </div>
                            <!-- Content Area -->
                            <div class="w-3/4 bg-blue-200 rounded-r-lg flex items-center justify-center">
                                <span class="text-xs font-medium text-blue-800">Main Content</span>
                            </div>
                        </div>
                        <div class="mt-2 text-center text-xs text-gray-600">Sidebar and content flow side by side</div>
                    </div>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-700 mb-3">Mobile Layout</h3>
                    <div class="bg-gray-100 rounded-lg p-4">
                        <!-- Header -->
                        <div class="h-8 bg-green-200 rounded-t-lg flex items-center justify-center mb-1">
                            <span class="text-xs font-medium text-green-800">Header</span>
                        </div>
                        <!-- Content -->
                        <div class="h-24 bg-blue-200 flex items-center justify-center">
                            <span class="text-xs font-medium text-blue-800">Full Width Content</span>
                        </div>
                        <!-- Bottom Actions -->
                        <div class="h-8 bg-orange-200 rounded-b-lg flex items-center justify-center">
                            <span class="text-xs font-medium text-orange-800">Actions</span>
                        </div>
                        <div class="mt-2 text-center text-xs text-gray-600">Stacked layout for mobile</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Content Grid -->
        <div class="cute-card rounded-2xl p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Content Flow Test</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                    <h4 class="font-semibold text-purple-800 mb-2">Card 1</h4>
                    <p class="text-sm text-gray-600">This content flows properly beside the sidebar on desktop screens.</p>
                </div>
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <h4 class="font-semibold text-blue-800 mb-2">Card 2</h4>
                    <p class="text-sm text-gray-600">The layout uses flexbox to ensure proper positioning.</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                    <h4 class="font-semibold text-green-800 mb-2">Card 3</h4>
                    <p class="text-sm text-gray-600">Mobile responsive with slide-out navigation.</p>
                </div>
            </div>
        </div>

        <!-- Responsive Features -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-arrows-alt text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Proper Flow</h3>
                <p class="text-gray-600 text-sm">Content area flows beside sidebar, not overlapping or hidden.</p>
            </div>
            
            <div class="cute-card rounded-2xl p-4 sm:p-6">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-expand text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Full Width</h3>
                <p class="text-gray-600 text-sm">Content uses remaining space efficiently on all screen sizes.</p>
            </div>
        </div>
    ';
    include 'includes/responsive_container.php';
    ?>

</body>
</html>
