<?php
require 'config/db.php';

echo "Fixing sales table schema...\n";

try {
    // Check current sales table structure
    $stmt = $pdo->query("SHOW COLUMNS FROM sales");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Current sales table columns:\n";
    foreach ($columns as $column) {
        echo "- $column\n";
    }
    
    // Check if name column exists
    if (!in_array('name', $columns)) {
        echo "Adding name column to sales table...\n";
        $pdo->exec("ALTER TABLE sales ADD COLUMN name VARCHAR(255) AFTER product_id");
        echo "Name column added successfully.\n";
    } else {
        echo "Name column already exists.\n";
    }
    
    // Check if total_amount column exists
    if (!in_array('total_amount', $columns)) {
        echo "Adding total_amount column to sales table...\n";
        $pdo->exec("ALTER TABLE sales ADD COLUMN total_amount DECIMAL(10,2) AFTER quantity");
        echo "Total_amount column added successfully.\n";
    } else {
        echo "Total_amount column already exists.\n";
    }
    
    echo "\nSales table schema fix completed!\n";
    
} catch (PDOException $e) {
    echo "Error fixing sales table: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nTesting sales table...\n";

// Test sales table
try {
    $count = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
    echo "Sales table: $count records\n";
    
    // Test insert with all required columns
    $stmt = $pdo->prepare("INSERT INTO sales (sale_date, customer_id, product_id, store_id, quantity, total_price, name) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([
        date('Y-m-d H:i:s'),
        1, // customer_id
        1, // product_id  
        1, // store_id
        5, // quantity
        99.99 // total_price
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
    
    echo "Sales table tests passed!\n";
    
} catch (PDOException $e) {
    echo "Error testing sales table: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nSales table is now ready for CSV import!\n";
?>
