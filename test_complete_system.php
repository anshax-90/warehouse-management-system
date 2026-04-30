<?php
require_once 'includes/auth_check.php';
require 'config/db.php';
require_once 'auto_system_scheduler.php';

// Page variables for layout
$page_title = 'System Test';
$page_description = 'Test complete automated system';
$page_icon = 'check-circle';
$show_add_button = false;

// Create complete system instance
$system = new CompleteAutoSystem($pdo);

// Handle test actions
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['test_import'])) {
        // Test import with sample data
        $test_csv = "Name,Price,Stock,SKU,Category\nTest Product 1,19.99,50,TP-001,Electronics\nTest Product 2,29.99,100,TP-002,Accessories";
        $test_file = 'uploads/auto_import/test_products.csv';
        file_put_contents($test_file, $test_csv);
        
        $importer = new AutoExcelImporter($pdo);
        $importer->processFiles();
        $message = "Import test completed successfully!";
        $message_type = "success";
    }
    
    if (isset($_POST['test_reports'])) {
        // Test report generation
        $reporter = new AutoExcelReports($pdo);
        $success = $reporter->generateAllReports();
        $message = $success ? "Reports test completed successfully!" : "Some reports failed.";
        $message_type = $success ? "success" : "error";
    }
    
    if (isset($_POST['test_complete'])) {
        // Test complete system
        $system->runCompleteSystem();
        $message = "Complete system test finished!";
        $message_type = "success";
    }
}

// Get system status
$status = $system->getSystemStatus();

// Start content capture
ob_start();
?>

<!-- Test Results -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">System Status & Testing</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-database text-white"></i>
                </div>
                <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Database</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">
                <?php echo $status['system_health']['overall'] ? 'OK' : 'ERROR'; ?>
            </h3>
            <p class="text-sm text-gray-600 mt-1">Database health</p>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-robot text-white"></i>
                </div>
                <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Import</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $status['import_stats']['total_files']; ?></h3>
            <p class="text-sm text-gray-600 mt-1">Files waiting</p>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-file-export text-white"></i>
                </div>
                <span class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">Reports</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $status['available_reports']; ?></h3>
            <p class="text-sm text-gray-600 mt-1">Reports available</p>
        </div>
        
        <div class="cute-card rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <span class="text-xs text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Last Run</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800"><?php echo $status['last_run']; ?></h3>
            <p class="text-sm text-gray-600 mt-1">Last system run</p>
        </div>
    </div>
    
    <!-- Message Display -->
    <?php if ($message): ?>
        <div class="p-4 rounded-lg flex items-center <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-3"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
</div>

<!-- Test Actions -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Test System Components</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 bg-blue-50 rounded-lg border border-blue-200">
            <h3 class="font-semibold text-blue-800 mb-3">Test Import</h3>
            <p class="text-sm text-blue-700 mb-4">Test automatic Excel import with sample data</p>
            <form method="POST">
                <button type="submit" name="test_import" class="w-full px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-file-import mr-2"></i>
                    Test Import
                </button>
            </form>
        </div>
        
        <div class="p-6 bg-green-50 rounded-lg border border-green-200">
            <h3 class="font-semibold text-green-800 mb-3">Test Reports</h3>
            <p class="text-sm text-green-700 mb-4">Test automatic Excel report generation</p>
            <form method="POST">
                <button type="submit" name="test_reports" class="w-full px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-file-export mr-2"></i>
                    Test Reports
                </button>
            </form>
        </div>
        
        <div class="p-6 bg-purple-50 rounded-lg border border-purple-200">
            <h3 class="font-semibold text-purple-800 mb-3">Test Complete System</h3>
            <p class="text-sm text-purple-700 mb-4">Test entire automated system (Import + Reports)</p>
            <form method="POST">
                <button type="submit" name="test_complete" class="w-full px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-play mr-2"></i>
                    Test Complete System
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Database Schema Check -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Database Schema Verification</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php
        // Check products table columns
        $products_columns = $pdo->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);
        $required_columns = ['id', 'name', 'sku', 'category', 'price', 'qty', 'created_at'];
        ?>
        
        <div class="p-4 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-800 mb-3">Products Table</h3>
            <div class="space-y-2">
                <?php foreach ($required_columns as $column): ?>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium"><?php echo $column; ?></span>
                        <?php if (in_array($column, $products_columns)): ?>
                            <i class="fas fa-check-circle text-green-600"></i>
                        <?php else: ?>
                            <i class="fas fa-times-circle text-red-600"></i>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php
        // Check other tables
        $tables = ['customers', 'sales'];
        ?>
        
        <div class="p-4 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-800 mb-3">Other Tables</h3>
            <div class="space-y-2">
                <?php foreach ($tables as $table): ?>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium"><?php echo ucfirst($table); ?> Table</span>
                        <?php 
                        $table_columns = $pdo->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_COLUMN);
                        $table_ok = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn() !== false;
                        ?>
                        <?php if ($table_ok): ?>
                            <i class="fas fa-check-circle text-green-600"></i>
                        <?php else: ?>
                            <i class="fas fa-times-circle text-red-600"></i>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="cute-card rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Quick Access</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="complete_auto_system.php" class="p-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg text-center font-medium transition-all hover:scale-105">
            <i class="fas fa-cogs text-2xl mb-2"></i>
            <div>Complete System</div>
        </a>
        
        <a href="auto_import_dashboard.php" class="p-4 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-lg text-center font-medium transition-all hover:scale-105">
            <i class="fas fa-robot text-2xl mb-2"></i>
            <div>Auto Import</div>
        </a>
        
        <a href="auto_reports_dashboard.php" class="p-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg text-center font-medium transition-all hover:scale-105">
            <i class="fas fa-file-export text-2xl mb-2"></i>
            <div>Auto Reports</div>
        </a>
        
        <a href="products.php" class="p-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg text-center font-medium transition-all hover:scale-105">
            <i class="fas fa-box text-2xl mb-2"></i>
            <div>Products</div>
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
