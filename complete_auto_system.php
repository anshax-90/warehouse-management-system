<?php
require_once 'includes/auth_check.php';
require 'config/db.php';
require_once 'auto_system_scheduler.php';

// Page variables for layout
$page_title = 'Complete Auto System';
$page_description = 'Full automated warehouse system';
$page_icon = 'cogs';
$show_add_button = false;

// Create complete system instance
$system = new CompleteAutoSystem($pdo);

// Handle manual trigger
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_complete_system'])) {
    $system->runCompleteSystem();
    $message = "Complete auto system triggered successfully!";
    $message_type = "success";
}

// Get system status
$status = $system->getSystemStatus();

// Start content capture
ob_start();
?>

<!-- Complete System Status -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-white"></i>
            </div>
            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Health</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">
            <?php echo $status['system_health']['overall'] ? 'GOOD' : 'ERROR'; ?>
        </h3>
        <p class="text-sm text-gray-600 mt-1">System health</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                <i class="fas fa-robot text-white"></i>
            </div>
            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Status</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">
            <?php echo $status['is_running'] ? 'RUNNING' : 'IDLE'; ?>
        </h3>
        <p class="text-sm text-gray-600 mt-1">Auto system</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                <i class="fas fa-file-import text-white"></i>
            </div>
            <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Imports</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $status['import_stats']['total_files']; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Files waiting</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                <i class="fas fa-file-export text-white"></i>
            </div>
            <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Reports</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $status['available_reports']; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Reports available</p>
    </div>
</div>

<!-- Manual Trigger -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Complete Auto System</h2>
            <p class="text-gray-600 mt-2">Run complete automated system (Import + Reports)</p>
        </div>
        
        <form method="POST">
            <button type="submit" name="run_complete_system" class="px-6 py-3 cute-button text-white rounded-lg font-semibold flex items-center">
                <i class="fas fa-play mr-2"></i>
                Run Complete System Now
            </button>
        </form>
    </div>
    
    <!-- System Details -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="font-semibold text-blue-800 mb-3">Import System</h3>
            <ul class="text-sm text-blue-700 space-y-2">
                <li>✓ Auto-detects Excel files</li>
                <li>✓ Processes immediately</li>
                <li>✓ Updates database</li>
                <li>✓ Manages file organization</li>
                <li>✓ Logs all activity</li>
            </ul>
        </div>
        
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <h3 class="font-semibold text-green-800 mb-3">Report System</h3>
            <ul class="text-sm text-green-700 space-y-2">
                <li>✓ Generates 5 report types</li>
                <li>✓ Products, Sales, Customers</li>
                <li>✓ Inventory, Summary</li>
                <li>✓ CSV format for Excel</li>
                <li>✓ Automatic scheduling</li>
            </ul>
        </div>
    </div>
</div>

<!-- Health Check -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">System Health Check</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="p-4 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-800 mb-2">Database</h3>
            <div class="flex items-center">
                <?php if ($status['system_health']['database_ok']): ?>
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    <span class="text-green-700">Connected</span>
                <?php else: ?>
                    <i class="fas fa-times-circle text-red-600 mr-2"></i>
                    <span class="text-red-700">Error</span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="p-4 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-800 mb-2">Folders</h3>
            <div class="flex items-center">
                <?php if ($status['system_health']['folders_ok']): ?>
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    <span class="text-green-700">All OK</span>
                <?php else: ?>
                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                    <span class="text-yellow-700">Missing folders</span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="p-4 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-800 mb-2">Permissions</h3>
            <div class="flex items-center">
                <?php if ($status['system_health']['permissions_ok']): ?>
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    <span class="text-green-700">Writable</span>
                <?php else: ?>
                    <i class="fas fa-times-circle text-red-600 mr-2"></i>
                    <span class="text-red-700">Not writable</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php if (!$status['system_health']['overall']): ?>
        <div class="mt-4 p-4 bg-red-100 border border-red-200 rounded-lg">
            <h3 class="font-semibold text-red-800 mb-2">Issues Found:</h3>
            <ul class="text-sm text-red-700">
                <?php if (isset($status['system_health']['missing_folders'])): ?>
                    <li>Missing folders: <?php echo implode(', ', $status['system_health']['missing_folders']); ?></li>
                <?php endif; ?>
                <?php if (!$status['system_health']['database_ok']): ?>
                    <li>Database connection failed</li>
                <?php endif; ?>
                <?php if (!$status['system_health']['permissions_ok']): ?>
                    <li>Permission issues - check folder permissions</li>
                <?php endif; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<!-- Last Run Info -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">System Information</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">Last Run</h3>
            <p class="text-2xl font-bold text-purple-600"><?php echo $status['last_run']; ?></p>
            <p class="text-sm text-gray-600">Last complete system run</p>
        </div>
        
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">Quick Actions</h3>
            <div class="space-y-2">
                <a href="auto_import_dashboard.php" class="block px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-center transition-colors">
                    <i class="fas fa-robot mr-2"></i>Auto Import Dashboard
                </a>
                <a href="auto_reports_dashboard.php" class="block px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-center transition-colors mt-2">
                    <i class="fas fa-file-export mr-2"></i>Auto Reports Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Setup Instructions -->
<div class="cute-card rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Complete Setup Instructions</h2>
    
    <div class="bg-gradient-to-r from-purple-100 to-pink-100 rounded-lg p-6">
        <h3 class="font-bold text-purple-800 mb-4">🚀 ONE-TIME SETUP</h3>
        
        <div class="space-y-4">
            <div class="flex items-start">
                <span class="text-2xl mr-3">1️⃣</span>
                <div>
                    <p class="font-semibold text-purple-800">Place Excel files in folder</p>
                    <code class="text-sm bg-gray-800 text-green-400 p-2 rounded block mt-1">
                        uploads/auto_import/
                    </code>
                </div>
            </div>
            
            <div class="flex items-start">
                <span class="text-2xl mr-3">2️⃣</span>
                <div>
                    <p class="font-semibold text-purple-800">Set up scheduled task</p>
                    <code class="text-sm bg-gray-800 text-green-400 p-2 rounded block mt-1">
                        php C:\xampp\htdocs\warehouse\auto_system_scheduler.php
                    </code>
                </div>
            </div>
            
            <div class="flex items-start">
                <span class="text-2xl mr-3">3️⃣</span>
                <div>
                    <p class="font-semibold text-purple-800">System runs automatically</p>
                    <p class="text-sm text-purple-700">No manual intervention needed!</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-6 flex space-x-4">
        <a href="dashboard.php" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-home mr-2"></i>
            Main Dashboard
        </a>
        <a href="products.php" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-box mr-2"></i>
            View Products
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
