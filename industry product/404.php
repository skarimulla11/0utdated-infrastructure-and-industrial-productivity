<?php
// log-404.php - Endpoint for client-side 404 tracking
header('Content-Type: application/json');

// Get JSON data from request body
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    // Optional: Log to file
    $log_file = __DIR__ . '/logs/404_errors.log';
    
    // Create logs directory if it doesn't exist
    if (!is_dir(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
    }
    
    // Format log entry
    $log_entry = sprintf(
        "[%s] URL: %s | Referrer: %s | User Agent: %s | IP: %s\n",
        $data['timestamp'] ?? date('Y-m-d H:i:s'),
        $data['url'] ?? 'Unknown',
        $data['referrer'] ?? 'Direct',
        $data['userAgent'] ?? 'Unknown',
        $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
    );
    
    // Write to log file
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
    
    // Return success response
    echo json_encode(['status' => 'success', 'message' => 'Error logged']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No data received']);
}
?>
