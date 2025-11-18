<?php
require_once('../parts/db_config1.php');

// Fetch orders
$sql = "
SELECT o.id, o.full_name, o.created_at, 
       SUM(oi.quantity * oi.price) AS total_price
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id
ORDER BY o.id DESC
";
$orders = $pdo->query($sql)->fetchAll();

// Total revenue
$total = $pdo->query("SELECT SUM(quantity * price) FROM order_items")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Orders || SNADAI</title>
    <link rel="icon" href="../parts/assets/favicon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* =========================
           Global Styles
        ========================= */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f4f6f8;
            color: #222;
            padding: 20px 40px;
        }
        h1, h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #222;
            text-align: center;
        }

        /* =========================
           Tables (Orders)
        ========================= */
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }

        .orders-table th, .orders-table td {
            padding: 14px 12px;
            text-align: center;
        }

        .orders-table th {
            background: #C89B3C;
            color: #fff;
            font-weight: 600;
        }

        .orders-table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .orders-table tr:hover {
            background: #ffeeb3;
        }

        /* Total Revenue Card */
        .total-revenue {
            text-align: center;
            font-size: 1.5em;
            font-weight: 700;
            background: #fff;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            display: inline-block;
            margin-top: 20px;
            color: #C89B3C;
        }

        /* Navigation Buttons */
        .nav {
            text-align: center;
            margin-bottom: 40px;
        }

        .nav a {
            display: inline-block;
            margin: 8px 12px;
            padding: 12px 36px;
            background: #C89B3C;
            color: #fff;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .nav a:hover {
            background: #a07a2c;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .orders-table th, .orders-table td {
                padding: 10px 8px;
                font-size: 0.95em;
            }
            .nav a {
                padding: 10px 20px;
                margin: 6px;
                font-size: 0.95em;
            }
        }
    </style>
</head>
<body>

    <h1>💰 Sales Orders</h1>

    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="users.php">👤 Users</a>
        <a href="artworks.php">🖼️ Artworks</a>
    </div>

    <table class="orders-table">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total Price</th>
            <th>Date</th>
        </tr>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= htmlspecialchars($o['id']) ?></td>
            <td><?= htmlspecialchars($o['full_name']) ?></td>
            <td>$<?= number_format($o['total_price'], 2) ?></td>
            <td><?= htmlspecialchars($o['created_at'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total-revenue">
        Total Revenue: $<?= number_format($total, 2) ?>
    </div>
    

</body>
</html>
