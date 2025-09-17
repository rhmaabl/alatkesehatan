<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    $database = new Database();
    $db = $database->getConnection();
    
    // Log activity
    log_activity($_SESSION['user_id'], 'User logged out', $db);
}

// Destroy session
session_destroy();

// Redirect to home page
redirect('index.php');
?>
