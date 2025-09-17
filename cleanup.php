<?php
// Cleanup script - Remove test files after setup is complete

$files_to_remove = [
    'test-connection.php',
    'database-status.php',
    'verify-setup.php',
    'install.php',
    'cleanup.php'
];

echo "<h2>Cleanup Setup Files</h2>";

foreach ($files_to_remove as $file) {
    if (file_exists($file)) {
        if (unlink($file)) {
            echo "<p style='color: green;'>✅ Deleted: $file</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to delete: $file</p>";
        }
    } else {
        echo "<p style='color: gray;'>⚠️ File not found: $file</p>";
    }
}

echo "<hr>";
echo "<p><strong>Cleanup completed!</strong></p>";
echo "<p><a href='index.php'>→ Go to Website</a></p>";
?>
