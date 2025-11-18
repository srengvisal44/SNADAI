<?php
session_start();
require_once('parts/db_config1.php'); // $pdo

// Get order ID from URL
$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    echo "Order ID not specified.";
    exit;
}

// Fetch order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "Order not found.";
    exit;
}

// Fetch order items
$stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmtItems->execute([$order_id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - Order #<?= htmlspecialchars($order_id); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f9f9f9;
        }

        .receipt-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: relative;
        }

        /* Header */
        .header {
            position: relative; /* needed for absolute logo */
            margin-bottom: 30px;
        }

        .header .info {
            padding-right: 200px; /* space for the logo */
        }

        .header .info h1 {
            margin: 0 0 10px 0;
            color: #222869;
        }

        .header .info p {
            margin: 5px 0;
            color: #555;
            font-size: 0.95em;
        }

        /* Logo on top-right */
        .header .logo-container {
            position: absolute;
            top: 0;
            right: 0;
            width: 180px; /* adjust as needed */
            text-align: right;
            margin-bottom: 30px;
        }

        .header .logo-container img {
            max-width: 150px;
            height: auto;
            display: block;
            margin-bottom: 20px;
        }

        .header .company-details {
            font-size: 0.9em;
            color: #555;
            text-align: right;
        }

        h3 {
            margin: 20px 0 10px 0;
            color: #222869;
        }

        p {
            margin: 5px 0;
            color: #555;
            font-size: 0.95em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f7f7fb;
            color: #333;
            text-align: left;
        }

        .totals {
            text-align: right;
            margin-top: 10px;
        }

        .totals p {
            font-size: 1.1em;
            margin: 5px 0;
        }

        .grand-total {
            font-size: 1.3em;
            font-weight: bold;
            color: #222;
        }

        .print-btn {
            display: inline-block;
            background: #222869;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            margin-top: 20px;
        }

        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="header">
            <div class="info">
                <h1>Receipt</h1>
                <p>Order ID: <strong><?= htmlspecialchars($order_id); ?></strong></p>
                <p>Order Date: <strong><?= date('d M Y, H:i', strtotime($order['created_at'])); ?></strong></p>
            </div>
            <div class="logo-container">
                <img src="assets/img/logo/snadailogo.png" alt="SNADAI Logo">
                <div class="company-details">
                    <p>From SNADAI Group</p>
                    <p>79 Kampuchea Krom Blvd (128), Phnom Penh 12251</p>
                    <p>Phone: +855 12 345 678</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <h3>Customer Info</h3>
        <p><?= htmlspecialchars($order['full_name']); ?></p>
        <p><?= htmlspecialchars($order['phone']); ?></p>

        <!-- Shipping Address -->
        <h3>Shipping Address</h3>
        <p><?= nl2br(htmlspecialchars($order['shipping_address'])); ?></p>

        <!-- Order Details -->
        <h3>Order Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Artist</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']); ?></td>
                    <td><?= htmlspecialchars($item['artist_name']); ?></td>
                    <td><?= intval($item['quantity']); ?></td>
                    <td>$<?= number_format($item['price'], 2); ?></td>
                    <td>$<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <p>Subtotal: <strong>$<?= number_format($order['total'], 2); ?></strong></p>
            <p>Shipping: <strong>Free</strong></p>
            <p class="grand-total">Grand Total: $<?= number_format($order['total'], 2); ?></p>
        </div>

        <!-- Print Button -->
        <a href="javascript:window.print()" class="print-btn">Print Receipt</a>
    </div>
</body>
</html>
