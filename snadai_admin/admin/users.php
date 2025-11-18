<?php
require_once('../parts/db_config1.php');

// Fetch all users
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

// Handle granting upload permission
if (isset($_GET['grant']) && is_numeric($_GET['grant'])) {
    $stmt = $pdo->prepare("UPDATE users SET can_upload = 1 WHERE id = ?");
    $stmt->execute([$_GET['grant']]);
    header("Location: users.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List || SNADAI</title>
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

        h1 {
            text-align: center;
            font-weight: 700;
            margin-bottom: 40px;
            color: #222;
        }

        /* =========================
           Users Table
        ========================= */
        .users-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }

        .users-table th, .users-table td {
            padding: 14px 12px;
            text-align: center;
        }

        .users-table th {
            background: #C89B3C;
            color: #fff;
            font-weight: 600;
        }

        .users-table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .users-table tr:hover {
            background: #ffeeb3;
        }

        /* Grant Button */
        .grant-btn {
            background: #22a422;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 6px 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .grant-btn:hover {
            background: #1b7a1b;
            transform: translateY(-2px);
        }

        /* Navigation Buttons */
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

        /* Responsive */
        @media (max-width: 900px) {
            .users-table th, .users-table td {
                padding: 10px 8px;
                font-size: 0.95em;
            }
            .nav a {
                padding: 8px 20px;
                margin: 4px;
                font-size: 0.95em;
            }
        }
    </style>
</head>
<body>

    <h1>👤 Registered Users</h1>

    <div class="nav">
        <a href="index.php">🏠 Home</a>        
        <a href="artworks.php">🖼️ Artworks</a>
        <a href="sales.php">💰 Orders</a>
    </div>

    <table class="users-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
           
        </tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['username'] ?? '') ?></td>
            <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
        
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
