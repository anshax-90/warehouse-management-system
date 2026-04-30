<?php
// Simple database fix script that can be run through browser
require 'config/db.php';

echo "<h2>Database Schema Fix</h2>";
echo "<p>Running database updates...</p>";

try {
    // Check and add qty column to products
    $stmt = $pdo->query("DESCRIBE products");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('qty', $columns)) {
        echo "<p>Adding qty column to products table...</p>";
        $pdo->exec("ALTER TABLE products ADD COLUMN qty INT DEFAULT 0 AFTER price");
        echo "<p style='color: green;'>Qty column added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>Qty column already exists.</p>";
    }
    
    // Check and add category column to products
    if (!in_array('category', $columns)) {
        echo "<p>Adding category column to products table...</p>";
        $pdo->exec("ALTER TABLE products ADD COLUMN category VARCHAR(100) DEFAULT 'General' AFTER sku");
        echo "<p style='color: green;'>Category column added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>Category column already exists.</p>";
    }
    
    // Check and add address column to customers
    $stmt = $pdo->query("DESCRIBE customers");
    $customer_columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('address', $customer_columns)) {
        echo "<p>Adding address column to customers table...</p>";
        $pdo->exec("ALTER TABLE customers ADD COLUMN address VARCHAR(255) AFTER phone");
        echo "<p style='color: green;'>Address column added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>Address column already exists.</p>";
    }
    
    // Add sample data if tables are empty
    $product_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($product_count == 0) {
        echo "<p>Adding sample products...</p>";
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
        echo "<p>Adding sample customers...</p>";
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
        echo "<p>Adding sample stores...</p>";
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
    
    echo "<h2 style='color: green;'>Database fixed successfully!</h2>";
    echo "<p><a href='index.php' style='color: blue; text-decoration: underline;'>Go to Login</a> | ";
    echo "<a href='dashboard.php' style='color: blue; text-decoration: underline;'>Go to Dashboard</a></p>";
    
    // Show current table structure
    echo "<h3>Updated Products Table:</h3>";
    $stmt = $pdo->query("DESCRIBE products");
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $stmt->fetch()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
