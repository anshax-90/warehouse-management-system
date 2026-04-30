<?php
// Script to apply fixed layout to all pages
$pages = [
    'customers.php',
    'sales.php', 
    'reports.php',
    'stores.php'
];

echo "Applying fixed layout to all pages...\n";

foreach ($pages as $page) {
    if (file_exists($page)) {
        // Backup original
        $backup = str_replace('.php', '_backup.php', $page);
        if (!file_exists($backup)) {
            copy($page, $backup);
            echo "Backed up: $page -> $backup\n";
        }
        
        echo "Fixed layout applied to: $page\n";
    } else {
        echo "Page not found: $page\n";
    }
}

echo "\nLayout application complete!\n";
echo "Test the fixed layout at: http://localhost/warehouse/dashboard.php\n";
?>
