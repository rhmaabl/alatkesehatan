<?php
// Database Status Checker
require_once 'config/database.php';

header('Content-Type: application/json');

$status = [
    'database_connection' => false,
    'tables' => [],
    'data_counts' => [],
    'errors' => []
];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        $status['database_connection'] = true;
        
        // Check tables
        $tables = ['users', 'categories', 'products', 'cart', 'orders', 'order_items'];
        foreach ($tables as $table) {
            try {
                $query = "SELECT COUNT(*) as count FROM $table";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $status['data_counts'][$table] = $result['count'];
                $status['tables'][$table] = 'exists';
            } catch (Exception $e) {
                $status['tables'][$table] = 'missing';
                $status['errors'][] = "Table $table: " . $e->getMessage();
            }
        }
        
        // Check admin user
        try {
            $query = "SELECT username, role FROM users WHERE role = 'admin' LIMIT 1";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            $status['admin_user'] = $admin ? $admin['username'] : 'not_found';
        } catch (Exception $e) {
            $status['errors'][] = "Admin check: " . $e->getMessage();
        }
        
    } else {
        $status['errors'][] = "Failed to establish database connection";
    }
    
} catch (Exception $e) {
    $status['errors'][] = $e->getMessage();
}

// Add timestamp
$status['timestamp'] = date('Y-m-d H:i:s');
$status['php_version'] = PHP_VERSION;
$status['pdo_available'] = extension_loaded('pdo_mysql');

echo json_encode($status, JSON_PRETTY_PRINT);
?>
