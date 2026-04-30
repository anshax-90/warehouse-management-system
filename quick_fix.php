<?php
// Quick database fix - run this in browser
try {
    require 'config/db.php';
    echo "<h2>Database Connection: SUCCESS</h2>";
    
    // Check current products table structure
    echo "<h3>Current Products Table Structure:</h3>";
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td><td>{$col['Default']}</td></tr>";
    }
    echo "</table>";
    
    // Check if qty column exists
    $has_qty = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'qty') {
            $has_qty = true;
            break;
        }
    }
    
    if (!$has_qty) {
        echo "<h3 style='color: red;'>ADDING QTY COLUMN...</h3>";
        $pdo->exec("ALTER TABLE products ADD COLUMN qty INT DEFAULT 0 AFTER price");
        echo "<p style='color: green;'>Qty column added successfully!</p>";
    } else {
        echo "<h3 style='color: green;'>QTY COLUMN ALREADY EXISTS</h3>";
    }
    
    // Check if category column exists
    $has_category = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'category') {
            $has_category = true;
            break;
        }
    }
    
    if (!$has_category) {
        echo "<h3 style='color: red;'>ADDING CATEGORY COLUMN...</h3>";
        $pdo->exec("ALTER TABLE products ADD COLUMN category VARCHAR(100) DEFAULT 'General' AFTER sku");
        echo "<p style='color: green;'>Category column added successfully!</p>";
    } else {
        echo "<h3 style='color: green;'>CATEGORY COLUMN ALREADY EXISTS</h3>";
    }
    
    // Check customers table for address column
    echo "<h3>Checking Customers Table...</h3>";
    $stmt = $pdo->query("DESCRIBE customers");
    $customer_columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $has_address = false;
    foreach ($customer_columns as $col) {
        if ($col['Field'] === 'address') {
            $has_address = true;
            break;
        }
    }
    
    if (!$has_address) {
        echo "<h3 style='color: red;'>ADDING ADDRESS COLUMN...</h3>";
        $pdo->exec("ALTER TABLE customers ADD COLUMN address VARCHAR(255) AFTER phone");
        echo "<p style='color: green;'>Address column added successfully!</p>";
    } else {
        echo "<h3 style='color: green;'>ADDRESS COLUMN ALREADY EXISTS</h3>";
    }
    
    // Add sample data if needed
    $product_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($product_count == 0) {
        echo "<h3>Adding sample products...</h3>";
        $pdo->exec("INSERT INTO products (name, sku, price, qty, category) VALUES 
            ('Laptop Pro', 'LP001', 999.99, 10, 'Electronics'),
            ('Wireless Mouse', 'WM001', 29.99, 50, 'Electronics'),
            ('Office Chair', 'OC001', 199.99, 5, 'Furniture')");
        echo "<p style='color: green;'>Sample products added!</p>";
    }
    
    echo "<h2 style='color: green;'>DATABASE FIX COMPLETE!</h2>";
    echo "<p><a href='index.php' style='font-size: 18px; color: blue;'>Go to Login Page</a></p>";
    echo "<p><a href='dashboard.php' style='font-size: 18px; color: blue;'>Go to Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>ERROR: " . $e->getMessage() . "</h2>";
    echo "<p>Check your database connection in config/db.php</p>";
}
?>
