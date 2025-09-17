<?php
// Simple test for AJAX path
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'AJAX path is working correctly',
    'timestamp' => date('Y-m-d H:i:s')
]);
?>
