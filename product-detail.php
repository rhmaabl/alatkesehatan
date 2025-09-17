<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    redirect('products.php');
}

// Get product details
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = :id AND p.status = 'active'";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $product_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    redirect('products.php');
}

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Get related products
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.category_id = :category_id AND p.id != :id AND p.status = 'active' 
          ORDER BY p.created_at DESC 
          LIMIT 4";
$stmt = $db->prepare($query);
$stmt->bindParam(':category_id', $product['category_id']);
$stmt->bindParam(':id', $product_id);
$stmt->execute();
$related_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $product['name'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> - Alat Kesehatan</title>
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            Kategori
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="products.php">Semua Kategori</a></li>
                            <li><a class="dropdown-item" href="products.php?category=<?= $product['category_id'] ?>"><?= htmlspecialchars($product['category_name']) ?></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Semua Produk</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">
                                <i class="fas fa-shopping-cart"></i> Keranjang
                                <?php if(isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                                    <span class="badge bg-danger"><?= $_SESSION['cart_count'] ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profil</a></li>
                                <li><a class="dropdown-item" href="orders.php">Pesanan</a></li>
                                <?php if($_SESSION['role'] == 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="admin/">Admin Panel</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary" href="register.php">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="bg-light py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="products.php">Produk</a></li>
                    <li class="breadcrumb-item"><a href="products.php?category=<?= $product['category_id'] ?>"><?= htmlspecialchars($product['category_name']) ?></a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container py-4">
        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 mb-4">
                <div class="product-gallery">
                    <img src="<?= product_image_src($product['image'] ?? '') ?>" 
                         class="img-fluid rounded product-image" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="cursor: pointer;">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <h1 class="h3 mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <div class="mb-3">
                        <span class="badge bg-primary"><?= htmlspecialchars($product['category_name']) ?></span>
                    </div>
                    
                    <div class="price-display mb-4">
                        <?= format_rupiah($product['price']) ?>
                    </div>
                    
                    <div class="mb-4">
                        <h6>Deskripsi Produk:</h6>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>
                    
                    <div class="mb-4">
                        <div class="row">
                            <div class="col-sm-6">
                                <strong>Stok:</strong>
                                <span class="stock-info <?= $product['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $product['stock'] > 0 ? $product['stock'] . ' tersedia' : 'Stok habis' ?>
                                </span>
                            </div>
                            <div class="col-sm-6">
                                <strong>SKU:</strong>
                                <span class="text-muted">#<?= str_pad($product['id'], 6, '0', STR_PAD_LEFT) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($product['stock'] > 0): ?>
                    <div class="mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="quantity" class="form-label">Jumlah:</label>
                                <div class="input-group quantity-control">
                                    <button class="btn btn-outline-secondary quantity-minus" type="button">-</button>
                                    <input type="number" class="form-control text-center quantity-input" 
                                           id="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                                    <button class="btn btn-outline-secondary quantity-plus" type="button">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex">
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <button class="btn btn-primary btn-lg add-to-cart" data-product-id="<?= $product['id'] ?>">
                            <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                        <button class="btn btn-outline-primary btn-lg" onclick="buyNow()">
                            <i class="fas fa-bolt me-2"></i>Beli Sekarang
                        </button>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login untuk Membeli
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Produk ini sedang tidak tersedia. Silakan hubungi customer service untuk informasi lebih lanjut.
                    </div>
                    <?php endif; ?>
                    
                    <hr class="my-4">
                    
                    <div class="row text-center">
                        <div class="col-4">
                            <i class="fas fa-shipping-fast fa-2x text-primary mb-2"></i>
                            <h6>Gratis Ongkir</h6>
                            <small class="text-muted">Min. pembelian Rp 500.000</small>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                            <h6>Garansi Resmi</h6>
                            <small class="text-muted">1 tahun garansi</small>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-headset fa-2x text-primary mb-2"></i>
                            <h6>Customer Service</h6>
                            <small class="text-muted">24/7 support</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Produk Terkait</h3>
                <div class="row">
                    <?php foreach($related_products as $related): ?>
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card product-card h-100">
                            <img src="assets/images/products/<?= $related['image'] ?: 'default.jpg' ?>" 
                                 class="card-img-top" alt="<?= htmlspecialchars($related['name']) ?>"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title"><?= htmlspecialchars($related['name']) ?></h6>
                                <p class="card-text text-muted small"><?= htmlspecialchars($related['category_name']) ?></p>
                                <div class="mt-auto">
                                    <h6 class="text-primary"><?= format_rupiah($related['price']) ?></h6>
                                    <div class="d-grid">
                                        <a href="product-detail.php?id=<?= $related['id'] ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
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
    <script>
        function buyNow() {
            const quantity = document.getElementById('quantity').value;
            window.location.href = `checkout.php?product_id=<?= $product['id'] ?>&quantity=${quantity}`;
        }
    </script>
</body>
</html>
