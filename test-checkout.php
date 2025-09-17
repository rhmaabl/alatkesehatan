<?php
// Test checkout functionality
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Simulate logged in user
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

$database = new Database();
$db = $database->getConnection();

// Add a test product to cart
$query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (1, 1, 1) ON DUPLICATE KEY UPDATE quantity = quantity + 1";
$stmt = $db->prepare($query);
$stmt->execute();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Checkout - Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h2>Test Checkout Functionality</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Test Checkout Process</h5>
                    </div>
                    <div class="card-body">
                        <p>Testing checkout process with sample data...</p>
                        
                        <form method="POST" action="test-checkout-process.php">
                            <div class="mb-3">
                                <label for="shipping_address" class="form-label">Alamat Pengiriman</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required>Jl. Test No. 123, Jakarta</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" checked>
                                    <label class="form-check-label" for="bank_transfer">Transfer Bank</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                                    <label class="form-check-label" for="cod">Cash on Delivery</label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="notes" class="form-label">Catatan</label>
                                <textarea class="form-control" id="notes" name="notes" rows="2">Test order</textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-2"></i>Test Checkout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Checkout Status</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Check cart items
                        $query = "SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = 1";
                        $stmt = $db->prepare($query);
                        $stmt->execute();
                        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (empty($cart_items)) {
                            echo "<p class='text-muted'>Keranjang kosong</p>";
                        } else {
                            echo "<h6>Item dalam keranjang:</h6>";
                            foreach ($cart_items as $item) {
                                echo "<p>- " . htmlspecialchars($item['name']) . " (Qty: " . $item['quantity'] . ")</p>";
                            }
                        }
                        
                        // Check recent orders
                        $query = "SELECT * FROM orders WHERE user_id = 1 ORDER BY created_at DESC LIMIT 3";
                        $stmt = $db->prepare($query);
                        $stmt->execute();
                        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if (!empty($orders)) {
                            echo "<hr><h6>Pesanan terbaru:</h6>";
                            foreach ($orders as $order) {
                                echo "<p>- Order #" . $order['id'] . " - " . format_rupiah($order['total_amount']) . " (" . $order['status'] . ")</p>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="checkout.php" class="btn btn-success">
                <i class="fas fa-shopping-cart"></i> Go to Checkout Page
            </a>
            <a href="cart.php" class="btn btn-info">
                <i class="fas fa-shopping-bag"></i> Go to Cart
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Go to Homepage
            </a>
        </div>
    </div>
</body>
</html>
