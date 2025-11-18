<?php
session_start();



$logged_user_id = $_SESSION['user_id'];
$logged_username = $_SESSION['username'] ?? '';
$head_title = "New This Weeks || SNADAI";

// Include DB connection
require_once('parts/db_config.php');

// --- PHP DATA RETRIEVAL ---
$artwork_id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$detail = null;

if ($artwork_id > 0) {
    $sql = "SELECT * FROM ArtworkDetails WHERE DetailID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $artwork_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $detail = $result->fetch_assoc();
        $head_title = htmlspecialchars($detail['Title']) . " Details || SNADAI";
    }

    $stmt->close();
    $conn->close();
}

$page_title = $detail ? "More Details" : "Artwork Not Found";

// --- END DATA RETRIEVAL ---
require_once('parts/layout/top-layout.php');
require_once('parts/header/header4.php');
require_once('parts/page-title.php');
?>

<section class="shop-details">
    <div class="container">
        <?php if ($detail): ?>
            <div class="shop-details__top">
                <div class="row">
                    <!-- Product Image -->
                    <div class="col-xl-6 col-lg-6">
                        <div class="shop-details__top-img">
                            <div class="inner">
                                <img src="<?= htmlspecialchars($detail['ImagePath']) ?>" alt="<?= htmlspecialchars($detail['Title']) ?>">
                                <!-- Zoom button always visible -->
                                <div class="shop-details__link">
                                    <a class="img-popup" href="<?= htmlspecialchars($detail['ImagePath']); ?>">
                                        <span class="icon-search-interface-symbol"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Content -->
                    <div class="col-xl-6 col-lg-6">
                        <div class="shop-details__top-content">
                            <h2><?= htmlspecialchars($detail['Title']); ?></h2>
                            <div class="shop-details__review">
                                <div class="rating-box">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <a href="#"><i class="icon-star"></i></a>
                                    <?php endfor; ?>
                                </div>
                                <div class="text-box">
                                    <p>(25 Customer Review)</p>
                                </div>
                            </div>
                            <h3>$<?= number_format($detail['Price'], 2); ?></h3>

                            <div class="shop-details__top-content-text4">
                                <p><span>Artist Name: </span> <?= htmlspecialchars($detail['ArtistName']); ?></p>
                                <p><span>Artist Bio: </span> <?= htmlspecialchars($detail['ArtistBio']); ?></p>
                                <p><span>Profile: </span> <?= htmlspecialchars($detail['Profile']); ?></p>
                            </div>

                            <div class="shop-details__top-content-text2">
                                <h4>Size & Fit</h4>
                                <p><?= htmlspecialchars($detail['SizeFit']); ?></p>
                            </div>

                            <div class="shop-details__top-content-text3">
                                <div class="inner">
                                    <?php if ($logged_username != $detail['ArtistName']): ?>
                                        <form action="shopping-cart.php" method="POST">
                                            <input type="hidden" name="product_id" value="<?= $detail['DetailID']; ?>">
                                            <input type="hidden" name="product_name" value="<?= htmlspecialchars($detail['Title']); ?>">
                                            <input type="hidden" name="product_price" value="<?= $detail['Price']; ?>">
                                            <input type="hidden" name="product_image" value="<?= htmlspecialchars($detail['ImagePath']); ?>">
                                            <input type="hidden" name="product_qty" value="1">
                                            <button type="submit" class="thm-btn">Add to Cart</button>
                                        </form>
                                    <?php else: ?>
                                        <p style="font-style: italic; color: #fc0000ff;">This is your artwork.</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="shop-details__top-content-text4">
                                <p><span>Title: </span> <?= htmlspecialchars($detail['Title']); ?></p>
                                <p><span>Category: </span> <?= htmlspecialchars($detail['Category']); ?></p>
                                <p><span>Style: </span> <?= htmlspecialchars($detail['Style']); ?></p>
                                <p><span>Story: </span> <?= nl2br(htmlspecialchars($detail['Story'])); ?></p>
                                <p><span>Year Created: </span> <?= htmlspecialchars($detail['YearCreated']); ?></p>
                                <p><span>Dimensions: </span> <?= htmlspecialchars($detail['Dimensions']); ?></p>
                                <p><span>Medium / Materials Used: </span> <?= htmlspecialchars($detail['MediumMaterialsUsed']); ?></p>
                                <p><span>Frame: </span> <?= htmlspecialchars($detail['FrameStatus']); ?></p>
                            </div>

                            <div class="shop-details__top-content-text5">
                                <div class="title-box">
                                    <p>Share:</p>
                                </div>
                                <div class="social-links">
                                    <ul>
                                        <li><a href="#"><span class="icon-facebook"></span></a></li>
                                        <li><a href="#"><span class="icon-instagram"></span></a></li>
                                        <li><a href="#"><span class="icon-pinterest"></span></a></li>
                                        <li><a href="#"><span class="icon-twitter"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optional Description -->
            <div class="shop-details__description">
                <h2>Our Description</h2>
                <p><?= nl2br(htmlspecialchars($detail['Story'])); ?></p>
            </div>

        <?php else: ?>
            <div class="alert alert-danger text-center py-5">
                <h2>Artwork Not Found</h2>
                <p>We could not find the artwork you were looking for. Please check the ID or return to the main gallery.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
?>


<?php
require_once('parts/footer/footer.php');
require_once('parts/layout/bottom-layout.php');
?>
