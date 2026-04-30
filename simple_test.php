<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables
$page_title = 'Simple Layout Test';
$page_description = 'Testing the clean layout structure';
$page_icon = 'check';
$show_add_button = true;
$add_button_action = 'alert("Add button clicked!")';
$add_button_icon = 'plus';
$add_button_text = 'Add Item';

// Content for the page
$content = '
    <!-- Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-check text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Sidebar</h3>
            <p class="text-sm text-gray-600 mt-1">Fixed left position</p>
            <div class="mt-2 text-xs text-green-600">256px width</div>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-arrows-alt text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Content</h3>
            <p class="text-sm text-gray-600 mt-1">Takes remaining space</p>
            <div class="mt-2 text-xs text-blue-600">No overlap</div>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-layer-group text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Layout</h3>
            <p class="text-sm text-gray-600 mt-1">Clean structure</p>
            <div class="mt-2 text-xs text-purple-600">Proper flow</div>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Mobile</h3>
            <p class="text-sm text-gray-600 mt-1">Responsive</p>
            <div class="mt-2 text-xs text-orange-600">Slide menu</div>
        </div>
    </div>

    <!-- Layout Visualization -->
    <div class="cute-card rounded-xl p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Layout Structure</h2>
        <div class="bg-gray-100 rounded-lg p-6">
            <div class="flex h-32 border-2 border-gray-300 rounded">
                <!-- Sidebar Area -->
                <div class="w-1/4 bg-purple-200 border-r-2 border-gray-300 flex items-center justify-center">
                    <span class="text-sm font-medium text-purple-800">Sidebar<br>256px</span>
                </div>
                <!-- Content Area -->
                <div class="w-3/4 bg-blue-200 flex items-center justify-center">
                    <span class="text-sm font-medium text-blue-800">Main Content<br>Remaining Width</span>
                </div>
            </div>
            <div class="mt-4 text-center text-sm text-gray-600">Sidebar and content flow side by side - no content hidden</div>
        </div>
    </div>

    <!-- Test Content -->
    <div class="cute-card rounded-xl p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Content Test</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                <h4 class="font-semibold text-purple-800 mb-2">Test Card 1</h4>
                <p class="text-sm text-gray-600">This content should be fully visible and properly positioned beside the sidebar.</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                <h4 class="font-semibold text-blue-800 mb-2">Test Card 2</h4>
                <p class="text-sm text-gray-600">The layout uses simple CSS with flexbox for reliable positioning.</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                <h4 class="font-semibold text-green-800 mb-2">Test Card 3</h4>
                <p class="text-sm text-gray-600">No content should be hidden or pushed down by the sidebar.</p>
            </div>
        </div>
    </div>

    <!-- Full Width Test -->
    <div class="cute-card rounded-xl p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Full Width Content Test</h2>
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="h-20 bg-gradient-to-r from-purple-400 to-pink-400 rounded-lg flex items-center justify-center mb-4">
                <span class="text-white font-bold">This content takes the full width beside the sidebar</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded p-3 text-center text-sm">25%</div>
                <div class="bg-white rounded p-3 text-center text-sm">25%</div>
                <div class="bg-white rounded p-3 text-center text-sm">25%</div>
                <div class="bg-white rounded p-3 text-center text-sm">25%</div>
            </div>
        </div>
    </div>
';

// Include the layout
include 'includes/simple_layout.php';
?>
