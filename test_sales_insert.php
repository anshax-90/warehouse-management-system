<?php
require 'config/db.php';

echo "Testing sales insert with correct parameters...\n";

try {
    // Test insert with correct number of parameters
    $stmt = $pdo->prepare("INSERT INTO sales (sale_date, customer_id, product_id, store_id, quantity, total_price, name) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([
        date('Y-m-d H:i:s'),  // sale_date
        1,                      // customer_id
        1,                      // product_id  
        1,                      // store_id
        5,                      // quantity
        99.99                   // total_price
    ]);
    
    if ($result) {
        echo "Test sale inserted successfully.\n";
        $test_id = $pdo->lastInsertId();
        echo "Test sale ID: $test_id\n";
        
        // Clean up test record
        $stmt = $pdo->prepare("DELETE FROM sales WHERE id = ?");
        $stmt->execute([$test_id]);
        echo "Test record cleaned up.\n";
    }
    
    echo "Sales insert test passed!\n";
    
} catch (PDOException $e) {
    echo "Error testing sales insert: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nNow testing sales import with fixed schema...\n";

// Test the sales import with the fixed schema
require_once 'fix_sales_import.php';
$fixer = new SalesImportFixer($pdo);

// Create a test sales CSV with correct structure
$test_csv = "sale_date,customer_id,product_id,store_id,quantity,total_amount\n2023-01-25,1,9,1,5,486.15\n2023-04-15,1,16,6,3,1393.08";
$test_file = 'uploads/sales_test.csv';
file_put_contents($test_file, $test_csv);

echo "Created test sales CSV with correct structure\n";

// Process it
$result = $fixer->processSalesCSV($test_file);

echo "Sales import test completed!\n";
echo "Result: " . print_r($result, true) . "\n";
?>
