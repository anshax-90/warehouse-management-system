<?php
require_once 'config/db.php';
require_once 'auto_import.php';
require_once 'auto_excel_reports.php';

/**
 * Complete Auto System Scheduler
 * Handles both import and reports automatically
 */

class CompleteAutoSystem
{
    private $pdo;
    private $importer;
    private $reporter;
    private $log_file;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->importer = new AutoExcelImporter($pdo);
        $this->reporter = new AutoExcelReports($pdo);
        $this->log_file = 'logs/auto_system.log';
        
        // Create logs folder
        if (!is_dir('logs')) {
            mkdir('logs', 0755, true);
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
     * Run complete auto system
     */
    public function runCompleteSystem()
    {
        $this->log("Starting complete auto system...");
        
        // Check if system is already running
        $lock_file = 'logs/auto_system.lock';
        if (file_exists($lock_file)) {
            $this->log("Auto system is already running. Skipping.");
            return;
        }
        
        // Create lock file
        file_put_contents($lock_file, date('Y-m-d H:i:s'));
        
        try {
            // Step 1: Process imports
            $this->log("Step 1: Processing Excel imports...");
            $this->importer->processFiles();
            
            // Step 2: Generate reports
            $this->log("Step 2: Generating Excel reports...");
            $this->reporter->generateAllReports();
            
            // Step 3: Clean up old files
            $this->log("Step 3: Cleaning up old files...");
            $this->cleanupOldFiles();
            
            $this->log("Complete auto system finished successfully.");
            
        } catch (Exception $e) {
            $this->log("Error in complete auto system: " . $e->getMessage());
        } finally {
            // Remove lock file
            if (file_exists($lock_file) && (time() - filemtime($lock_file)) > 3600) {
                unlink($lock_file);
            }
        }
    }
    
    /**
     * Clean up old files (older than 30 days)
     */
    private function cleanupOldFiles()
    {
        $folders = [
            'uploads/processed/',
            'uploads/errors/',
            'reports/excel/',
            'logs/'
        ];
        
        $cutoff_time = time() - (30 * 24 * 60 * 60); // 30 days ago
        
        foreach ($folders as $folder) {
            if (!is_dir($folder)) continue;
            
            $files = glob($folder . '*');
            foreach ($files as $file) {
                if (filemtime($file) < $cutoff_time) {
                    unlink($file);
                    $this->log("Deleted old file: " . basename($file));
                }
            }
        }
    }
    
    /**
     * Get system status
     */
    public function getSystemStatus()
    {
        $status = [
            'last_run' => file_exists($this->log_file) ? date('Y-m-d H:i:s', filemtime($this->log_file)) : 'Never',
            'is_running' => file_exists('logs/auto_system.lock'),
            'import_stats' => $this->importer->getStatistics(),
            'available_reports' => count($this->reporter->getAvailableReports()),
            'system_health' => $this->checkSystemHealth()
        ];
        
        return $status;
    }
    
    /**
     * Check system health
     */
    private function checkSystemHealth()
    {
        $health = [];
        
        // Check folders
        $required_folders = ['uploads/auto_import/', 'uploads/processed/', 'uploads/errors/', 'reports/excel/', 'logs/'];
        $health['folders_ok'] = true;
        
        foreach ($required_folders as $folder) {
            if (!is_dir($folder)) {
                $health['folders_ok'] = false;
                $health['missing_folders'][] = $folder;
            }
        }
        
        // Check database connection
        $health['database_ok'] = $this->pdo ? true : false;
        
        // Check permissions
        $health['permissions_ok'] = is_writable('uploads/') && is_writable('reports/');
        
        // Overall health
        $health['overall'] = $health['folders_ok'] && $health['database_ok'] && $health['permissions_ok'];
        
        return $health;
    }
}

// Run complete system if called directly
if (basename($_SERVER['PHP_SELF']) === 'auto_system_scheduler.php') {
    $system = new CompleteAutoSystem($pdo);
    $system->runCompleteSystem();
}
?>
