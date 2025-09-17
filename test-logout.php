<?php
// Test logout functionality
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h2>Test Logout Functionality</h2>";

// Simulate a logged in user
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'test_user';

echo "<p>✅ Session started with user ID: " . $_SESSION['user_id'] . "</p>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✅ Database connection successful</p>";
        
        // Test log_activity function
        echo "<p>Testing log_activity function...</p>";
        log_activity($_SESSION['user_id'], 'Test logout activity', $db);
        echo "<p>✅ log_activity function executed without error</p>";
        
        // Check if log file was created
        if (file_exists('logs/activity.log')) {
            echo "<p>✅ Activity log file created successfully</p>";
            $log_content = file_get_contents('logs/activity.log');
            echo "<p><strong>Log content:</strong></p>";
            echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 5px;'>" . htmlspecialchars($log_content) . "</pre>";
        } else {
            echo "<p>⚠️ Activity log file not found (this is normal if using database logging)</p>";
        }
        
    } else {
        echo "<p>❌ Database connection failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test logout process
echo "<hr>";
echo "<h3>Testing Logout Process:</h3>";

// Simulate logout
if (isset($_SESSION['user_id'])) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // This should not cause error anymore
        log_activity($_SESSION['user_id'], 'User logged out', $db);
        echo "<p>✅ Logout activity logged successfully</p>";
        
        // Clear session
        session_destroy();
        echo "<p>✅ Session destroyed</p>";
        
    } catch (Exception $e) {
        echo "<p>❌ Logout error: " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<p><strong>Test completed!</strong></p>";
echo "<p><a href='logout.php'>→ Test actual logout page</a></p>";
echo "<p><a href='login.php'>→ Test login page</a></p>";
echo "<p><a href='index.php'>→ Go to homepage</a></p>";
?>
