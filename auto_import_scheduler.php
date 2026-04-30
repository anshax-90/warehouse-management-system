<?php
require_once 'auto_import.php';

/**
 * Auto Import Scheduler
 * This script runs the auto-import and can be called via cron job or scheduled task
 */

class AutoImportScheduler
{
    private $importer;
    
    public function __construct($pdo)
    {
        $this->importer = new AutoExcelImporter($pdo);
    }
    
    /**
     * Run scheduled import
     */
    public function runScheduledImport()
    {
        // Check if import is already running
        $lock_file = 'logs/auto_import.lock';
        if (file_exists($lock_file)) {
            echo "Auto-import is already running. Skipping.\n";
            return;
        }
        
        // Create lock file
        file_put_contents($lock_file, date('Y-m-d H:i:s'));
        
        try {
            // Run the import
            $this->importer->processFiles();
            
            // Clean up old lock files (older than 1 hour)
            if (file_exists($lock_file) && (time() - filemtime($lock_file)) > 3600) {
                unlink($lock_file);
            }
            
        } catch (Exception $e) {
            echo "Error in scheduled import: " . $e->getMessage() . "\n";
            
            // Remove lock file on error
            if (file_exists($lock_file)) {
                unlink($lock_file);
            }
        }
    }
    
    /**
     * Get next run time
     */
    public function getNextRunTime()
    {
        // Run every 5 minutes
        $next_run = new DateTime();
        $next_run->add(new DateInterval('PT5M'));
        return $next_run->format('Y-m-d H:i:s');
    }
    
    /**
     * Check if scheduler is active
     */
    public function isSchedulerActive()
    {
        $lock_file = 'logs/auto_import.lock';
        return file_exists($lock_file);
    }
}

// Run scheduler if called directly
if (basename($_SERVER['PHP_SELF']) === 'auto_import_scheduler.php') {
    $scheduler = new AutoImportScheduler($pdo);
    $scheduler->runScheduledImport();
}
?>
