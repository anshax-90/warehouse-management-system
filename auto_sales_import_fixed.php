<?php
require_once 'config/db.php';
require_once 'PhpSpreadsheet/Autoloader.php';

/**
 * Fixed Auto Sales Import System
 * Handles foreign key constraints by creating missing entities
 */

class FixedAutoSalesImporter
{
    private $pdo;
    private $log_file;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->log_file = 'logs/auto_sales_import.log';
        
        // Create logs folder
        if (!is_dir('logs')) {
            mkdir('logs', 0755, true);
        }
    }
    
    /**
     * Log messages
     */
    private function log($message)
    {
        $timestamp = date('Y-m-d H:i:s');
        $log_message = "[$timestamp] $message\n";
        file_put_contents($this->log_file, $log_message, FILE_APPEND);
        echo $log_message;
    }
    
    /**
     * Process sales CSV with automatic foreign key handling
     */
    public function processSalesCSV($filename)
    {
        $this->log("Processing sales CSV: $filename");
        
        try {
            // Load CSV file
            $spreadsheet = IOFactory::load($filename);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();
            
            $imported_count = 0;
            $errors = 0;
            
            // Process data (skip header row)
            for ($row = 1; $row < count($data); $row++) {
                $rowData = $data[$row];
                
                // Skip empty rows
                if (empty(array_filter($rowData))) {
                    continue;
                }
                
                // Extract data (assuming columns: sale_date, customer_id, product_id, store_id, quantity, total_amount)
                $sale_date = $rowData[0] ?? date('Y-m-d');
                $customer_id = intval($rowData[1] ?? 0);
                $product_name = trim($rowData[2] ?? '');
                $store_id = intval($rowData[3] ?? 0);
                $quantity = intval($rowData[4] ?? 0);
                $total_amount = floatval($rowData[5] ?? 0);
                
                // Validate required fields
                if (empty($product_name) || $quantity <= 0 || $total_amount <= 0) {
                    $errors++;
                    $this->log("Row " . ($row + 1) . ": Invalid data - Product: $product_name, Quantity: $quantity, Amount: $total_amount");
                    continue;
                }
                
                // Handle customer_id - create customer if doesn't exist
                $customer_id = null;
                if ($customer_id > 0) {
                    $customer = $this->getOrCreateCustomer($customer_id);
                    $customer_id = $customer['id'];
                    $this->log("Created/Found customer: {$customer['name']} (ID: {$customer['id']})");
                }
                
                // Handle product_id - find or create product
                $product_id = null;
                if (!empty($product_name)) {
                    $product = $this->getOrCreateProduct($product_name, $total_amount / $quantity);
                    $product_id = $product['id'];
                    $this->log("Created/Found product: $product_name (ID: {$product['id']})");
                }
                
                // Handle store_id - create store if doesn't exist
                $store_id = null;
                if ($store_id > 0) {
                    $store = $this->getOrCreateStore($store_id);
                    $store_id = $store['id'];
                    $this->log("Created/Found store: {$store['name']} (ID: {$store['id']})");
                }
                
                // Insert sale
                if ($customer_id && $product_id && $store_id) {
                    $stmt = $this->pdo->prepare("INSERT INTO sales (sale_date, customer_id, product_id, store_id, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                    $result = $stmt->execute([$sale_date, $customer_id, $product_id, $store_id, $quantity, $total_amount]);
                    
                    if ($result) {
                        $imported_count++;
                        $this->log("Imported sale: $product_name (Qty: $quantity, Amount: $total_amount)");
                    } else {
                        $errors++;
                        $this->log("Failed to import sale: $product_name");
                    }
                } else {
                    $errors++;
                    $missing = [];
                    if (!$customer_id) $missing[] = 'customer';
                    if (!$product_id) $missing[] = 'product';
                    if (!$store_id) $missing[] = 'store';
                    $this->log("Row " . ($row + 1) . ": Missing required entities - " . implode(', ', $missing));
                }
            }
            
            $this->log("Sales import completed - Imported: $imported_count, Errors: $errors");
            
            return [
                'imported' => $imported_count,
                'errors' => $errors
            ];
            
        } catch (Exception $e) {
            $this->log("Error processing sales CSV: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get or create customer
     */
    private function getOrCreateCustomer($customer_id)
    {
        // First try to find existing customer by ID
        $stmt = $this->pdo->prepare("SELECT id, name FROM customers WHERE id = ?");
        $stmt->execute([$customer_id]);
        $customer = $stmt->fetch();
        
        if ($customer) {
            return $customer;
        }
        
        // Create dummy customer if not found
        $customer_name = "Customer $customer_id";
        $stmt = $this->pdo->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([
            $customer_name,
            "customer$customer_id@example.com",
            "000-000-0000",
            "Auto-generated for import"
        ]);
        
        if ($result) {
            $new_id = $this->pdo->lastInsertId();
            $this->log("Created dummy customer: $customer_name (ID: $new_id)");
            return ['id' => $new_id, 'name' => $customer_name, 'created' => true];
        }
        
        return false;
    }
    
    /**
     * Get or create product by name
     */
    private function getOrCreateProduct($product_name, $price)
    {
        // Try to find existing product by name
        $stmt = $this->pdo->prepare("SELECT id, name, price, qty FROM products WHERE name = ?");
        $stmt->execute([$product_name]);
        $product = $stmt->fetch();
        
        if ($product) {
            return $product;
        }
        
        // Create product if not found
        $stmt = $this->pdo->prepare("INSERT INTO products (name, price, qty, sku, category) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $product_name,
            $price,
            100, // Default quantity
            'AUTO-' . time(),
            'Auto-generated'
        ]);
        
        if ($result) {
            $new_id = $this->pdo->lastInsertId();
            $this->log("Created new product: $product_name (ID: $new_id)");
            return ['id' => $new_id, 'name' => $product_name, 'created' => true];
        }
        
        return false;
    }
    
    /**
     * Get or create store by ID
     */
    private function getOrCreateStore($store_id)
    {
        // Try to find existing store by ID
        $stmt = $this->pdo->prepare("SELECT id, name FROM stores WHERE id = ?");
        $stmt->execute([$store_id]);
        $store = $stmt->fetch();
        
        if ($store) {
            return $store;
        }
        
        // Create dummy store if not found
        $store_name = "Store $store_id";
        $stmt = $this->pdo->prepare("INSERT INTO stores (name, location, manager, phone) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([
            $store_name,
            "Auto-generated location for Store $store_id",
            "Auto Manager",
            "000-000-0000"
        ]);
        
        if ($result) {
            $new_id = $this->pdo->lastInsertId();
            $this->log("Created dummy store: $store_name (ID: $new_id)");
            return ['id' => $new_id, 'name' => $store_name, 'created' => true];
        }
        
        return false;
    }
}

// Auto-fix sales import if called directly
if (basename($_SERVER['PHP_SELF']) === 'auto_sales_import_fixed.php') {
    $importer = new FixedAutoSalesImporter($pdo);
    
    // Process the existing sales CSV file
    $sales_file = 'uploads/sales.csv';
    if (file_exists($sales_file)) {
        $result = $importer->processSalesCSV($sales_file);
        echo "Sales import fix completed!\n";
        echo "Imported: {$result['imported']} sales\n";
        echo "Errors: {$result['errors']}\n";
    } else {
        echo "Sales CSV file not found: $sales_file\n";
    }
}
?>
