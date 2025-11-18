<?php
require_once('../parts/db_config1.php');

// --- Handle approve/reject actions safely ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_id']) && is_numeric($_POST['approve_id'])) {
        $stmt = $pdo->prepare("UPDATE artworkdetails SET status='approved' WHERE DetailID=?");
        $stmt->execute([$_POST['approve_id']]);
        header("Location: approve-artworks.php");
        exit();
    }
    if (isset($_POST['reject_id']) && is_numeric($_POST['reject_id'])) {
        $stmt = $pdo->prepare("UPDATE artworkdetails SET status='rejected' WHERE DetailID=?");
        $stmt->execute([$_POST['reject_id']]);
        header("Location: approve-artworks.php");
        exit();
    }
}

// --- Fetch pending artworks ---
$pendingArts = $pdo->query("SELECT * FROM artworkdetails WHERE status='pending' ORDER BY DetailID DESC")->fetchAll();

// --- Base URL for images (adjust if needed) ---
$baseImagePath = '/uploads/';
// --- Base URL for images (adjust if needed) ---
// Note: uploaded images are stored under parts/assets/uploads in this project.
// We'll use paths relative to the admin folder so browser can load them.
$baseImagePath = '../parts/assets/uploads/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approve Artworks || SNADAI</title>
    <link rel="icon" href="../parts/assets/favicon.png" type="image/png">
        <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            padding: 20px;
            background: #f4f6f8;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #222;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        img {
            max-width: 80px;
            max-height: 80px;
            object-fit: cover;
            border-radius: 6px;
            cursor: zoom-in;
            transition: transform 0.2s ease;
        }
        img:hover {
            transform: scale(1.05);
        }
        button {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }
        .approve-btn { background: #4CAF50; color: #fff; }
        .reject-btn { background: #f44336; color: #fff; }
        .no-artworks {
            text-align:center;
            font-weight:600;
            margin-top:20px;
            color: #555;
        }
        /* Navigation */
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
        /* Zoom modal overlay */
        .zoom-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            cursor: zoom-out;
        }
        .zoom-overlay img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            box-shadow: 0 0 25px rgba(255,255,255,0.3);
            transition: transform 0.3s ease;
        }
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
    <h1>🎨 Pending Artworks</h1>

    <div class="nav">
        <a href="index.php">🏠 Home</a>
        <a href="users.php">👤 Users</a>
        <a href="artworks.php">🖼️ Artworks</a>
    </div>

    <?php if (!empty($pendingArts)): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Preview</th>
            <th>Title</th>
            <th>Artist</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach ($pendingArts as $art): ?>
            <?php 
                // Use the filename stored in the DB (if any) and look for it in parts/assets/uploads.
                $imagePath = $art['ImagePath'] ?? '';
                $uploadsFolder = __DIR__ . '/../parts/assets/uploads/'; // filesystem absolute path
                $uploadsURL = '../parts/assets/uploads/';               // browser URL relative to admin/
                $defaultImage = '../parts/assets/uploads'; // fallback (favicon exists)

                if (!empty($imagePath)) {
                    $fileName = basename($imagePath);
                    if (file_exists($uploadsFolder . $fileName)) {
                        $fullImagePath = $uploadsURL . $fileName;
                    } else {
                        // If the stored path looks like a usable relative URL, try to use it directly (best-effort)
                        $maybePath = $imagePath;
                        // Normalize relative paths that start with '/'
                        if (strpos($maybePath, '/') === 0) {
                            // make it relative to web root from admin folder
                            $maybePath = '..' . $maybePath;
                        }
                        // Use direct file if it exists on disk relative to admin
                        if (!empty($maybePath) && file_exists(__DIR__ . '/' . ltrim($maybePath, '/')) ) {
                            $fullImagePath = $maybePath;
                        } else {
                            $fullImagePath = $defaultImage;
                        }
                    }
                } else {
                    $fullImagePath = $defaultImage;
                }




        ?>
        <tr>
            <td><?= $art['DetailID'] ?></td>
            <td>
                <img src="<?= $fullImagePath ?>" 
                     alt="<?= htmlspecialchars($art['Title']) ?>" 
                     class="zoomable">
            </td>
            <td><?= htmlspecialchars($art['Title']) ?></td>
            <td><?= htmlspecialchars($art['ArtistName']) ?></td>
            <td>$<?= number_format($art['Price'],2) ?></td>
            <td><?= ucfirst($art['status']) ?></td>
            <td>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="approve_id" value="<?= $art['DetailID'] ?>">
                    <button type="submit" class="approve-btn">✅ Approve</button>
                </form>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="reject_id" value="<?= $art['DetailID'] ?>">
                    <button type="submit" class="reject-btn">❌ Reject</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p class="no-artworks">No pending artworks.</p>
    <?php endif; ?>

    <!-- ✅ Zoom Overlay -->
    <div class="zoom-overlay" id="zoomOverlay">
        <img id="zoomImage" src="" alt="Zoomed Artwork">
    </div>

    <script>
        const zoomOverlay = document.getElementById("zoomOverlay");
        const zoomImage = document.getElementById("zoomImage");
        const zoomableImages = document.querySelectorAll(".zoomable");

        zoomableImages.forEach(img => {
            img.addEventListener("click", () => {
                zoomImage.src = img.src;
                zoomOverlay.style.display = "flex";
                zoomImage.style.transform = "scale(1)";
            });
        });

        // Click outside to close
        zoomOverlay.addEventListener("click", () => {
            zoomOverlay.style.display = "none";
            zoomImage.src = "";
        });

        // Zoom in/out using mouse wheel
        let scale = 1;
        zoomOverlay.addEventListener("wheel", (event) => {
            event.preventDefault();
            if (event.deltaY < 0) scale += 0.1;
            else scale = Math.max(1, scale - 0.1);
            zoomImage.style.transform = `scale(${scale})`;
        });
    </script>
</body>
</html>
