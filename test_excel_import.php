<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Load our custom PhpSpreadsheet
require_once 'PhpSpreadsheet/Autoloader.php';

// Page variables for layout
$page_title = 'Excel Import Test';
$page_description = 'Test Excel import functionality';
$page_icon = 'cogs';
$show_add_button = false;

// Test the PhpSpreadsheet loading
$test_results = [];
$test_results[] = ['test' => 'PhpSpreadsheet Autoloader', 'status' => class_exists('IOFactory') ? 'PASS' : 'FAIL'];
$test_results[] = ['test' => 'Database Connection', 'status' => $pdo ? 'PASS' : 'FAIL'];
$test_results[] = ['test' => 'Uploads Directory', 'status' => is_dir('uploads') || mkdir('uploads', 0755, true) ? 'PASS' : 'FAIL'];

// Create a sample CSV file for testing
$sample_csv = "Name,Price,Stock,SKU,Category\nTest Product 1,19.99,50,TP-001,Electronics\nTest Product 2,29.99,25,TP-002,Accessories";

$test_file = 'uploads/test_import.csv';
file_put_contents($test_file, $sample_csv);

// Test file loading
try {
    $spreadsheet = IOFactory::load($test_file);
    $worksheet = $spreadsheet->getActiveSheet();
    $data = $worksheet->toArray();
    $test_results[] = ['test' => 'File Loading', 'status' => count($data) > 0 ? 'PASS' : 'FAIL'];
} catch (Exception $e) {
    $test_results[] = ['test' => 'File Loading', 'status' => 'FAIL: ' . $e->getMessage()];
}

// Test database insertion
try {
    $test_name = 'Test Import Product ' . time();
    $stmt = $pdo->prepare("INSERT INTO products (name, price, qty, sku, category) VALUES (?, ?, ?, ?, ?)");
    $result = $stmt->execute([$test_name, 9.99, 10, 'TEST-' . time(), 'Test']);
    $test_results[] = ['test' => 'Database Insert', 'status' => $result ? 'PASS' : 'FAIL'];
    
    // Clean up test record
    $stmt = $pdo->prepare("DELETE FROM products WHERE name = ?");
    $stmt->execute([$test_name]);
} catch (Exception $e) {
    $test_results[] = ['test' => 'Database Insert', 'status' => 'FAIL: ' . $e->getMessage()];
}

// Clean up test file
if (file_exists($test_file)) {
    unlink($test_file);
}

// Start content capture
ob_start();
?>

<!-- Test Results -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Excel Import System Test Results</h2>
    
    <div class="space-y-4">
        <?php foreach ($test_results as $result): ?>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($result['test']); ?></h3>
                </div>
                <div>
                    <?php if (strpos($result['status'], 'PASS') !== false): ?>
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                            <i class="fas fa-check mr-1"></i><?php echo htmlspecialchars($result['status']); ?>
                        </span>
                    <?php else: ?>
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                            <i class="fas fa-times mr-1"></i><?php echo htmlspecialchars($result['status']); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Quick Test -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Quick Import Test</h2>
    
    <p class="text-gray-600 mb-6">Test the import functionality with a simple CSV file:</p>
    
    <form method="POST" class="space-y-4">
        <div class="flex space-x-4">
            <button type="submit" name="create_test_file" class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors">
                <i class="fas fa-file-csv mr-2"></i>
                Create Test CSV
            </button>
            <button type="submit" name="test_import" class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors">
                <i class="fas fa-play mr-2"></i>
                Test Import
            </button>
        </div>
    </form>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['create_test_file'])) {
            // Create test CSV file
            $test_data = "Name,Price,Stock,SKU,Category\nTest Laptop,999.99,5,TL-001,Electronics\nTest Mouse,29.99,20,TM-001,Accessories\nTest Keyboard,79.99,15,TK-001,Accessories";
            $test_file = 'uploads/test_products.csv';
            file_put_contents($test_file, $test_data);
            echo '<div class="mt-4 p-4 bg-green-100 text-green-700 rounded-lg">Test CSV file created: ' . $test_file . '</div>';
        }
        
        if (isset($_POST['test_import'])) {
            // Test import
            $test_file = 'uploads/test_products.csv';
            if (file_exists($test_file)) {
                try {
                    $spreadsheet = IOFactory::load($test_file);
                    $worksheet = $spreadsheet->getActiveSheet();
                    $data = $worksheet->toArray();
                    
                    $imported = 0;
                    for ($row = 1; $row < count($data); $row++) {
                        $rowData = $data[$row];
                        if (empty(array_filter($rowData))) continue;
                        
                        $name = trim($rowData[0] ?? '');
                        $price = floatval($rowData[1] ?? 0);
                        $stock = intval($rowData[2] ?? 0);
                        $sku = trim($rowData[3] ?? '');
                        $category = trim($rowData[4] ?? 'General');
                        
                        if ($name && $price >= 0 && $stock >= 0) {
                            $stmt = $pdo->prepare("INSERT INTO products (name, price, qty, sku, category) VALUES (?, ?, ?, ?, ?)");
                            $stmt->execute([$name, $price, $stock, $sku, $category]);
                            $imported++;
                        }
                    }
                    
                    echo '<div class="mt-4 p-4 bg-green-100 text-green-700 rounded-lg">Test import successful! Imported ' . $imported . ' products.</div>';
                } catch (Exception $e) {
                    echo '<div class="mt-4 p-4 bg-red-100 text-red-700 rounded-lg">Test import failed: ' . $e->getMessage() . '</div>';
                }
            } else {
                echo '<div class="mt-4 p-4 bg-red-100 text-red-700 rounded-lg">Test file not found. Please create it first.</div>';
            }
        }
    }
    ?>
</div>

<!-- Instructions -->
<div class="cute-card rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">How to Use Excel Import</h2>
    
    <div class="space-y-4">
        <div class="p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">Step 1: Prepare Excel File</h3>
            <p class="text-sm text-blue-700">Create an Excel file with columns: Name, Price, Stock, SKU, Category</p>
        </div>
        
        <div class="p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">Step 2: Go to Products Page</h3>
            <p class="text-sm text-blue-700">Navigate to the Products page and click "Import Excel" button</p>
        </div>
        
        <div class="p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">Step 3: Upload File</h3>
            <p class="text-sm text-blue-700">Select your Excel file and click "Import Excel File"</p>
        </div>
        
        <div class="p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">Step 4: Review Results</h3>
            <p class="text-sm text-blue-700">Check the import results and verify products were added</p>
        </div>
    </div>
    
    <div class="mt-6 flex space-x-4">
        <a href="products.php" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-arrow-right mr-2"></i>
            Go to Products
        </a>
        <a href="import_excel.php" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-file-excel mr-2"></i>
            Import Excel
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
