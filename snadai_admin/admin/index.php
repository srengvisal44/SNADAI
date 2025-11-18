<?php
require_once('../parts/db_config1.php'); // DB connection

// --- Count total users ---
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// --- Count total artworks ---
$artworkCount = $pdo->query("SELECT COUNT(*) FROM artworkdetails")->fetchColumn();

// --- Count pending artworks ---
$pendingCount = $pdo->query("SELECT COUNT(*) FROM artworkdetails WHERE status='pending'")->fetchColumn();

// --- Calculate total sales safely ---
try {
    $totalSalesQuery = $pdo->query("SELECT SUM(oi.quantity * oi.price) 
                                    FROM orders o 
                                    JOIN order_items oi ON o.id = oi.order_id");
    $totalSales = $totalSalesQuery->fetchColumn();
    if ($totalSales === false || $totalSales === null) $totalSales = 0;
} catch (PDOException $e) {
    $totalSales = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard || SNADAI</title>
    <link rel="icon" href="../parts/assets/favicon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f4f6f8;
            font-family: 'Poppins', sans-serif;
            color: #222;
            padding: 40px;
            margin: 0;
        }

        h1 {
            text-align: center;
            font-size: 2.5em;
            font-weight: 800;
            margin-bottom: 50px;
            color: #222;
        }

        .dashboard-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: center;
            max-width: 1600px;
            margin: 0 auto 40px auto;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px #eee;
            padding: 32px 24px;
            width: 250px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: default;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .card h3 {
            font-size: 1.3em;
            font-weight: 700;
            margin-bottom: 18px;
            color: #222;
        }

        .card p {
            font-size: 2em;
            font-weight: 700;
            color: #C89B3C;
        }

        /* Pending artworks clickable card */
        .card-clickable {
            cursor: pointer;
            background: #fff8e1;
        }

        .nav {
            text-align: center;
            margin-top: 20px;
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

        .grant-btn {
            display: block;
            text-align: center;
            margin: 40px auto 0 auto;
            padding: 12px 36px;
            background: #222869;
            color: #fff;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            width: fit-content;
            transition: background 0.3s ease;
        }

        .grant-btn:hover { background: #000; }

        @media (max-width: 900px) {
            .dashboard-cards { flex-direction: column; align-items: center; }
            .card { width: 80%; }
        }
    </style>
</head>
<body>

    <h1>🎨 SNADAI Admin Dashboard</h1>

    <div class="dashboard-cards" >
        <div class="card">
            <h3>All Users</h3>
            <p><?= $userCount ?></p>
        </div>

        <div class="card">
            <h3>Total Artworks</h3>
            <p><?= $artworkCount ?></p>
        </div>

        <div class="card card-clickable" onclick="window.location.href='approve-artworks.php'">
            <h3>Pending Artworks</h3>
            <p><?= $pendingCount ?></p>
        </div>

        <div class="card">
            <h3>Total Sales</h3>
            <p>$<?= number_format($totalSales,2) ?></p>
        </div>
    </div>

    <div class="nav">
        <a href="users.php">👤 View Users</a>
        <a href="artworks.php">🖼️ View Artworks</a>
        <a href="sales.php">💰 View Orders</a>
    </div>



</body>
</html>
