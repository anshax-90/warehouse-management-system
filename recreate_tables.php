<?php
// Recreate tables with correct schema
require 'config/db.php';

echo "<h2>Recreating Database Tables</h2>";

try {
    // Drop existing tables
    $pdo->exec("DROP TABLE IF EXISTS sales");
    $pdo->exec("DROP TABLE IF EXISTS stores");
    $pdo->exec("DROP TABLE IF EXISTS customers");
    $pdo->exec("DROP TABLE IF EXISTS products");
    $pdo->exec("DROP TABLE IF EXISTS admins");
    echo "<p>Old tables dropped</p>";
    
    // Create tables with correct schema
    $pdo->exec("
        CREATE TABLE admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $pdo->exec("
        CREATE TABLE customers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(191) NOT NULL,
            email VARCHAR(191),
            phone VARCHAR(50),
            address VARCHAR(255),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $pdo->exec("
        CREATE TABLE products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(191) NOT NULL,
            sku VARCHAR(100),
            price DECIMAL(12,2) DEFAULT 0.00,
            qty INT DEFAULT 0,
            category VARCHAR(100) DEFAULT 'General',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $pdo->exec("
        CREATE TABLE stores (
            id INT AUTO_INCREMENT PRIMARY KEY,
            store_name VARCHAR(191) NOT NULL,
            location VARCHAR(255),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $pdo->exec("
        CREATE TABLE sales (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            customer_id INT DEFAULT NULL,
            store_id INT NOT NULL,
            quantity INT DEFAULT 1,
            unit_price DECIMAL(12,2) DEFAULT 0.00,
            total_price DECIMAL(14,2) GENERATED ALWAYS AS (quantity * unit_price) VIRTUAL,
            sale_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX (product_id),
            INDEX (customer_id),
            INDEX (store_id),
            CONSTRAINT fk_sales_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
            CONSTRAINT fk_sales_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
            CONSTRAINT fk_sales_store FOREIGN KEY (store_id) REFERENCES stores(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    echo "<p style='color: green;'>Tables created with correct schema!</p>";
    
    // Add sample data
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO admins (username, password) VALUES ('admin', '$password')");
    
    $pdo->exec("
        INSERT INTO products (name, sku, price, qty, category) VALUES
        ('Laptop Pro', 'LP001', 999.99, 10, 'Electronics'),
        ('Wireless Mouse', 'WM001', 29.99, 50, 'Electronics'),
        ('Office Chair', 'OC001', 199.99, 5, 'Furniture'),
        ('Notebook Set', 'NS001', 12.99, 100, 'Stationery')
    ");
    
    $pdo->exec("
        INSERT INTO customers (name, email, phone, address) VALUES
        ('John Doe', 'john@example.com', '555-0123', '123 Main St'),
        ('Jane Smith', 'jane@example.com', '555-0124', '456 Oak Ave')
    ");
    
    $pdo->exec("
        INSERT INTO stores (store_name, location) VALUES
        ('Main Warehouse', '123 Storage St'),
        ('Downtown Store', '456 Shopping Ave')
    ");
    
    echo "<p style='color: green;'>Sample data added!</p>";
    echo "<h2 style='color: green;'>DATABASE READY!</h2>";
    echo "<p><a href='index.php' style='font-size: 20px; color: blue;'>LOGIN NOW</a></p>";
    echo "<p>Username: admin | Password: admin123</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
