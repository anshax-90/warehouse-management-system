<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Page variables
$page_title = 'Working Layout Test';
$page_description = 'Table-based layout that definitely works';
$page_icon = 'table';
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
            <h3 class="text-2xl font-bold text-gray-800">Table Layout</h3>
            <p class="text-sm text-gray-600 mt-1">Fixed structure</p>
            <div class="mt-2 text-xs text-green-600">No overlap</div>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-columns text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Two Columns</h3>
            <p class="text-sm text-gray-600 mt-1">Sidebar + Content</p>
            <div class="mt-2 text-xs text-blue-600">Fixed width</div>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-eye text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">All Visible</h3>
            <p class="text-sm text-gray-600 mt-1">No hidden content</p>
            <div class="mt-2 text-xs text-purple-600">Fully accessible</div>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-white"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Mobile Ready</h3>
            <p class="text-sm text-gray-600 mt-1">Responsive design</p>
            <div class="mt-2 text-xs text-orange-600">Slide menu</div>
        </div>
    </div>

    <!-- Layout Demo -->
    <div class="cute-card rounded-xl p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Table-Based Layout Structure</h2>
        <div class="bg-gray-100 rounded-lg p-6">
            <div class="text-center mb-4">
                <div class="inline-block bg-white border-2 border-gray-300 rounded-lg p-4" style="width: 600px; max-width: 100%;">
                    <table style="width: 100%; height: 200px; border-collapse: collapse;">
                        <tr>
                            <td style="width: 150px; background: #e9d5ff; border-right: 2px solid #6b21a8; vertical-align: top; padding: 10px;">
                                <div class="text-center">
                                    <strong style="color: #6b21a8;">Sidebar</strong><br>
                                    <span style="font-size: 12px;">256px width</span>
                                </div>
                            </td>
                            <td style="background: #dbeafe; vertical-align: top; padding: 10px;">
                                <div class="text-center">
                                    <strong style="color: #1e40af;">Main Content</strong><br>
                                    <span style="font-size: 12px;">Takes remaining space</span>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="text-center text-sm text-gray-600">
                Table layout ensures sidebar and content are always properly separated
            </div>
        </div>
    </div>

    <!-- Content Test -->
    <div class="cute-card rounded-xl p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Content Visibility Test</h2>
        <div class="space-y-4">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <h4 class="font-semibold text-green-800 mb-2">Test 1: Full Width Content</h4>
                <p class="text-sm text-gray-600">This content should be completely visible and not hidden by the sidebar. The table layout ensures proper separation.</p>
            </div>
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-semibold text-blue-800 mb-2">Test 2: Grid Layout</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
                    <div class="bg-white rounded p-3 text-center text-sm">Card A</div>
                    <div class="bg-white rounded p-3 text-center text-sm">Card B</div>
                    <div class="bg-white rounded p-3 text-center text-sm">Card C</div>
                </div>
            </div>
            
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                <h4 class="font-semibold text-purple-800 mb-2">Test 3: Long Content</h4>
                <p class="text-sm text-gray-600">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. This content should scroll properly within the content area without being covered by the sidebar.</p>
            </div>
        </div>
    </div>

    <!-- Interactive Elements -->
    <div class="cute-card rounded-xl p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Interactive Elements Test</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Buttons</h3>
                <div class="space-y-2">
                    <button class="px-4 py-2 cute-button text-white rounded-lg">Primary Button</button>
                    <button class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg">Secondary Button</button>
                </div>
            </div>
            
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Forms</h3>
                <div class="space-y-2">
                    <input type="text" placeholder="Text input" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option>Select option</option>
                        <option>Option 1</option>
                        <option>Option 2</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
';

// Include the working layout
include 'includes/working_layout.php';
?>
