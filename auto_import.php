<?php
require_once 'config/db.php';
require_once 'PhpSpreadsheet/Autoloader.php';

/**
 * Automated Excel Import System
 * This script automatically processes Excel files in the import folder
 */

class AutoExcelImporter
{
    private $pdo;
    private $import_folder;
    private $processed_folder;
    private $log_file;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->import_folder = 'uploads/auto_import/';
        $this->processed_folder = 'uploads/processed/';
        $this->log_file = 'logs/auto_import.log';
        
        // Create folders if they don't exist
        $this->createFolders();
    }
    
    /**
     * Create necessary folders
     */
    private function createFolders()
    {
        $folders = [$this->import_folder, $this->processed_folder, 'logs'];
        foreach ($folders as $folder) {
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }
        }
    }
    
    /**
     * Log messages
     */
    private function log($message)
    {
        $timestamp = date('Y-m-d H:i:s');
        $log_message = "[$timestamp] $message\n";
        file_put_contents($this->log_file, $log_message, FILE_APPEND);
        echo $log_message;
    }
    
    /**
     * Check for new Excel files and process them
     */
    public function processFiles()
    {
        $this->log("Starting auto-import process...");
        
        // Get all Excel files in import folder
        $files = glob($this->import_folder . '*.{xlsx,xls,csv}', GLOB_BRACE);
        
        if (empty($files)) {
            $this->log("No Excel files found in import folder.");
            return;
        }
        
        $this->log("Found " . count($files) . " Excel files to process.");
        
        foreach ($files as $file) {
            $this->processFile($file);
        }
        
        $this->log("Auto-import process completed.");
    }
    
    /**
     * Process a single Excel file
     */
    private function processFile($file)
    {
        $filename = basename($file);
        $this->log("Processing file: $filename");
        
        try {
            // Load the Excel file
            $spreadsheet = IOFactory::load($file);
            $worksheet = $spreadsheet->getActiveSheet();
            $data = $worksheet->toArray();
            
            $imported_count = 0;
            $updated_count = 0;
            $error_count = 0;
            
            // Process data (skip header row)
            for ($row = 1; $row < count($data); $row++) {
                $rowData = $data[$row];
                
                // Skip empty rows
                if (empty(array_filter($rowData))) {
                    continue;
                }
                
                // Extract data (assuming columns: name, price, stock, sku, category)
                $name = trim($rowData[0] ?? '');
                $price = floatval($rowData[1] ?? 0);
                $stock = intval($rowData[2] ?? 0);
                $sku = trim($rowData[3] ?? '');
                $category = trim($rowData[4] ?? 'General');
                
                // Validate required fields
                if (empty($name) || $price < 0 || $stock < 0) {
                    $error_count++;
                    $this->log("Row " . ($row + 1) . ": Invalid data - Name: $name, Price: $price, Stock: $stock");
                    continue;
                }
                
                // Check if product already exists
                $stmt = $this->pdo->prepare("SELECT id FROM products WHERE name = ? OR sku = ?");
                $stmt->execute([$name, $sku]);
                $existing = $stmt->fetch();
                
                if ($existing) {
                    // Update existing product
                    $stmt = $this->pdo->prepare("UPDATE products SET name = ?, price = ?, qty = ?, sku = ?, category = ? WHERE id = ?");
                    $stmt->execute([$name, $price, $stock, $sku, $category, $existing['id']]);
                    $updated_count++;
                    $this->log("Updated product: $name (ID: {$existing['id']})");
                } else {
                    // Insert new product
                    $stmt = $this->pdo->prepare("INSERT INTO products (name, price, qty, sku, category) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $price, $stock, $sku, $category]);
                    $imported_count++;
                    $this->log("Imported new product: $name");
                }
            }
            
            // Move file to processed folder
            $processed_file = $this->processed_folder . 'processed_' . date('Y-m-d_H-i-s') . '_' . $filename;
            if (rename($file, $processed_file)) {
                $this->log("Moved file to processed folder: $filename");
            }
            
            // Log summary
            $this->log("File processed successfully - Imported: $imported_count, Updated: $updated_count, Errors: $error_count");
            
        } catch (Exception $e) {
            $this->log("Error processing file $filename: " . $e->getMessage());
            
            // Move problematic file to error folder
            $error_folder = 'uploads/errors/';
            if (!is_dir($error_folder)) {
                mkdir($error_folder, 0755, true);
            }
            $error_file = $error_folder . 'error_' . date('Y-m-d_H-i-s') . '_' . $filename;
            rename($file, $error_file);
        }
    }
    
    /**
     * Get import statistics
     */
    public function getStatistics()
    {
        $stats = [
            'total_files' => count(glob($this->import_folder . '*.{xlsx,xls,csv}', GLOB_BRACE)),
            'processed_files' => count(glob($this->processed_folder . '*')),
            'error_files' => count(glob('uploads/errors/*')),
            'last_run' => file_exists($this->log_file) ? date('Y-m-d H:i:s', filemtime($this->log_file)) : 'Never'
        ];
        
        return $stats;
    }
    
    /**
     * Get recent log entries
     */
    public function getRecentLogs($limit = 20)
    {
        if (!file_exists($this->log_file)) {
            return [];
        }
        
        $logs = file($this->log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return array_slice(array_reverse($logs), 0, $limit);
    }
}

// Run auto-import if this script is called directly
if (basename($_SERVER['PHP_SELF']) === 'auto_import.php') {
    $importer = new AutoExcelImporter($pdo);
    $importer->processFiles();
}
?>
