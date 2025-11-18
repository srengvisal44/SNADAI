
<?php
session_start();
$head_title = "New This Weeks || SNADAI";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// === DB Connection ===
require_once('parts/db_config1.php'); // assumes $pdo is created here

$message = "";

// === Fetch logged-in user info ===
$userId = $_SESSION['user_id'];
$stmtUser = $pdo->prepare("SELECT username, bio, profile_image FROM users WHERE id = ?");
$stmtUser->execute([$userId]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

// === Handle Artwork Upload ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['Title'] ?? '');
    $category    = trim($_POST['Category'] ?? '');
    $width       = trim($_POST['Width'] ?? '');
    $height      = trim($_POST['Height'] ?? '');
    $depth       = trim($_POST['Depth'] ?? '');
    $unit        = trim($_POST['DimensionsUnit'] ?? '');
    $medium      = trim($_POST['MediumMaterialsUsed'] ?? '');
    $story       = trim($_POST['Story'] ?? '');
    $year        = trim($_POST['YearCreated'] ?? '');
    $sizeFit     = trim($_POST['SizeFit'] ?? '');
    $style       = trim($_POST['Style'] ?? '');
    $price       = floatval($_POST['Price'] ?? 0);
    $frameStatus = trim($_POST['FrameStatus'] ?? 'N/A');

    // Format dimensions nicely
    $dimensions = $width . " x " . $height;
    if (!empty($depth)) $dimensions .= " x " . $depth;
    $dimensions .= " " . $unit;

    // === File Upload ===
    $imagePath = null;
    if (isset($_FILES['ImagePath']) && $_FILES['ImagePath']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fileTmp  = $_FILES['ImagePath']['tmp_name'];
        $fileName = time() . "_" . basename($_FILES['ImagePath']['name']);
        $targetFile = $uploadDir . $fileName;

        $allowedTypes = ['image/jpeg','image/png','image/gif'];
        $fileType = mime_content_type($fileTmp);

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($fileTmp, $targetFile)) {
                $imagePath = $targetFile;
            } else {
                $message = "❌ Failed to move uploaded file.";
            }
        } else {
            $message = "❌ Invalid file type. Only JPG, PNG, GIF allowed.";
        }
    } else {
        $message = "❌ Please upload an artwork image.";
    }

    // === Insert into DB ===
    if ($imagePath) {
$sql = "INSERT INTO artworkdetails 
    (Price, ArtistName, ArtistBio, Profile, Title, Category, Dimensions, 
     MediumMaterialsUsed, Story, YearCreated, SizeFit, Style, ImagePath, FrameStatus, status)
     VALUES (:price, :artist, :bio, :profile, :title, :category, :dimensions, 
             :medium, :story, :year, :sizefit, :style, :image, :frame, 'pending')";


        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':price'      => $price,
            ':artist'     => $user['username'],
            ':bio'        => $user['bio'],
            ':profile'    => $user['profile_image'],
            ':title'      => $title,
            ':category'   => $category,
            ':dimensions' => $dimensions,
            ':medium'     => $medium,
            ':story'      => $story,
            ':year'       => $year,
            ':sizefit'    => $sizeFit,
            ':style'      => $style,
            ':image'      => $imagePath,
            ':frame'      => $frameStatus
        ]);

        if ($ok) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
            exit;
        } else {
            $message = "❌ Failed to upload artwork.";
        }
    }
}

// === Pagination ===
$itemsPerPage = 8;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$offset = ($currentPage - 1) * $itemsPerPage;

$stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM artworkdetails");
$total_artworks = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = max(1, ceil($total_artworks / $itemsPerPage));

// Fetch artworks for current page
$stmt = $pdo->prepare("SELECT DetailID, Title, Price, Category, ImagePath 
                       FROM artworkdetails 
                       WHERE status = 'approved'
                       ORDER BY DetailID DESC 
                       LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $itemsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$artworks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === Layout Includes ===
require_once('parts/layout/top-layout.php');
require_once('parts/header/header4.php');
$page_title = "New This Weeks";
require_once('parts/page-title2.php');
?>


<div class="container">
    <?php if (!empty($message)): ?>
        <p style="text-align:center; font-weight:600; margin-bottom:20px; color:<?= strpos($message, '✅') !== false ? 'green' : 'red' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>
</div>

<section class="shop-page">
    <div class="shop-page__top">
        <div class="shop-page__top-inner">
            <div class="shop-page__top-left">
                <p>
                    Showing 1-<?php echo count($artworks); ?> of <?php echo $total_artworks; ?> results
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($artworks)): ?>
            <?php foreach ($artworks as $artwork): ?>
                <div class="col-xl-4 col-lg-6 col-md-6 wow animated fadeInUp" data-wow-delay="0.1s">
                    <div class="shop-page__single">
                        <div class="shop-page__single-img">
                            <img src="<?= htmlspecialchars($artwork['ImagePath']) ?>" alt="<?= htmlspecialchars($artwork['Title']) ?>">
                            <?php if (strtolower($artwork['Category']) == 'new'): ?>
                                <div class="text">New</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="shop-page__single-content">
                        <div class="text-box">
                            <h4 class="product-title">
                                <a href="shop-details.php?id=<?= $artwork['DetailID'] ?>">
                                    <?= htmlspecialchars($artwork['Title']) ?>
                                </a>
                            </h4>
                            <p class="product-price">
                                $<?= number_format($artwork['Price'], 2) ?>
                            </p>
                        </div>
                        <div class="rating-box">
                            <a href="#"><i class="icon-star"></i></a>
                            <a href="#"><i class="icon-star"></i></a>
                            <a href="#"><i class="icon-star"></i></a>
                            <a href="#"><i class="icon-star"></i></a>
                            <a href="#"><i class="icon-star"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5">No artworks found.</div>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
            <ul class="styled-pagination text-center clearfix">
                <?php if ($currentPage > 1): ?>
                    <li class="arrow prev">
                        <a href="?page=<?= $currentPage - 1 ?>"><span class="icon-left-arrow"></span></a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                        <a href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <li class="arrow next">
                        <a href="?page=<?= $currentPage + 1 ?>"><span class="icon-right-arrow"></span></a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>


    </div>
</section>

<?php
require_once('parts/footer/footer.php');
require_once('parts/layout/bottom-layout.php');
?>
