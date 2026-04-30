<?php
require_once 'config/db.php';

// Get file parameter
$filename = $_GET['file'] ?? '';

// Security: Only allow files from reports folder
$reports_folder = 'reports/excel/';
$file_path = $reports_folder . $filename;

// Validate file exists and is in reports folder
if (!file_exists($file_path) || strpos(realpath($file_path), realpath($reports_folder)) !== 0) {
    header('HTTP/1.0 404 Not Found');
    exit('File not found');
}

// Get file info
$file_info = pathinfo($file_path);
$extension = strtolower($file_info['extension']);

// Set appropriate headers
if ($extension === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
} else {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
}

header('Content-Length: ' . filesize($file_path));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Output file
readfile($file_path);
exit();
?>
