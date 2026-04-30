<?php
require_once 'config/db.php';
require_once 'PhpSpreadsheet/Autoloader.php';

/**
 * Automatic Excel Reports Generator
 * Generates Excel reports automatically without manual intervention
 */

class AutoExcelReports
{
    private $pdo;
    private $reports_folder;
    private $log_file;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->reports_folder = 'reports/excel/';
        $this->log_file = 'logs/auto_reports.log';
        
        // Create folders
        $this->createFolders();
    }
    
    /**
     * Create necessary folders
     */
    private function createFolders()
    {
        $folders = [$this->reports_folder, 'logs'];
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
    }
    
    /**
     * Generate all reports automatically
     */
    public function generateAllReports()
    {
        $this->log("Starting automatic Excel report generation...");
        
        $reports = [
            'products' => $this->generateProductsReport(),
            'sales' => $this->generateSalesReport(),
            'customers' => $this->generateCustomersReport(),
            'inventory' => $this->generateInventoryReport(),
            'summary' => $this->generateSummaryReport()
        ];
        
        $success_count = 0;
        foreach ($reports as $name => $success) {
            if ($success) {
                $success_count++;
                $this->log("Generated $name report successfully");
            } else {
                $this->log("Failed to generate $name report");
            }
        }
        
        $this->log("Report generation completed. Success: $success_count/" . count($reports));
        return $success_count === count($reports);
    }
    
    /**
     * Generate products report
     */
    private function generateProductsReport()
    {
        try {
            $sql = "SELECT id, name, sku, category, price, qty, created_at 
                     FROM products ORDER BY name";
            $stmt = $this->pdo->query($sql);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $filename = $this->reports_folder . 'products_' . date('Y-m-d_H-i-s') . '.csv';
            
            $file = fopen($filename, 'w');
            
            // Header
            fputcsv($file, ['ID', 'Name', 'SKU', 'Category', 'Price', 'Quantity', 'Created Date']);
            
            // Data
            foreach ($products as $product) {
                fputcsv($file, [
                    $product['id'],
                    $product['name'],
                    $product['sku'],
                    $product['category'],
                    $product['price'],
                    $product['qty'],
                    $product['created_at']
                ]);
            }
            
            fclose($file);
            return true;
            
        } catch (Exception $e) {
            $this->log("Products report error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate sales report
     */
    private function generateSalesReport()
    {
        try {
            $sql = "SELECT s.id, s.sale_date, s.quantity, s.total_price, 
                            p.name as product_name, c.name as customer_name
                     FROM sales s 
                     JOIN products p ON s.product_id = p.id 
                     LEFT JOIN customers c ON s.customer_id = c.id 
                     ORDER BY s.sale_date DESC";
            $stmt = $this->pdo->query($sql);
            $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $filename = $this->reports_folder . 'sales_' . date('Y-m-d_H-i-s') . '.csv';
            
            $file = fopen($filename, 'w');
            
            // Header
            fputcsv($file, ['Sale ID', 'Date', 'Product', 'Customer', 'Quantity', 'Total Price']);
            
            // Data
            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale['id'],
                    $sale['sale_date'],
                    $sale['product_name'],
                    $sale['customer_name'] ?: 'Walk-in',
                    $sale['quantity'],
                    $sale['total_price']
                ]);
            }
            
            fclose($file);
            return true;
            
        } catch (Exception $e) {
            $this->log("Sales report error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate customers report
     */
    private function generateCustomersReport()
    {
        try {
            $sql = "SELECT id, name, email, phone, address, created_at 
                     FROM customers ORDER BY name";
            $stmt = $this->pdo->query($sql);
            $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $filename = $this->reports_folder . 'customers_' . date('Y-m-d_H-i-s') . '.csv';
            
            $file = fopen($filename, 'w');
            
            // Header
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Address', 'Created Date']);
            
            // Data
            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer['id'],
                    $customer['name'],
                    $customer['email'],
                    $customer['phone'],
                    $customer['address'],
                    $customer['created_at']
                ]);
            }
            
            fclose($file);
            return true;
            
        } catch (Exception $e) {
            $this->log("Customers report error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate inventory report
     */
    private function generateInventoryReport()
    {
        try {
            $sql = "SELECT name, sku, category, SUM(qty) as total_qty, price, 
                            SUM(qty * price) as total_value
                     FROM products 
                     GROUP BY id 
                     ORDER BY name";
            $stmt = $this->pdo->query($sql);
            $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $filename = $this->reports_folder . 'inventory_' . date('Y-m-d_H-i-s') . '.csv';
            
            $file = fopen($filename, 'w');
            
            // Header
            fputcsv($file, ['Product Name', 'SKU', 'Category', 'Total Quantity', 'Unit Price', 'Total Value']);
            
            // Data
            foreach ($inventory as $item) {
                fputcsv($file, [
                    $item['name'],
                    $item['sku'],
                    $item['category'],
                    $item['total_qty'],
                    $item['price'],
                    $item['total_value']
                ]);
            }
            
            fclose($file);
            return true;
            
        } catch (Exception $e) {
            $this->log("Inventory report error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate summary report
     */
    private function generateSummaryReport()
    {
        try {
            // Get summary data
            $summary = [];
            
            // Total products
            $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM products");
            $summary['total_products'] = $stmt->fetch()['count'];
            
            // Total customers
            $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM customers");
            $summary['total_customers'] = $stmt->fetch()['count'];
            
            // Total sales
            $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM sales");
            $summary['total_sales'] = $stmt->fetch()['count'];
            
            // Total revenue
            $stmt = $this->pdo->query("SELECT SUM(total_price) as total FROM sales");
            $summary['total_revenue'] = $stmt->fetch()['total'] ?: 0;
            
            // Total inventory value
            $stmt = $this->pdo->query("SELECT SUM(qty * price) as total FROM products");
            $summary['inventory_value'] = $stmt->fetch()['total'] ?: 0;
            
            $filename = $this->reports_folder . 'summary_' . date('Y-m-d_H-i-s') . '.csv';
            
            $file = fopen($filename, 'w');
            
            // Header
            fputcsv($file, ['Metric', 'Value', 'Report Date']);
            
            // Data
            fputcsv($file, ['Total Products', $summary['total_products'], date('Y-m-d H:i:s')]);
            fputcsv($file, ['Total Customers', $summary['total_customers'], date('Y-m-d H:i:s')]);
            fputcsv($file, ['Total Sales', $summary['total_sales'], date('Y-m-d H:i:s')]);
            fputcsv($file, ['Total Revenue', $summary['total_revenue'], date('Y-m-d H:i:s')]);
            fputcsv($file, ['Inventory Value', $summary['inventory_value'], date('Y-m-d H:i:s')]);
            
            fclose($file);
            return true;
            
        } catch (Exception $e) {
            $this->log("Summary report error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get available reports
     */
    public function getAvailableReports()
    {
        $reports = [];
        $files = glob($this->reports_folder . '*.csv');
        
        foreach ($files as $file) {
            $filename = basename($file);
            $type = $this->getReportType($filename);
            $reports[] = [
                'filename' => $filename,
                'type' => $type,
                'size' => $this->formatFileSize(filesize($file)),
                'date' => date('Y-m-d H:i:s', filemtime($file)),
                'download_url' => 'download_report.php?file=' . urlencode($filename)
            ];
        }
        
        // Sort by date (newest first)
        usort($reports, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        return $reports;
    }
    
    /**
     * Get report type from filename
     */
    private function getReportType($filename)
    {
        if (strpos($filename, 'products_') === 0) return 'Products';
        if (strpos($filename, 'sales_') === 0) return 'Sales';
        if (strpos($filename, 'customers_') === 0) return 'Customers';
        if (strpos($filename, 'inventory_') === 0) return 'Inventory';
        if (strpos($filename, 'summary_') === 0) return 'Summary';
        return 'Unknown';
    }
    
    /**
     * Format file size
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}

// Auto-generate reports if called directly
if (basename($_SERVER['PHP_SELF']) === 'auto_excel_reports.php') {
    $reporter = new AutoExcelReports($pdo);
    $reporter->generateAllReports();
}
?>
