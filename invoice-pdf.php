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

// Fetch order & items (reuse logic from invoice.php)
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

// Build HTML
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; color: #333; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        .title { font-size: 22px; font-weight: bold; }
        .meta { text-align: right; }
        .meta div { margin-bottom: 4px; }
        .box { border: 1px solid #ddd; border-radius: 8px; padding: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 8px; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; text-align: left; }
        .right { text-align: right; }
        .small { color: #666; font-size: 11px; }
        .totals { margin-top: 8px; width: 40%; float: right; }
        .totals td { padding: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="title"><?= htmlspecialchars($company_name) ?></div>
            <div class="small"><?= htmlspecialchars($company_address) ?></div>
            <div class="small">Telp: <?= htmlspecialchars($company_phone) ?> • Email: <?= htmlspecialchars($company_email) ?></div>
        </div>
        <div class="meta">
            <div><strong>Invoice</strong></div>
            <div>No: <?= htmlspecialchars($invoice_number) ?></div>
            <div>Tanggal: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
            <div>Status: <?= ucfirst($order['status']) ?></div>
        </div>
    </div>

    <table>
        <tr>
            <td class="box" style="width: 50%">
                <div class="small">Ditagihkan Kepada</div>
                <div><strong><?= htmlspecialchars($order['full_name']) ?></strong></div>
                <div class="small">Email: <?= htmlspecialchars($order['email']) ?></div>
                <?php if (!empty($order['phone'])): ?>
                <div class="small">Telepon: <?= htmlspecialchars($order['phone']) ?></div>
                <?php endif; ?>
                <div class="small" style="margin-top: 6px;">Alamat Pengiriman:</div>
                <div class="small"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></div>
            </td>
            <td style="width: 50%"></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 50%">Produk</th>
                <th class="right" style="width: 10%">Qty</th>
                <th class="right" style="width: 20%">Harga</th>
                <th class="right" style="width: 20%">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $subtotal = 0; foreach ($order_items as $item): $row_total = $item['price'] * $item['quantity']; $subtotal += $row_total; ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td class="right"><?= (int)$item['quantity'] ?></td>
                <td class="right">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td class="right">Rp <?= number_format($row_total, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php $shipping = ($order['total_amount'] > $subtotal) ? ($order['total_amount'] - $subtotal) : 0; ?>
    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Ongkos Kirim</td>
            <td class="right"><?= $shipping == 0 ? 'Gratis' : 'Rp ' . number_format($shipping, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td class="right"><strong>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></strong></td>
        </tr>
    </table>

    <div style="clear: both"></div>
    <div class="small" style="margin-top: 16px;">Invoice ini dibuat otomatis dan sah tanpa tanda tangan.</div>
</body>
</html>
<?php
$html = ob_get_clean();

// Try to load Dompdf
try {
    // Attempt to include from vendor if available
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    }
    if (!class_exists('Dompdf\\Dompdf')) {
        // Fallback: show HTML with install instruction
        header('Content-Type: text/html; charset=utf-8');
        echo '<div style="font-family: Arial; padding:16px">';
        echo '<h3>Dompdf belum terpasang</h3>';
        echo '<p>Untuk mengunduh invoice sebagai PDF, pasang Dompdf:</p>';
        echo '<pre>composer require dompdf/dompdf</pre>';
        echo '<p>Setelah terpasang, akses kembali halaman ini.</p>';
        echo $html;
        echo '</div>';
        exit;
    }

    // Generate PDF
    $options = new Dompdf\Options();
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');
    $options->set('isHtml5ParserEnabled', true);

    $dompdf = new Dompdf\Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '-', 'Invoice-' . $invoice_number) . '.pdf';
    $dompdf->stream($safeName, ['Attachment' => true]);
} catch (Exception $e) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<div style="font-family: Arial; padding:16px">';
    echo '<h3>Gagal membuat PDF</h3>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo $html;
    echo '</div>';
}
