<?php
require 'config/db.php';

echo "<h2>Database Schema Fix</h2>";

try {
    // Check if qty column exists in products
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Current products table columns:</h3>";
    echo "<pre>" . print_r($columns, true) . "</pre>";
    
    // Add qty column if it doesn't exist
    if (!in_array('qty', $columns)) {
        echo "<h3>Adding qty column to products table...</h3>";
        $pdo->exec("ALTER TABLE products ADD COLUMN qty INT DEFAULT 0 AFTER price");
        echo "<p style='color: green;'>Qty column added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>Qty column already exists.</p>";
    }
    
    // Add category column if it doesn't exist
    if (!in_array('category', $columns)) {
        echo "<h3>Adding category column to products table...</h3>";
        $pdo->exec("ALTER TABLE products ADD COLUMN category VARCHAR(100) DEFAULT 'General' AFTER sku");
        echo "<p style='color: green;'>Category column added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>Category column already exists.</p>";
    }
    
    // Add address column to customers if it doesn't exist
    $stmt = $pdo->query("DESCRIBE customers");
    $customer_columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Current customers table columns:</h3>";
    echo "<pre>" . print_r($customer_columns, true) . "</pre>";
    
    if (!in_array('address', $customer_columns)) {
        echo "<h3>Adding address column to customers table...</h3>";
        $pdo->exec("ALTER TABLE customers ADD COLUMN address VARCHAR(255) AFTER phone");
        echo "<p style='color: green;'>Address column added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>Address column already exists.</p>";
    }
    
    // Insert some sample data if tables are empty
    $product_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($product_count == 0) {
        echo "<h3>Adding sample products...</h3>";
        $sample_products = [
            ['Laptop Pro', 'LP001', 999.99, 10, 'Electronics'],
            ['Wireless Mouse', 'WM001', 29.99, 50, 'Electronics'],
            ['Office Chair', 'OC001', 199.99, 5, 'Furniture'],
            ['Notebook Set', 'NS001', 12.99, 100, 'Stationery'],
            ['Coffee Maker', 'CM001', 79.99, 8, 'Appliances']
        ];
        
        foreach ($sample_products as $product) {
            $stmt = $pdo->prepare("INSERT INTO products (name, sku, price, qty, category) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute($product);
        }
        echo "<p style='color: green;'>Sample products added!</p>";
    }
    
    $customer_count = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    if ($customer_count == 0) {
        echo "<h3>Adding sample customers...</h3>";
        $sample_customers = [
            ['John Doe', 'john@example.com', '555-0123', '123 Main St, City, State'],
            ['Jane Smith', 'jane@example.com', '555-0124', '456 Oak Ave, Town, State'],
            ['Bob Johnson', 'bob@example.com', '555-0125', '789 Pine Rd, Village, State']
        ];
        
        foreach ($sample_customers as $customer) {
            $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
            $stmt->execute($customer);
        }
        echo "<p style='color: green;'>Sample customers added!</p>";
    }
    
    $store_count = $pdo->query("SELECT COUNT(*) FROM stores")->fetchColumn();
    if ($store_count == 0) {
        echo "<h3>Adding sample stores...</h3>";
        $sample_stores = [
            ['Main Warehouse', '123 Storage St, Warehouse District'],
            ['Downtown Store', '456 Shopping Ave, Downtown'],
            ['Airport Kiosk', '789 Terminal Rd, Airport']
        ];
        
        foreach ($sample_stores as $store) {
            $stmt = $pdo->prepare("INSERT INTO stores (store_name, location) VALUES (?, ?)");
            $stmt->execute($store);
        }
        echo "<p style='color: green;'>Sample stores added!</p>";
    }
    
    echo "<h2>Database fixed successfully!</h2>";
    echo "<p><a href='index.php'>Go to Login</a> | <a href='dashboard.php'>Go to Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
