<?php
// Test login functionality
require_once 'config/database.php';

echo "<h2>Test Login Functionality</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p style='color: green;'>✅ Database connection successful</p>";
        
        // Test the login query
        $username = "admin";
        $query = "SELECT id, username, email, password, full_name, role FROM users WHERE username = :username OR email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<p style='color: green;'>✅ Login query successful</p>";
            echo "<p>Found user: " . htmlspecialchars($user['username']) . " (" . htmlspecialchars($user['email']) . ")</p>";
            echo "<p>Role: " . htmlspecialchars($user['role']) . "</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ No user found with username/email: $username</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Database connection failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>→ Test Login Page</a></p>";
echo "<p><a href='index.php'>→ Go to Homepage</a></p>";
?>
