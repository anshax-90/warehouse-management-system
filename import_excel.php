<?php
require_once 'includes/auth_check.php';
require 'config/db.php';

// Load our custom PhpSpreadsheet
require_once 'PhpSpreadsheet/Autoloader.php';

// Page variables for layout
$page_title = 'Import Excel';
$page_description = 'Import products from Excel file';
$page_icon = 'file-excel';
$show_add_button = false;

// Handle file upload
$message = '';
$message_type = '';
$imported_count = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];
    
    // Validate file
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'File upload error: ' . $file['error'];
        $message_type = 'error';
    } elseif (!in_array(strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)), ['xlsx', 'xls', 'csv'])) {
        $message = 'Invalid file type. Please upload Excel (.xlsx, .xls) or CSV files only.';
        $message_type = 'error';
    } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        $message = 'File too large. Maximum size is 5MB.';
        $message_type = 'error';
    } else {
        try {
            // Move uploaded file
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $filename = $upload_dir . 'import_' . time() . '_' . basename($file['name']);
            
            if (move_uploaded_file($file['tmp_name'], $filename)) {
                // Load the Excel file
                $spreadsheet = IOFactory::load($filename);
                $worksheet = $spreadsheet->getActiveSheet();
                
                // Convert to array
                $data = $worksheet->toArray();
                
                // Process data (skip header row)
                $imported_count = 0;
                $errors = [];
                
                for ($row = 1; $row < count($data); $row++) {
                    $rowData = $data[$row];
                    
                    // Skip empty rows
                    if (empty(array_filter($rowData))) {
                        continue;
                    }
                    
                    // Extract data (assuming columns: name, price, stock)
                    $name = trim($rowData[0] ?? '');
                    $price = floatval($rowData[1] ?? 0);
                    $stock = intval($rowData[2] ?? 0);
                    $sku = trim($rowData[3] ?? '');
                    $category = trim($rowData[4] ?? 'General');
                    
                    // Validate required fields
                    if (empty($name) || $price < 0 || $stock < 0) {
                        $errors[] = "Row " . ($row + 1) . ": Missing or invalid required fields";
                        continue;
                    }
                    
                    // Check if product already exists
                    $stmt = $pdo->prepare("SELECT id FROM products WHERE name = ? OR sku = ?");
                    $stmt->execute([$name, $sku]);
                    $existing = $stmt->fetch();
                    
                    if ($existing) {
                        // Update existing product
                        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, qty = ?, sku = ?, category = ? WHERE id = ?");
                        $stmt->execute([$name, $price, $stock, $sku, $category, $existing['id']]);
                    } else {
                        // Insert new product
                        $stmt = $pdo->prepare("INSERT INTO products (name, price, qty, sku, category) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$name, $price, $stock, $sku, $category]);
                    }
                    
                    $imported_count++;
                }
                
                // Clean up uploaded file
                unlink($filename);
                
                if ($imported_count > 0) {
                    $message = "Successfully imported $imported_count products.";
                    $message_type = 'success';
                } else {
                    $message = "No products were imported. Please check your file format.";
                    $message_type = 'error';
                }
                
                if (!empty($errors)) {
                    $message .= " Errors: " . implode(', ', array_slice($errors, 0, 3));
                }
                
            } else {
                $message = 'Failed to upload file.';
                $message_type = 'error';
            }
            
        } catch (Exception $e) {
            $message = 'Error processing file: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Start content capture
ob_start();
?>

<!-- Import Form -->
<div class="cute-card rounded-2xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Import Products from Excel</h2>
    
    <!-- Instructions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-blue-800 mb-2">Instructions:</h3>
        <ol class="text-sm text-blue-700 space-y-1">
            <li>1. Prepare an Excel file with columns: <strong>Name, Price, Stock, SKU, Category</strong></li>
            <li>2. First row should contain headers (will be skipped)</li>
            <li>3. Supported formats: .xlsx, .xls, .csv</li>
            <li>4. Maximum file size: 5MB</li>
        </ol>
    </div>
    
    <!-- Upload Form -->
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div>
            <label for="excel_file" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-file-excel mr-2 text-green-600"></i>Select Excel File
            </label>
            <input 
                type="file" 
                id="excel_file" 
                name="excel_file" 
                accept=".xlsx,.xls,.csv"
                required
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
            >
            <p class="text-sm text-gray-500 mt-2">Accepted formats: .xlsx, .xls, .csv (Max: 5MB)</p>
        </div>
        
        <!-- Message Display -->
        <?php if ($message): ?>
            <div class="p-4 rounded-lg flex items-center <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-circle'; ?> mr-3"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="flex space-x-4">
            <button 
                type="submit" 
                class="flex-1 cute-button text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center space-x-2"
            >
                <i class="fas fa-upload"></i>
                <span>Import Excel File</span>
            </button>
            
            <a href="products.php" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg font-semibold transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Products
            </a>
        </div>
    </form>
</div>

<!-- Sample Template -->
<div class="cute-card rounded-2xl p-8">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Sample Excel Template</h3>
    
    <div class="bg-gray-50 rounded-lg p-4 mb-6">
        <p class="text-sm text-gray-600 mb-4">Your Excel file should look like this:</p>
        
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Name</th>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Price</th>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Stock</th>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">SKU</th>
                        <th class="border border-gray-300 px-4 py-2 text-left font-medium">Category</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">Laptop Pro</td>
                        <td class="border border-gray-300 px-4 py-2">999.99</td>
                        <td class="border border-gray-300 px-4 py-2">50</td>
                        <td class="border border-gray-300 px-4 py-2">LP-001</td>
                        <td class="border border-gray-300 px-4 py-2">Electronics</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">Wireless Mouse</td>
                        <td class="border border-gray-300 px-4 py-2">29.99</td>
                        <td class="border border-gray-300 px-4 py-2">100</td>
                        <td class="border border-gray-300 px-4 py-2">WM-001</td>
                        <td class="border border-gray-300 px-4 py-2">Accessories</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2">USB Cable</td>
                        <td class="border border-gray-300 px-4 py-2">9.99</td>
                        <td class="border border-gray-300 px-4 py-2">200</td>
                        <td class="border border-gray-300 px-4 py-2">UC-001</td>
                        <td class="border border-gray-300 px-4 py-2">Accessories</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="flex space-x-4">
        <a href="download_template.php" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-download mr-2"></i>
            Download Sample Template
        </a>
        <a href="products.php" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-medium transition-colors">
            <i class="fas fa-arrow-right mr-2"></i>
            Go to Products
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();

// Include the fixed layout template
include 'includes/fixed_layout_template.php';
?>
