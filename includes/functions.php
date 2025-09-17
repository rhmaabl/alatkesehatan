<?php
// Fungsi-fungsi helper untuk aplikasi

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function format_rupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function get_cart_count($user_id, $db) {
    $query = "SELECT COUNT(*) as count FROM cart WHERE user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

function update_cart_count($user_id, $db) {
    $_SESSION['cart_count'] = get_cart_count($user_id, $db);
}

function generate_order_number() {
    return 'ORD' . date('Ymd') . rand(1000, 9999);
}

function send_email($to, $subject, $message) {
    // Implementasi pengiriman email
    // Untuk demo, kita hanya log ke file
    $log = date('Y-m-d H:i:s') . " - Email to: $to, Subject: $subject\n";
    file_put_contents('logs/email.log', $log, FILE_APPEND);
    return true;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone($phone) {
    return preg_match('/^[0-9+\-\s()]+$/', $phone);
}

function upload_image($file, $upload_dir = 'assets/images/') {
    if (!isset($file['error']) || is_array($file['error'])) {
        return false;
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return false;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return false;
        default:
            return false;
    }

    if ($file['size'] > 5000000) { // 5MB limit
        return false;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mime_type, $allowed_types)) {
        return false;
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $upload_dir . $filename;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }

    return false;
}

function delete_image($filename, $upload_dir = 'assets/images/') {
    $filepath = $upload_dir . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

function product_image_src($image) {
    if (empty($image)) {
        return 'assets/images/products/default.jpg';
    }
    // If full URL
    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }
    // If already prefixed with assets/
    if (strpos($image, 'assets/') === 0) {
        return $image;
    }
    // Otherwise treat as filename only
    return 'assets/images/products/' . ltrim($image, '/');
}

function product_image_src_admin($image) {
    $src = product_image_src($image);
    if (preg_match('#^https?://#i', $src)) {
        return $src;
    }
    return '../' . ltrim($src, '/');
}

function get_pagination($current_page, $total_pages, $base_url) {
    $pagination = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($current_page > 1) {
        $pagination .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . ($current_page - 1) . '">Previous</a></li>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i == $current_page) ? 'active' : '';
        $pagination .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $base_url . '?page=' . $i . '">' . $i . '</a></li>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $pagination .= '<li class="page-item"><a class="page-link" href="' . $base_url . '?page=' . ($current_page + 1) . '">Next</a></li>';
    }
    
    $pagination .= '</ul></nav>';
    return $pagination;
}

function log_activity($user_id, $activity, $db) {
    try {
        // Try to log to database first
        $query = "INSERT INTO activity_logs (user_id, activity, created_at) VALUES (:user_id, :activity, NOW())";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':activity', $activity);
        $stmt->execute();
    } catch (PDOException $e) {
        // If table doesn't exist, log to file instead
        $log_entry = date('Y-m-d H:i:s') . " - User ID: $user_id, Activity: $activity\n";
        file_put_contents('logs/activity.log', $log_entry, FILE_APPEND | LOCK_EX);
    }
}

function get_user_orders($user_id, $db) {
    $query = "SELECT o.*, COUNT(oi.id) as item_count 
              FROM orders o 
              LEFT JOIN order_items oi ON o.id = oi.order_id 
              WHERE o.user_id = :user_id 
              GROUP BY o.id 
              ORDER BY o.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_order_items($order_id, $db) {
    $query = "SELECT oi.*, p.name as product_name, p.image 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.id 
              WHERE oi.order_id = :order_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':order_id', $order_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
