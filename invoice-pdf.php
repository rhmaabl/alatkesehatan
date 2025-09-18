<?php
session_start();
require 'vendor/autoload.php';

use Dompdf\Dompdf;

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

// Ambil data order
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

// Ambil item pesanan
$query = "SELECT oi.*, p.name as product_name, p.image 
          FROM order_items oi 
          JOIN products p ON oi.product_id = p.id 
          WHERE oi.order_id = :order_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':order_id', $order_id);
$stmt->execute();
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tangkap HTML
ob_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice Pesanan #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
            background: #fff;
            /* biar kelihatan beda dari invoice */
        }

        .invoice-box {
            max-width: 750px;
            /* lebar invoice */
            margin: 30px auto;
            /* center secara horizontal */
            padding: 20px;
            background: #fff;
            /* putih supaya kontras */
            /* border: 1px solid #eee; */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }



        .header {
            border-bottom: 2px solid #007bff;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            color: #007bff;
        }

        .company {
            text-align: right;
            font-size: 12px;
        }

        .details {
            margin-bottom: 20px;
        }

        .details p {
            margin: 3px 0;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.items th {
            background: #007bff;
            color: #fff;
            text-align: left;
            padding: 8px;
            font-size: 12px;
        }

        table.items td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 12px;
        }

        .summary {
            margin-top: 20px;
            width: 100%;
        }

        .summary td {
            padding: 8px;
        }

        .summary .total {
            background: #f8f9fa;
            font-weight: bold;
            border-top: 2px solid #007bff;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            /* color: #777; */
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <!-- Header -->
        <div class="header">
            <table width="100%">
                <tr>
                    <td>
                        <h2>INVOICE</h2>
                        <p>No. Pesanan: #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></p>
                        <p>Tanggal: <?= date('d F Y H:i', strtotime($order['created_at'])) ?></p>
                    </td>
                    <td class="company">
                        <strong>Alat Kesehatan Store</strong><br>
                        Jl. Sehat No. 123<br>
                        Jakarta, Indonesia<br>
                        Email: support@alatkesehatan.com
                    </td>
                </tr>
            </table>
        </div>

        <!-- Customer & Shipping -->
        <div class="details">
            <p><strong>Pelanggan:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
            <?php if ($order['phone']): ?>
                <p><strong>Telepon:</strong> <?= htmlspecialchars($order['phone']) ?></p>
            <?php endif; ?>
            <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
        </div>

        <!-- Items -->
        <table class="items">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= format_rupiah($item['price']) ?></td>
                        <td><?= format_rupiah($item['price'] * $item['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Summary -->
        <table class="summary" align="right" width="40%">
            <tr>
                <td><strong>Metode Pembayaran:</strong></td>
                <td><?= $order['payment_method'] == 'bank_transfer' ? 'Transfer Bank' : 'Cash on Delivery' ?></td>
            </tr>
            <tr class="total">
                <td>Total</td>
                <td><?= format_rupiah($order['total_amount']) ?></td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <p>Terima kasih telah berbelanja di Alat Kesehatan Store.</p>
            <p>Invoice ini sah tanpa tanda tangan & cap.</p>
        </div>
    </div>
</body>

</html>

<?php
$html = ob_get_clean();

// Dompdf render
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("invoice_" . $order['id'] . ".pdf", ["Attachment" => 0]);
?>