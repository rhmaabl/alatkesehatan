<?php
// Test koneksi database
require_once 'config/database.php';

echo "<h2>Test Koneksi Database</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p style='color: green;'>✅ Koneksi database berhasil!</p>";
        
        // Test query
        $query = "SELECT COUNT(*) as total FROM products";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>📊 Total produk dalam database: <strong>" . $result['total'] . "</strong></p>";
        
        // Test query categories
        $query = "SELECT COUNT(*) as total FROM categories";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>📂 Total kategori dalam database: <strong>" . $result['total'] . "</strong></p>";
        
        // Test query users
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>👥 Total pengguna dalam database: <strong>" . $result['total'] . "</strong></p>";
        
        // Show sample products
        $query = "SELECT name, price FROM products LIMIT 3";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Sample Produk:</h3>";
        echo "<ul>";
        foreach ($products as $product) {
            echo "<li>" . htmlspecialchars($product['name']) . " - Rp " . number_format($product['price'], 0, ',', '.') . "</li>";
        }
        echo "</ul>";
        
        echo "<p style='color: green; font-weight: bold;'>🎉 Database siap digunakan!</p>";
        echo "<p><a href='index.php'>→ Klik di sini untuk membuka website</a></p>";
        
    } else {
        echo "<p style='color: red;'>❌ Koneksi database gagal!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
