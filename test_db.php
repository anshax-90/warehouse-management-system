<?php
// Simple database test
echo "<h2>Database Test</h2>";

try {
    require 'config/db.php';
    echo "<p style='color: green;'>Database connection: SUCCESS</p>";
    
    // Test basic query
    $result = $pdo->query("SELECT COUNT(*) as count FROM products");
    $count = $result->fetch()['count'];
    echo "<p>Products in database: $count</p>";
    
    // Check table structure
    echo "<h3>Products table columns:</h3>";
    $result = $pdo->query("SHOW COLUMNS FROM products");
    while ($row = $result->fetch()) {
        echo "<p>{$row['Field']} - {$row['Type']}</p>";
    }
    
    // Try to add qty column if it doesn't exist
    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN qty INT DEFAULT 0");
        echo "<p style='color: green;'>Qty column added successfully!</p>";
    } catch (Exception $e) {
        echo "<p>Qty column check: " . $e->getMessage() . "</p>";
    }
    
    // Try to add category column if it doesn't exist
    try {
        $pdo->exec("ALTER TABLE products ADD COLUMN category VARCHAR(100) DEFAULT 'General'");
        echo "<p style='color: green;'>Category column added successfully!</p>";
    } catch (Exception $e) {
        echo "<p>Category column check: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3>Final table structure:</h3>";
    $result = $pdo->query("SHOW COLUMNS FROM products");
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $result->fetch()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
    
    echo "<p><a href='index.php'>Go to Login</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
