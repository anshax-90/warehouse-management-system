<?php
// Generate CSV template for download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="products_import_template.csv"');

// Create the CSV content
$output = fopen('php://output', 'w');

// Add header row
fputcsv($output, ['Name', 'Price', 'Stock', 'SKU', 'Category']);

// Add sample data
fputcsv($output, ['Laptop Pro', '999.99', '50', 'LP-001', 'Electronics']);
fputcsv($output, ['Wireless Mouse', '29.99', '100', 'WM-001', 'Accessories']);
fputcsv($output, ['USB Cable', '9.99', '200', 'UC-001', 'Accessories']);
fputcsv($output, ['Monitor 27"', '299.99', '25', 'MO-001', 'Electronics']);
fputcsv($output, ['Keyboard Mechanical', '79.99', '75', 'KB-001', 'Accessories']);

fclose($output);
exit();
?>
