<?php
require_once 'includes/auth_check.php';
require 'config/db.php';
require_once 'auto_excel_reports.php';

// Page variables for layout
$page_title = 'Auto Reports Dashboard';
$page_description = 'Automatic Excel report generation';
$page_icon = 'file-export';
$show_add_button = false;

// Create auto reports instance
$reporter = new AutoExcelReports($pdo);

// Handle manual trigger
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_reports'])) {
    $success = $reporter->generateAllReports();
    $message = $success ? "Reports generated successfully!" : "Some reports failed to generate.";
    $message_type = $success ? "success" : "error";
}

// Get available reports
$reports = $reporter->getAvailableReports();

// Get recent logs
$logs = [];
if (file_exists('logs/auto_reports.log')) {
    $log_lines = file('logs/auto_reports.log', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $logs = array_slice(array_reverse($log_lines), 0, 10);
}

// Start content capture
ob_start();
?>

<!-- Auto Reports Status -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                <i class="fas fa-file-csv text-white"></i>
            </div>
            <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Total</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800"><?php echo count($reports); ?></h3>
        <p class="text-sm text-gray-600 mt-1">Reports available</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-white"></i>
            </div>
            <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Today</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">
            <?php 
            $today_reports = array_filter($reports, function($r) { 
                return strpos($r['date'], date('Y-m-d')) === 0; 
            });
            echo count($today_reports); 
            ?>
        </h3>
        <p class="text-sm text-gray-600 mt-1">Generated today</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-white"></i>
            </div>
            <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Latest</span>
        </div>
        <h3 class="text-lg font-bold text-gray-800">
            <?php echo !empty($reports) ? date('H:i', strtotime($reports[0]['date'])) : 'N/A'; ?>
        </h3>
        <p class="text-sm text-gray-600 mt-1">Last generation</p>
    </div>
    
    <div class="cute-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                <i class="fas fa-sync text-white"></i>
            </div>
            <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Auto</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-800">Active</h3>
        <p class="text-sm text-gray-600 mt-1">Auto-generation</p>
    </div>
</div>

<!-- Manual Trigger -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Generate Reports Now</h2>
            <p class="text-gray-600 mt-2">Manually trigger automatic report generation</p>
        </div>
        
        <form method="POST">
            <button type="submit" name="generate_reports" class="px-6 py-3 cute-button text-white rounded-lg font-semibold flex items-center">
                <i class="fas fa-file-export mr-2"></i>
                Generate All Reports
            </button>
        </form>
    </div>
    
    <!-- Message Display -->
    <?php if (isset($message)): ?>
        <div class="p-4 rounded-lg flex items-center <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-3"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <!-- Report Types -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h3 class="font-semibold text-blue-800 mb-2">Products Report</h3>
            <p class="text-sm text-blue-700">All products with details</p>
        </div>
        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
            <h3 class="font-semibold text-green-800 mb-2">Sales Report</h3>
            <p class="text-sm text-green-700">All sales transactions</p>
        </div>
        <div class="p-4 bg-purple-50 rounded-lg border border-purple-200">
            <h3 class="font-semibold text-purple-800 mb-2">Customers Report</h3>
            <p class="text-sm text-purple-700">All customer data</p>
        </div>
        <div class="p-4 bg-orange-50 rounded-lg border border-orange-200">
            <h3 class="font-semibold text-orange-800 mb-2">Inventory Report</h3>
            <p class="text-sm text-orange-700">Stock levels and values</p>
        </div>
        <div class="p-4 bg-red-50 rounded-lg border border-red-200">
            <h3 class="font-semibold text-red-800 mb-2">Summary Report</h3>
            <p class="text-sm text-red-700">Key metrics overview</p>
        </div>
    </div>
</div>

<!-- Available Reports -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Available Reports</h2>
    
    <?php if (!empty($reports)): ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 px-4 font-medium">Report Name</th>
                        <th class="text-left py-3 px-4 font-medium">Type</th>
                        <th class="text-left py-3 px-4 font-medium">Size</th>
                        <th class="text-left py-3 px-4 font-medium">Generated</th>
                        <th class="text-left py-3 px-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <div class="flex items-center">
                                    <i class="fas fa-file-csv text-green-600 mr-2"></i>
                                    <span class="font-medium"><?php echo htmlspecialchars($report['filename']); ?></span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">
                                    <?php echo htmlspecialchars($report['type']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($report['size']); ?></td>
                            <td class="py-3 px-4"><?php echo htmlspecialchars($report['date']); ?></td>
                            <td class="py-3 px-4">
                                <a href="<?php echo $report['download_url']; ?>" 
                                   class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded text-sm transition-colors">
                                    <i class="fas fa-download mr-1"></i>Download
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-8">
            <i class="fas fa-file-csv text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-600">No reports generated yet. Click "Generate All Reports" to start.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Recent Activity -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Recent Activity</h2>
    
    <div class="bg-gray-900 rounded-lg p-4 font-mono text-sm text-green-400 max-h-64 overflow-y-auto">
        <?php if (!empty($logs)): ?>
            <?php foreach ($logs as $log): ?>
                <div class="mb-1"><?php echo htmlspecialchars($log); ?></div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-gray-400">No activity logs available.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Setup Instructions -->
<div class="cute-card rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Automatic Setup</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">For Automatic Generation:</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-700 mb-2">Set up cron job to run every hour:</p>
                <code class="text-xs bg-gray-800 text-green-400 p-2 rounded block">
                    0 * * * * php /path/to/warehouse/auto_excel_reports.php
                </code>
            </div>
        </div>
        
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">For Windows Task Scheduler:</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-700 mb-2">Create scheduled task to run:</p>
                <code class="text-xs bg-gray-800 text-green-400 p-2 rounded block">
                    php C:\xampp\htdocs\warehouse\auto_excel_reports.php
                </code>
            </div>
        </div>
    </div>
    
    <div class="mt-6 flex space-x-4">
        <a href="dashboard.php" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-chart-line mr-2"></i>
            Dashboard
        </a>
        <a href="auto_import_dashboard.php" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-robot mr-2"></i>
            Auto Import
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
