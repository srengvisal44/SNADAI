<?php
require_once('../parts/db_config1.php');
$artworks = $pdo->query("SELECT * FROM artworkdetails")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Artworks || SNADAI</title>
    <link rel="icon" href="../parts/assets/favicon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* =========================
           Global Styles
        ========================= */
        body {
            margin: 0;
            padding: 40px;
            font-family: 'Poppins', sans-serif;
            background: #f4f6f8;
            color: #222;
        }

        h1 {
            text-align: center;
            font-weight: 700;
            font-size: 2.5em;
            margin-bottom: 40px;
        }

        /* =========================
           Navigation
        ========================= */
        .nav {
            text-align: center;
            margin-bottom: 30px;
        }

        .nav a {
            display: inline-block;
            margin: 6px 12px;
            padding: 10px 30px;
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

        /* =========================
           Artworks Table
        ========================= */
        table {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto 40px auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        th, td {
            padding: 16px 12px;
            text-align: center;
        }

        th {
            background: #C89B3C;
            color: #fff;
            font-weight: 700;
            font-size: 1em;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #ffeeb3;
            transform: scale(1.02);
            transition: transform 0.2s ease;
        }

        td {
            font-size: 1em;
            color: #222;
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 20px;
                background: #fff;
                box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                border-radius: 8px;
                padding: 12px;
                transition: transform 0.2s ease;
            }

            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 16px;
                width: 45%;
                text-align: left;
                font-weight: 600;
                color: #555;
            }

            tr:hover {
                transform: scale(1.01);
            }
        }
    </style>
</head>
<body>

    <h1>🖼️ All Artworks</h1>

    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="users.php">👤 Users</a>
        <a href="sales.php">💰 Orders</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Artist</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($artworks as $art): ?>
            <tr>
                <td data-label="ID"><?= $art['DetailID'] ?></td>
                <td data-label="Title"><?= htmlspecialchars($art['Title'] ?? '') ?></td>
                <td data-label="Artist"><?= htmlspecialchars($art['ArtistName'] ?? '') ?></td>
                <td data-label="Price">$<?= number_format($art['Price'] ?? 0, 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
