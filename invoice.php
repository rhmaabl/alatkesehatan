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

// Get order and user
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
$query = "SELECT oi.*, p.name as product_name 
          FROM order_items oi 
          JOIN products p ON oi.product_id = p.id 
          WHERE oi.order_id = :order_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':order_id', $order_id);
$stmt->execute();
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$invoice_number = 'INV' . date('Ymd', strtotime($order['created_at'])) . str_pad($order['id'], 6, '0', STR_PAD_LEFT);
$company_name = 'Alat Kesehatan';
$company_address = 'Jl. Kesehatan No. 10, Jakarta';
$company_phone = '+62 812-0000-0000';
$company_email = 'support@alatkesehatan.com';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= htmlspecialchars($invoice_number) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                border: none;
                box-shadow: none;
            }
        }

        .invoice-header h1 {
            font-size: 1.75rem;
            margin-bottom: 0;
        }

        .invoice-meta span {
            display: block;
        }

        .table> :not(caption)>*>* {
            padding: .75rem;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="orders.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-primary" href="invoice-pdf.php?id=<?= $order_id ?>" target="_blank">
                    <i class="fas fa-file-pdf me-2"></i>Download PDF
                </a>
                <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print me-2"></i>Cetak</button>
                <a class="btn btn-outline-primary" href="order-success.php?id=<?= $order_id ?>"><i class="fas fa-receipt me-2"></i>Detail Pesanan</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <div class="row align-items-start mb-4 invoice-header">
                    <div class="col-md-6">
                        <h1><i class="fas fa-heartbeat text-primary me-2"></i><?= htmlspecialchars($company_name) ?></h1>
                        <small class="text-muted">Toko Alat Kesehatan Terpercaya</small>
                        <div class="mt-3 small text-muted">
                            <div><?= htmlspecialchars($company_address) ?></div>
                            <div>Telp: <?= htmlspecialchars($company_phone) ?> • Email: <?= htmlspecialchars($company_email) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end invoice-meta">
                        <h4 class="mb-1">Invoice</h4>
                        <span class="text-muted">Nomor: <strong><?= htmlspecialchars($invoice_number) ?></strong></span>
                        <span class="text-muted">Tanggal: <?= date('d F Y H:i', strtotime($order['created_at'])) ?></span>
                        <span class="text-muted">Status: <span class="badge bg-<?= $order['status'] == 'delivered' ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'info') ?>"><?= ucfirst($order['status']) ?></span></span>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted">Ditagihkan Kepada</h6>
                        <div class="border rounded p-3">
                            <div><strong><?= htmlspecialchars($order['full_name']) ?></strong></div>
                            <div class="small text-muted">Email: <?= htmlspecialchars($order['email']) ?></div>
                            <?php if (!empty($order['phone'])): ?>
                                <div class="small text-muted">Telepon: <?= htmlspecialchars($order['phone']) ?></div>
                            <?php endif; ?>
                            <div class="small mt-2">Alamat Pengiriman:</div>
                            <div class="small text-muted"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted">Ringkasan</h6>
                        <div class="border rounded p-3">
                            <div class="d-flex justify-content-between"><span>Metode Pembayaran</span><strong><?= $order['payment_method'] == 'bank_transfer' ? 'Transfer Bank' : 'COD' ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Nomor Pesanan</span><strong>#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Tanggal</span><strong><?= date('d/m/Y', strtotime($order['created_at'])) ?></strong></div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50%">Produk</th>
                                <th class="text-center" style="width: 10%">Qty</th>
                                <th class="text-end" style="width: 20%">Harga</th>
                                <th class="text-end" style="width: 20%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $subtotal = 0;
                            foreach ($order_items as $item): $row_total = $item['price'] * $item['quantity'];
                                $subtotal += $row_total; ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td class="text-center"><?= (int)$item['quantity'] ?></td>
                                    <td class="text-end"><?= format_rupiah($item['price']) ?></td>
                                    <td class="text-end"><?= format_rupiah($row_total) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php $shipping = ($order['total_amount'] > $subtotal) ? ($order['total_amount'] - $subtotal) : 0; ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="small text-muted">Catatan:</div>
                        <div class="small">Terima kasih telah berbelanja di <?= htmlspecialchars($company_name) ?>. Simpan invoice ini sebagai bukti pembelian.</div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><strong><?= format_rupiah($subtotal) ?></strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>Ongkos Kirim</span><strong><?= $shipping == 0 ? 'Gratis' : format_rupiah($shipping) ?></strong></div>
                            <hr>
                            <div class="d-flex justify-content-between"><span>Total</span><strong class="text-primary"><?= format_rupiah($order['total_amount']) ?></strong></div>
                        </div>
                    </div>
                </div>

                <div class="text-center text-muted mt-4 small">
                    <i class="fas fa-lock me-1"></i>Invoice ini dibuat secara otomatis dan sah tanpa tanda tangan.
                </div>
            </div>
        </div>
    </div>
</body>

</html>