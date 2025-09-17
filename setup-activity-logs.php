<?php
// Setup activity_logs table
require_once 'config/database.php';

echo "<h2>Setup Activity Logs Table</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✅ Database connection successful</p>";
        
        // Create activity_logs table
        $query = "CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            activity VARCHAR(255) NOT NULL,
            ip_address VARCHAR(45),
            user_agent TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        echo "<p>✅ Activity logs table created successfully</p>";
        
        // Create indexes for better performance
        $indexes = [
            "CREATE INDEX IF NOT EXISTS idx_activity_logs_user_id ON activity_logs(user_id)",
            "CREATE INDEX IF NOT EXISTS idx_activity_logs_created_at ON activity_logs(created_at)"
        ];
        
        foreach ($indexes as $index_query) {
            $stmt = $db->prepare($index_query);
            $stmt->execute();
        }
        
        echo "<p>✅ Indexes created successfully</p>";
        
        // Test the table
        $query = "SELECT COUNT(*) as count FROM activity_logs";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>✅ Table test successful - Current records: " . $result['count'] . "</p>";
        
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>✅ Setup Complete!</h4>";
        echo "<p>Activity logs table has been created successfully. The log_activity function will now use database logging instead of file logging.</p>";
        echo "</div>";
        
    } else {
        echo "<p>❌ Database connection failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='test-logout.php'>→ Test logout functionality</a></p>";
echo "<p><a href='index.php'>→ Go to homepage</a></p>";
?>
