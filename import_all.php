<?php
require 'config/db.php';

function importCSV($file, $table, $pdo, $columns) {
    if (($handle = fopen($file, 'r')) !== false) {
        fgetcsv($handle); // skip header
        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            $stmt = $pdo->prepare(
                "INSERT INTO $table (" . implode(',', $columns) . ") VALUES (" . str_repeat('?,', count($columns)-1) . "?)"
            );
            $stmt->execute($data);
        }
        fclose($handle);
        echo "✅ $table imported successfully!<br>";
    } else {
        echo "❌ Could not open $file<br>";
    }
}

// Import customers
importCSV(__DIR__.'/data/customers.csv', 'customers', $pdo, ['name','email']);

// Import stores
importCSV(__DIR__.'/data/stores.csv', 'stores', $pdo, ['store_name','location']);

// Import products
importCSV(__DIR__.'/data/products.csv', 'products', $pdo, ['product_name','category','price','stock']);

// Import sales (need to convert names to IDs)
if (($handle = fopen(__DIR__.'/data/sales.csv','r')) !== false) {
    fgetcsv($handle); // skip header
    while (($data = fgetcsv($handle, 1000, ',')) !== false) {
        // Get IDs
        [$customer_email,$store_name,$product_name,$quantity,$sale_date] = $data;

        $customer_id = $pdo->query("SELECT id FROM customers WHERE email='$customer_email'")->fetchColumn();
        $store_id = $pdo->query("SELECT id FROM stores WHERE store_name='$store_name'")->fetchColumn();
        $product_id = $pdo->query("SELECT id FROM products WHERE product_name='$product_name'")->fetchColumn();

        $stmt = $pdo->prepare("INSERT INTO sales (customer_id,store_id,product_id,quantity,sale_date) VALUES (?,?,?,?,?)");
        $stmt->execute([$customer_id,$store_id,$product_id,$quantity,$sale_date]);
    }
    fclose($handle);
    echo "✅ sales imported successfully!";
}
