<?php
// Cleanup test files after fixing errors

$test_files = [
    'test-connection.php',
    'test-login.php', 
    'test-all-functions.php',
    'database-status.php',
    'verify-setup.php',
    'install.php',
    'cleanup.php',
    'cleanup-tests.php'
];

echo "<h2>Cleanup Test Files</h2>";
echo "<p>Removing test files after successful error resolution...</p>";

$removed = 0;
$failed = 0;

foreach ($test_files as $file) {
    if (file_exists($file)) {
        if (unlink($file)) {
            echo "<p style='color: green;'>✅ Removed: $file</p>";
            $removed++;
        } else {
            echo "<p style='color: red;'>❌ Failed to remove: $file</p>";
            $failed++;
        }
    } else {
        echo "<p style='color: gray;'>⚠️ Not found: $file</p>";
    }
}

echo "<hr>";
echo "<h3>Cleanup Summary:</h3>";
echo "<p><strong>Files removed:</strong> $removed</p>";
echo "<p><strong>Files failed:</strong> $failed</p>";

if ($failed == 0) {
    echo "<p style='color: green; font-weight: bold;'>🎉 All test files cleaned up successfully!</p>";
} else {
    echo "<p style='color: orange; font-weight: bold;'>⚠️ Some files could not be removed. You may need to delete them manually.</p>";
}

echo "<hr>";
echo "<p><strong>Your e-commerce website is now ready to use!</strong></p>";
echo "<div style='margin: 20px 0;'>";
echo "<a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>🏠 Go to Website</a>";
echo "<a href='admin/' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>⚙️ Admin Panel</a>";
echo "</div>";

echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
echo "<h4>Default Login Credentials:</h4>";
echo "<p><strong>Username:</strong> admin</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "</div>";
?>
