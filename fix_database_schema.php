<?php
require 'config/db.php';

/**
 * Fix Database Schema
 * Adds missing columns and fixes schema issues
 */

echo "Starting database schema fix...\n";

try {
    // Check if SKU column exists in products table
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'sku'");
    $sku_column = $stmt->fetch();
    
    if (!$sku_column) {
        echo "Adding SKU column to products table...\n";
        $pdo->exec("ALTER TABLE products ADD COLUMN sku VARCHAR(100) AFTER name");
        echo "SKU column added successfully.\n";
    } else {
        echo "SKU column already exists.\n";
    }
    
    // Check if category column exists in products table
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'category'");
    $category_column = $stmt->fetch();
    
    if (!$category_column) {
        echo "Adding category column to products table...\n";
        $pdo->exec("ALTER TABLE products ADD COLUMN category VARCHAR(50) DEFAULT 'General'");
        echo "Category column added successfully.\n";
    } else {
        echo "Category column already exists.\n";
    }
    
    // Check if created_at column exists in products table
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'created_at'");
    $created_at_column = $stmt->fetch();
    
    if (!$created_at_column) {
        echo "Adding created_at column to products table...\n";
        $pdo->exec("ALTER TABLE products ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "Created_at column added successfully.\n";
    } else {
        echo "Created_at column already exists.\n";
    }
    
    // Check if created_at column exists in customers table
    $stmt = $pdo->query("SHOW COLUMNS FROM customers LIKE 'created_at'");
    $customers_created_at = $stmt->fetch();
    
    if (!$customers_created_at) {
        echo "Adding created_at column to customers table...\n";
        $pdo->exec("ALTER TABLE customers ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "Customers created_at column added successfully.\n";
    } else {
        echo "Customers created_at column already exists.\n";
    }
    
    // Check if sale_date column exists in sales table
    $stmt = $pdo->query("SHOW COLUMNS FROM sales LIKE 'sale_date'");
    $sale_date_column = $stmt->fetch();
    
    if (!$sale_date_column) {
        echo "Adding sale_date column to sales table...\n";
        $pdo->exec("ALTER TABLE sales ADD COLUMN sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "Sale_date column added successfully.\n";
    } else {
        echo "Sale_date column already exists.\n";
    }
    
    // Check if customer_id column exists in sales table
    $stmt = $pdo->query("SHOW COLUMNS FROM sales LIKE 'customer_id'");
    $customer_id_column = $stmt->fetch();
    
    if (!$customer_id_column) {
        echo "Adding customer_id column to sales table...\n";
        $pdo->exec("ALTER TABLE sales ADD COLUMN customer_id INT AFTER product_id");
        echo "Customer_id column added successfully.\n";
    } else {
        echo "Customer_id column already exists.\n";
    }
    
    echo "\nDatabase schema fix completed!\n";
    echo "All required columns are now available.\n";
    
} catch (PDOException $e) {
    echo "Error fixing database schema: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nTesting database connections and queries...\n";

// Test basic queries
try {
    $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    echo "Products table: $count records\n";
    
    $count = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    echo "Customers table: $count records\n";
    
    $count = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
    echo "Sales table: $count records\n";
    
    echo "All database tests passed!\n";
    
} catch (PDOException $e) {
    echo "Error testing database: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nDatabase is now ready for the complete auto system!\n";
?>
