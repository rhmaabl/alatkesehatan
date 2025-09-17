<?php
// Test checkout process
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Simulate logged in user
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Test Checkout Process</h2>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = sanitize_input($_POST['shipping_address']);
    $payment_method = sanitize_input($_POST['payment_method']);
    $notes = sanitize_input($_POST['notes']);
    
    echo "<p>Processing checkout with:</p>";
    echo "<ul>";
    echo "<li>Shipping Address: " . htmlspecialchars($shipping_address) . "</li>";
    echo "<li>Payment Method: " . htmlspecialchars($payment_method) . "</li>";
    echo "<li>Notes: " . htmlspecialchars($notes) . "</li>";
    echo "</ul>";
    
    try {
        $db->beginTransaction();
        
        // Get cart items
        $query = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = 1";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($cart_items)) {
            throw new Exception("Cart is empty");
        }
        
        // Calculate total
        $subtotal = 0;
        foreach ($cart_items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shipping = $subtotal >= 500000 ? 0 : 25000;
        $total = $subtotal + $shipping;
        
        echo "<p>Total: " . format_rupiah($total) . "</p>";
        
        // Create order
        $query = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, status) 
                  VALUES (:user_id, :total_amount, :shipping_address, :payment_method, 'pending')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->bindParam(':total_amount', $total);
        $stmt->bindParam(':shipping_address', $shipping_address);
        $stmt->bindParam(':payment_method', $payment_method);
        $stmt->execute();
        
        $order_id = $db->lastInsertId();
        echo "<p>✅ Order created with ID: $order_id</p>";
        
        // Add order items
        foreach ($cart_items as $item) {
            $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':order_id', $order_id);
            $stmt->bindParam(':product_id', $item['product_id']);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':price', $item['price']);
            $stmt->execute();
            
            // Update product stock
            $query = "UPDATE products SET stock = stock - :quantity WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':id', $item['product_id']);
            $stmt->execute();
        }
        
        echo "<p>✅ Order items added</p>";
        
        // Clear cart
        $query = "DELETE FROM cart WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        
        echo "<p>✅ Cart cleared</p>";
        
        // Update cart count
        update_cart_count($_SESSION['user_id'], $db);
        
        // Log activity
        log_activity($_SESSION['user_id'], "Test order created: #$order_id", $db);
        
        $db->commit();
        
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>✅ Checkout Successful!</h4>";
        echo "<p>Order ID: $order_id</p>";
        echo "<p>Total: " . format_rupiah($total) . "</p>";
        echo "</div>";
        
        // Send confirmation email (simulated)
        try {
            send_email('test@example.com', 'Konfirmasi Pesanan', "Pesanan Anda #$order_id telah berhasil dibuat.");
            echo "<p>✅ Email confirmation sent</p>";
        } catch (Exception $e) {
            echo "<p>⚠️ Email sending failed: " . $e->getMessage() . "</p>";
        }
        
    } catch (Exception $e) {
        $db->rollBack();
        echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h4>❌ Checkout Failed</h4>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>No POST data received</p>";
}

echo "<hr>";
echo "<p><a href='test-checkout.php'>← Back to Test</a></p>";
echo "<p><a href='checkout.php'>→ Go to Real Checkout</a></p>";
echo "<p><a href='index.php'>→ Go to Homepage</a></p>";
?>
