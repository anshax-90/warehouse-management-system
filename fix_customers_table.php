<?php
require 'config/db.php';

echo "Fixing customers table schema...\n";

try {
    // Check if address column exists in customers table
    $stmt = $pdo->query("SHOW COLUMNS FROM customers LIKE 'address'");
    $address_column = $stmt->fetch();
    
    if (!$address_column) {
        echo "Adding address column to customers table...\n";
        $pdo->exec("ALTER TABLE customers ADD COLUMN address TEXT");
        echo "Address column added successfully.\n";
    } else {
        echo "Address column already exists.\n";
    }
    
    // Check if phone column exists in customers table
    $stmt = $pdo->query("SHOW COLUMNS FROM customers LIKE 'phone'");
    $phone_column = $stmt->fetch();
    
    if (!$phone_column) {
        echo "Adding phone column to customers table...\n";
        $pdo->exec("ALTER TABLE customers ADD COLUMN phone VARCHAR(20)");
        echo "Phone column added successfully.\n";
    } else {
        echo "Phone column already exists.\n";
    }
    
    // Check if email column exists in customers table
    $stmt = $pdo->query("SHOW COLUMNS FROM customers LIKE 'email'");
    $email_column = $stmt->fetch();
    
    if (!$email_column) {
        echo "Adding email column to customers table...\n";
        $pdo->exec("ALTER TABLE customers ADD COLUMN email VARCHAR(100)");
        echo "Email column added successfully.\n";
    } else {
        echo "Email column already exists.\n";
    }
    
    echo "\nCustomers table schema fix completed!\n";
    
} catch (PDOException $e) {
    echo "Error fixing customers table: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nTesting customers table...\n";

// Test customers table
try {
    $count = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    echo "Customers table: $count records\n";
    
    // Test insert
    $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute(['Test Customer', 'test@example.com', '123-456-7890', '123 Test Street']);
    
    if ($result) {
        echo "Test customer inserted successfully.\n";
        $test_id = $pdo->lastInsertId();
        echo "Test customer ID: $test_id\n";
        
        // Clean up test record
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute([$test_id]);
        echo "Test record cleaned up.\n";
    }
    
    echo "Customers table tests passed!\n";
    
} catch (PDOException $e) {
    echo "Error testing customers table: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nCustomers table is now ready for sales import!\n";
?>
