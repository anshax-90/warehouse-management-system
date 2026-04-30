<?php
require_once 'includes/auth_check.php';
require 'config/db.php';
require_once 'auto_import.php';

// Page variables for layout
$page_title = 'Auto Import Dashboard';
$page_description = 'Monitor automated Excel imports';
$page_icon = 'robot';
$show_add_button = false;

// Create auto importer instance
$importer = new AutoExcelImporter($pdo);

// Handle manual trigger
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['trigger_import'])) {
    $importer->processFiles();
    $message = "Auto-import triggered successfully!";
    $message_type = "success";
}

// Get statistics
$stats = $importer->getStatistics();
$logs = $importer->getRecentLogs();

// Start content capture
ob_start();
?>

<!-- Auto Import Status -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                <i class="fas fa-folder text-white"></i>
            </div>
            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Waiting</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['total_files']; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Files waiting</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-white"></i>
            </div>
            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Processed</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['processed_files']; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Files processed</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-orange-500 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-white"></i>
            </div>
            <span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Errors</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['error_files']; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Files with errors</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-white"></i>
            </div>
            <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Last Run</span>
        </div>
        <h3 class="text-lg font-bold text-gray-800"><?php echo $stats['last_run']; ?></h3>
        <p class="text-sm text-gray-600 mt-1">Last import time</p>
    </div>
</div>

<!-- Manual Trigger -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manual Trigger</h2>
            <p class="text-gray-600 mt-2">Manually trigger the auto-import process</p>
        </div>
        
        <form method="POST">
            <button type="submit" name="trigger_import" class="px-6 py-3 cute-button text-white rounded-lg font-semibold flex items-center">
                <i class="fas fa-play mr-2"></i>
                Run Auto-Import Now
            </button>
        </form>
    </div>
    
    <!-- Instructions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="font-semibold text-blue-800 mb-2">How it works:</h3>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>1. Place Excel files in the <code>uploads/auto_import/</code> folder</li>
            <li>2. The system automatically detects and processes them</li>
            <li>3. Processed files are moved to <code>uploads/processed/</code></li>
            <li>4. Error files are moved to <code>uploads/errors/</code></li>
            <li>5. All activity is logged in <code>logs/auto_import.log</code></li>
        </ul>
    </div>
</div>

<!-- Recent Logs -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Recent Activity Logs</h2>
    
    <div class="bg-gray-900 rounded-lg p-4 font-mono text-sm text-green-400 max-h-96 overflow-y-auto">
        <?php if (!empty($logs)): ?>
            <?php foreach ($logs as $log): ?>
                <div class="mb-1"><?php echo htmlspecialchars($log); ?></div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-gray-400">No logs available yet.</div>
        <?php endif; ?>
    </div>
</div>

<!-- File Management -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Waiting Files -->
    <div class="cute-card rounded-2xl p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Waiting Files</h3>
        
        <?php
        $waiting_files = glob('uploads/auto_import/*.{xlsx,xls,csv}', GLOB_BRACE);
        if (!empty($waiting_files)):
        ?>
            <div class="space-y-2">
                <?php foreach ($waiting_files as $file): ?>
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file-excel text-blue-600 mr-2"></i>
                            <span class="text-sm font-medium"><?php echo basename($file); ?></span>
                        </div>
                        <span class="text-xs text-gray-500">
                            <?php echo date('M j, H:i', filemtime($file)); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-center py-4">No files waiting for import</p>
        <?php endif; ?>
    </div>
    
    <!-- Processed Files -->
    <div class="cute-card rounded-2xl p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Recently Processed</h3>
        
        <?php
        $processed_files = glob('uploads/processed/*');
        if (!empty($processed_files)):
            // Get last 5 files
            $recent_files = array_slice($processed_files, -5);
            rsort($recent_files);
        ?>
            <div class="space-y-2">
                <?php foreach ($recent_files as $file): ?>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                            <span class="text-sm font-medium"><?php echo basename($file); ?></span>
                        </div>
                        <span class="text-xs text-gray-500">
                            <?php echo date('M j, H:i', filemtime($file)); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-center py-4">No files processed yet</p>
        <?php endif; ?>
    </div>
</div>

<!-- Setup Instructions -->
<div class="cute-card rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Setup Instructions</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">For Automatic Processing:</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-700 mb-2">Set up a cron job to run every 5 minutes:</p>
                <code class="text-xs bg-gray-800 text-green-400 p-2 rounded block">
                    */5 * * * * php /path/to/warehouse/auto_import_scheduler.php
                </code>
            </div>
        </div>
        
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">For Windows Task Scheduler:</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-700 mb-2">Create a scheduled task to run:</p>
                <code class="text-xs bg-gray-800 text-green-400 p-2 rounded block">
                    php C:\xampp\htdocs\warehouse\auto_import_scheduler.php
                </code>
            </div>
        </div>
    </div>
    
    <div class="mt-6 flex space-x-4">
        <a href="products.php" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-box mr-2"></i>
            View Products
        </a>
        <a href="auto_import.php" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-cog mr-2"></i>
            Run Import Script
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
