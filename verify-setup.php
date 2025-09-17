<?php
// Verify Complete Setup
require_once 'config/database.php';
require_once 'includes/functions.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Setup - Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .status-card { border-left: 4px solid #28a745; }
        .status-card.error { border-left-color: #dc3545; }
        .status-card.warning { border-left-color: #ffc107; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><i class="fas fa-check-circle me-2"></i>Verifikasi Setup Website</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php
                        $checks = [];
                        $all_passed = true;
                        
                        // 1. Database Connection
                        try {
                            $database = new Database();
                            $db = $database->getConnection();
                            if ($db) {
                                $checks[] = ['name' => 'Koneksi Database', 'status' => 'success', 'message' => 'Database terhubung dengan baik'];
                            } else {
                                $checks[] = ['name' => 'Koneksi Database', 'status' => 'error', 'message' => 'Gagal terhubung ke database'];
                                $all_passed = false;
                            }
                        } catch (Exception $e) {
                            $checks[] = ['name' => 'Koneksi Database', 'status' => 'error', 'message' => $e->getMessage()];
                            $all_passed = false;
                        }
                        
                        // 2. Check Tables
                        if ($db) {
                            $tables = ['users', 'categories', 'products', 'cart', 'orders', 'order_items'];
                            foreach ($tables as $table) {
                                try {
                                    $query = "SELECT COUNT(*) as count FROM $table";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                    $checks[] = ['name' => "Tabel $table", 'status' => 'success', 'message' => "Ada {$result['count']} record"];
                                } catch (Exception $e) {
                                    $checks[] = ['name' => "Tabel $table", 'status' => 'error', 'message' => 'Tabel tidak ditemukan'];
                                    $all_passed = false;
                                }
                            }
                        }
                        
                        // 3. Check Admin User
                        if ($db) {
                            try {
                                $query = "SELECT username FROM users WHERE role = 'admin' LIMIT 1";
                                $stmt = $db->prepare($query);
                                $stmt->execute();
                                $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                                if ($admin) {
                                    $checks[] = ['name' => 'Admin User', 'status' => 'success', 'message' => "Admin ditemukan: {$admin['username']}"];
                                } else {
                                    $checks[] = ['name' => 'Admin User', 'status' => 'warning', 'message' => 'Admin user tidak ditemukan'];
                                }
                            } catch (Exception $e) {
                                $checks[] = ['name' => 'Admin User', 'status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
                                $all_passed = false;
                            }
                        }
                        
                        // 4. Check Sample Data
                        if ($db) {
                            try {
                                $query = "SELECT COUNT(*) as count FROM products";
                                $stmt = $db->prepare($query);
                                $stmt->execute();
                                $product_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                
                                $query = "SELECT COUNT(*) as count FROM categories";
                                $stmt = $db->prepare($query);
                                $stmt->execute();
                                $category_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                
                                if ($product_count > 0 && $category_count > 0) {
                                    $checks[] = ['name' => 'Sample Data', 'status' => 'success', 'message' => "$product_count produk, $category_count kategori"];
                                } else {
                                    $checks[] = ['name' => 'Sample Data', 'status' => 'warning', 'message' => 'Data sample belum lengkap'];
                                }
                            } catch (Exception $e) {
                                $checks[] = ['name' => 'Sample Data', 'status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
                                $all_passed = false;
                            }
                        }
                        
                        // 5. Check File Permissions
                        $directories = ['assets/images/products', 'logs'];
                        foreach ($directories as $dir) {
                            if (is_dir($dir) && is_writable($dir)) {
                                $checks[] = ['name' => "Folder $dir", 'status' => 'success', 'message' => 'Folder ada dan dapat ditulis'];
                            } else {
                                $checks[] = ['name' => "Folder $dir", 'status' => 'warning', 'message' => 'Folder tidak ada atau tidak dapat ditulis'];
                            }
                        }
                        
                        // Display Results
                        foreach ($checks as $check) {
                            $status_class = $check['status'] == 'success' ? 'success' : ($check['status'] == 'warning' ? 'warning' : 'error');
                            $icon = $check['status'] == 'success' ? 'fa-check-circle' : ($check['status'] == 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle');
                            $icon_color = $check['status'] == 'success' ? 'text-success' : ($check['status'] == 'warning' ? 'text-warning' : 'text-danger');
                            
                            echo "<div class='card status-card $status_class mb-3'>";
                            echo "<div class='card-body'>";
                            echo "<div class='d-flex align-items-center'>";
                            echo "<i class='fas $icon $icon_color me-3'></i>";
                            echo "<div>";
                            echo "<h6 class='mb-1'>" . $check['name'] . "</h6>";
                            echo "<small class='text-muted'>" . $check['message'] . "</small>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                        
                        // Final Status
                        if ($all_passed) {
                            echo "<div class='alert alert-success text-center'>";
                            echo "<h4><i class='fas fa-check-circle me-2'></i>Setup Berhasil!</h4>";
                            echo "<p class='mb-3'>Website e-commerce alat kesehatan siap digunakan.</p>";
                            echo "<div class='d-grid gap-2 d-md-flex justify-content-md-center'>";
                            echo "<a href='index.php' class='btn btn-primary btn-lg'>";
                            echo "<i class='fas fa-home me-2'></i>Buka Website";
                            echo "</a>";
                            echo "<a href='admin/' class='btn btn-outline-primary btn-lg'>";
                            echo "<i class='fas fa-cog me-2'></i>Admin Panel";
                            echo "</a>";
                            echo "</div>";
                            echo "</div>";
                        } else {
                            echo "<div class='alert alert-danger text-center'>";
                            echo "<h4><i class='fas fa-exclamation-triangle me-2'></i>Setup Belum Lengkap</h4>";
                            echo "<p>Silakan perbaiki error di atas sebelum menggunakan website.</p>";
                            echo "</div>";
                        }
                        ?>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informasi Sistem:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>PHP Version:</strong> <?= PHP_VERSION ?></li>
                                    <li><strong>Database:</strong> MySQL</li>
                                    <li><strong>PDO Available:</strong> <?= extension_loaded('pdo_mysql') ? 'Yes' : 'No' ?></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Default Login:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Username:</strong> admin</li>
                                    <li><strong>Password:</strong> admin123</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
