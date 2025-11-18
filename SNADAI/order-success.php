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

// Clear cart (once, no redirect)
unset($_SESSION['cart']);

$head_title = "Order Successful || SNADAI";
require_once('parts/layout/top-layout.php');
require_once('parts/header/header4.php');
?>

<div style="max-width:800px;margin:60px auto;padding:40px;background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);font-family:Arial, sans-serif;">
    <!-- Header -->
    <div style="text-align:center;margin-bottom:30px;">
        <h1 style="color:#222869;margin:0;font-size:2.2em;">Thank You for Your Order!</h1>
        <p style="color:#666;font-size:1.1em;margin-top:10px;">Your order has been placed successfully 🎉</p>
    </div>

    <!-- Customer & Shipping Info -->
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;margin-bottom:25px;">
        <div>
            <h3 style="margin:0 0 8px;color:#222;">Customer</h3>
            <p style="margin:0;color:#555;font-size:0.95em;">
                <?= htmlspecialchars($order['full_name']); ?><br>
            
                <?= htmlspecialchars($order['phone']); ?>
            </p>
        </div>
        <div>
            <h3 style="margin:0 0 8px;color:#222;">Shipping Address</h3>
            <p style="margin:0;color:#555;font-size:0.95em;">
                <?= nl2br(htmlspecialchars($order['shipping_address'])); ?>
            </p>
        </div>
    </div>

    <!-- Order Summary Table -->
    <h3 style="margin-bottom:10px;color:#222;">Order Summary</h3>
    <table style="width:100%;border-collapse:collapse;margin-bottom:25px;">
        <thead>
            <tr style="background:#f7f7fb;color:#333;">
                <th style="padding:12px;text-align:left;border-bottom:2px solid #eaeaea;">Product</th>
                <th style="padding:12px;text-align:left;border-bottom:2px solid #eaeaea;">Artist</th>
                <th style="padding:12px;text-align:center;border-bottom:2px solid #eaeaea;">Qty</th>
                <th style="padding:12px;text-align:right;border-bottom:2px solid #eaeaea;">Price</th>
                <th style="padding:12px;text-align:right;border-bottom:2px solid #eaeaea;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="padding:12px;border-bottom:1px solid #eee;"><?= htmlspecialchars($item['product_name']); ?></td>
                <td style="padding:12px;border-bottom:1px solid #eee;"><?= htmlspecialchars($item['artist_name']); ?></td>
                <td style="padding:12px;text-align:center;border-bottom:1px solid #eee;"><?= intval($item['quantity']); ?></td>
                <td style="padding:12px;text-align:right;border-bottom:1px solid #eee;">$<?= number_format($item['price'], 2); ?></td>
                <td style="padding:12px;text-align:right;border-bottom:1px solid #eee;">$<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals -->
    <div style="text-align:right;margin-bottom:25px;">
        <p style="margin:5px 0;font-size:1.1em;color:#555;">Subtotal: <strong>$<?= number_format($order['total'], 2); ?></strong></p>
        <p style="margin:5px 0;font-size:1.1em;color:#555;">Shipping: <strong>Free</strong></p>
        <p style="margin:10px 0;font-size:1.3em;font-weight:bold;color:#222;">Grand Total: $<?= number_format($order['total'], 2); ?></p>
    </div>

    <!-- Footer Buttons -->
    <div style="text-align:center;margin-top:20px;">
        <a href="index.php" style="display:inline-block;background:#222869;color:#fff;padding:12px 24px;border-radius:8px;font-weight:600;text-decoration:none;margin-right:10px;">
            Continue Shopping
        </a>
        <a href="print-receipt.php?order_id=<?= $order_id; ?>" target="_blank" style="display:inline-block;background:#f1f1f5;color:#222869;padding:12px 24px;border-radius:8px;font-weight:600;text-decoration:none;">
            Print Receipt
        </a>
    </div>
</div>
```


<?php
require_once('parts/footer/footer.php');
require_once('parts/layout/bottom-layout.php');
?>
