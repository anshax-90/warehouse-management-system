<?php
require 'config/db.php';

echo "Debugging sales table structure...\n";

try {
    // Show exact sales table structure
    $stmt = $pdo->query("DESCRIBE sales");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Sales table columns:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']} ({$column['Type']})\n";
    }
    
    // Test a simple insert first
    echo "\nTesting simple insert...\n";
    $stmt = $pdo->prepare("INSERT INTO sales (sale_date, customer_id, product_id, store_id, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([
        date('Y-m-d H:i:s'),
        1, // customer_id
        1, // product_id  
        1, // store_id
        5, // quantity
        99.99 // total_price
    ]);
    
    if ($result) {
        echo "Simple insert successful.\n";
    } else {
        echo "Simple insert failed.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
