<?php
// Disable error display to prevent HTML output
error_reporting(0);
ini_set('display_errors', 0);

session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Set JSON header
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Anda harus login terlebih dahulu']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$cart_id = isset($input['cart_id']) ? (int)$input['cart_id'] : 0;
$quantity = isset($input['quantity']) ? (int)$input['quantity'] : 0;

if ($cart_id <= 0 || $quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    // Check if cart item belongs to user
    $query = "SELECT c.*, p.stock FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.id = :cart_id AND c.user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':cart_id', $cart_id);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
        exit;
    }
    
    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($quantity == 0) {
        // Remove item from cart
        $query = "DELETE FROM cart WHERE id = :cart_id AND user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':cart_id', $cart_id);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
    } else {
        // Check stock availability
        if ($quantity > $cart_item['stock']) {
            echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi']);
            exit;
        }
        
        // Update quantity
        $query = "UPDATE cart SET quantity = :quantity WHERE id = :cart_id AND user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':cart_id', $cart_id);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
    }
    
    // Update cart count in session
    update_cart_count($_SESSION['user_id'], $db);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Keranjang berhasil diupdate',
        'cart_count' => $_SESSION['cart_count']
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem']);
}
?>
