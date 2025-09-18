<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    redirect('orders.php');
}

$database = new Database();
$db = $database->getConnection();

// Get order details
$query = "SELECT o.*, u.full_name, u.email, u.phone 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          WHERE o.id = :order_id AND o.user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':order_id', $order_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    redirect('orders.php');
}

$order = $stmt->fetch(PDO::FETCH_ASSOC);

// Get order items
$query = "SELECT oi.*, p.name as product_name, p.image 
          FROM order_items oi 
          JOIN products p ON oi.product_id = p.id 
          WHERE oi.order_id = :order_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':order_id', $order_id);
$stmt->execute();
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="fas fa-heartbeat me-2"></i>Alat Kesehatan
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Semua Produk</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fas fa-shopping-cart"></i> Keranjang
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Profil</a></li>
                            <li><a class="dropdown-item" href="orders.php">Pesanan</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                <div class="text-center mb-5">
                    <div class="success-icon mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h1 class="h2 text-success mb-3">Pesanan Berhasil Dibuat!</h1>
                    <p class="lead text-muted">Terima kasih atas kepercayaan Anda. Pesanan Anda sedang diproses.</p>
                </div>

                <!-- Order Details -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Detail Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nomor Pesanan:</strong> #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></p>
                                <p><strong>Tanggal Pesanan:</strong> <?= date('d F Y H:i', strtotime($order['created_at'])) ?></p>
                                <p><strong>Status:</strong>
                                    <span class="badge bg-warning"><?= ucfirst($order['status']) ?></span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Total Pembayaran:</strong>
                                    <span class="h5 text-primary"><?= format_rupiah($order['total_amount']) ?></span>
                                </p>
                                <p><strong>Metode Pembayaran:</strong>
                                    <?= $order['payment_method'] == 'bank_transfer' ? 'Transfer Bank' : 'Cash on Delivery' ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Item Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($order_items as $item): ?>
                            <div class="row align-items-center mb-3">
                                <div class="col-md-2">
                                    <img src="<?= product_image_src($item['image'] ?? '') ?>"
                                        class="img-fluid rounded" alt="<?= htmlspecialchars($item['product_name']) ?>"
                                        style="height: 60px; object-fit: cover;">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-1"><?= htmlspecialchars($item['product_name']) ?></h6>
                                    <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                                </div>
                                <div class="col-md-4 text-end">
                                    <strong><?= format_rupiah($item['price'] * $item['quantity']) ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Shipping Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                        <?php if ($order['phone']): ?>
                            <p><strong>Telepon:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                        <?php endif; ?>
                        <p><strong>Alamat Pengiriman:</strong></p>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <?php if ($order['payment_method'] == 'bank_transfer'): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-university me-2"></i>Instruksi Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h6>Transfer ke rekening berikut:</h6>
                                <p class="mb-1"><strong>Bank:</strong> BCA (Bank Central Asia)</p>
                                <p class="mb-1"><strong>Nomor Rekening:</strong> 1234567890</p>
                                <p class="mb-1"><strong>Atas Nama:</strong> Alat Kesehatan Store</p>
                                <p class="mb-0"><strong>Jumlah:</strong> <?= format_rupiah($order['total_amount']) ?></p>
                            </div>
                            <p class="text-muted small">
                                <i class="fas fa-info-circle me-1"></i>
                                Setelah melakukan transfer, silakan konfirmasi pembayaran melalui WhatsApp atau email.
                            </p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Next Steps -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list-check me-2"></i>Langkah Selanjutnya</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="step-icon mb-2">
                                    <i class="fas fa-credit-card fa-2x text-primary"></i>
                                </div>
                                <h6>1. Pembayaran</h6>
                                <small class="text-muted">Lakukan pembayaran sesuai metode yang dipilih</small>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="step-icon mb-2">
                                    <i class="fas fa-box fa-2x text-primary"></i>
                                </div>
                                <h6>2. Pengemasan</h6>
                                <small class="text-muted">Pesanan akan dikemas dengan aman</small>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="step-icon mb-2">
                                    <i class="fas fa-truck fa-2x text-primary"></i>
                                </div>
                                <h6>3. Pengiriman</h6>
                                <small class="text-muted">Pesanan akan dikirim ke alamat Anda</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="orders.php" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-list me-2"></i>Lihat Semua Pesanan
                    </a>
                    <a href="products.php" class="btn btn-outline-primary btn-lg me-3">
                        <i class="fas fa-shopping-bag me-2"></i>Lanjut Belanja
                    </a>
                    <a href="invoice-pdf.php?id=<?= $order['id'] ?>" class="btn btn-outline-primary btn-lg">
                        <i class="fa-solid fa-download me-2"></i></i>Unduh Bukti Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-heartbeat me-2"></i>Alat Kesehatan</h5>
                    <p class="mb-0">Toko online alat kesehatan terpercaya dengan produk berkualitas tinggi.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 Alat Kesehatan. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>