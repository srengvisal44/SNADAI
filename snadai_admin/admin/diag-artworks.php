<?php
// Diagnostic page to inspect artworks image paths and file existence.
// Access locally: http://localhost/sndai_admin/admin/diag-artworks.php
require_once(__DIR__ . '/../parts/db_config1.php');

$rows = $pdo->query("SELECT DetailID, Title, ImagePath, status FROM artworkdetails ORDER BY DetailID DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);

$uploadsFolder = realpath(__DIR__ . '/../parts/assets/uploads');
if ($uploadsFolder === false) {
    $uploadsFolder = __DIR__ . '/../parts/assets/uploads';
}

function exists_display($path) {
    return file_exists($path) ? '<span style="color:green;font-weight:700">yes</span>' : '<span style="color:red;font-weight:700">no</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Diag - Artworks</title>
    <style>body{font-family:Arial;padding:18px;background:#f6f7f8}table{border-collapse:collapse;width:100%;background:#fff}th,td{padding:8px;border:1px solid #ddd;text-align:left}th{background:#efefef}</style>
</head>
<body>
    <h2>Artwork image diagnostics</h2>
    <p>Uploads folder resolved to: <code><?= htmlspecialchars($uploadsFolder) ?></code></p>
    <p>Open <a href="approve-artworks.php">approve-artworks.php</a> in another tab to compare previews.</p>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>status</th><th>ImagePath (DB)</th><th>basename()</th><th>candidate file (uploads folder)</th><th>exists</th><th>alternative candidate (relative)</th><th>exists</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r):
            $dbPath = $r['ImagePath'] ?? '';
            $base = $dbPath ? basename($dbPath) : '';
            $candidate = rtrim($uploadsFolder, '/\\') . DIRECTORY_SEPARATOR . $base;
            $alt = __DIR__ . '/' . ltrim($dbPath, '/\\');
        ?>
            <tr>
                <td><?= htmlspecialchars($r['DetailID']) ?></td>
                <td><?= htmlspecialchars($r['Title']) ?></td>
                <td><?= htmlspecialchars($r['status']) ?></td>
                <td><?= htmlspecialchars($dbPath ?: '<empty>') ?></td>
                <td><?= htmlspecialchars($base ?: '<empty>') ?></td>
                <td><code><?= htmlspecialchars($candidate) ?></code></td>
                <td><?= exists_display($candidate) ?></td>
                <td><code><?= htmlspecialchars($alt) ?></code></td>
                <td><?= exists_display($alt) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
