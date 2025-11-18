
<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// DB connection (this gives you $pdo)
require_once('parts/db_config1.php');

// Fetch logged-in user info
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT username, email, bio, profile_image, role, position 
                       FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user) {
    $username      = $user['username'];
    $email         = $user['email'];
    $bio           = $user['bio'];
    $profile_image = $user['profile_image'];
    $role          = $user['role'];
    $position      = $user['position'];
} else {
    // Fallback if user not found (session issue or deleted account)
    session_destroy();
    header("Location: login.php");
    exit();
}

// Use default profile image if empty
$profile_img_path = !empty($profile_image) ? $profile_image : "assets/img/default-profile.png";

// Fetch artworks uploaded by this user
$artworks = [];
$stmtArt = $pdo->prepare("SELECT DetailID, Title, ImagePath, Price 
                          FROM ArtworkDetails 
                          WHERE ArtistName = ? 
                          ORDER BY DetailID DESC");
$stmtArt->execute([$username]);
$artworks = $stmtArt->fetchAll();

?>

<?php $head_title="Artist Profile || SNADAI" ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php $page_title = "Artist Profile"; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
/* Profile Left */
.profile-main-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    margin: 60px auto;
    max-width: 1600px;
    gap: 32px;
}
.profile-left {
    flex: 1.2;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px #eee;
    padding: 40px 30px;
    min-width: 340px;
}
.profile-img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 18px;
    background: #eee;
}
.profile-name {
    font-size: 2.1em;
    font-weight: bold;
    margin-bottom: 16px;
    color: #222;
}
.profile-role {
    font-size: 1.3em;
    color: #999;
    font-weight: 600;
    margin-bottom: 2px;
}
.profile-position {
    font-size: 1.08em;
    color: #C89B3C;
    font-weight: 600;
    margin-bottom: 18px;
}
.profile-info-desc {
    color: #222;
    font-size: 1em;
    line-height: 1.5;
}
.profile-actions {
    display: flex;
    gap: 12px;
    margin-top: 40px;
}
.profile-actions .follow-btn, .profile-actions .edit-btn {
    background: #C89B3C;
    color: #fff;
    border: none;
    padding: 12px 48px;
    font-size: 1.15em;
    font-weight: 600;
    cursor: pointer;
    border-radius: 8px;
    text-decoration: none;
}
.profile-actions .follow-btn:hover, .profile-actions .edit-btn:hover {
    background: #a07a2c;
}

/* Artworks Right */
.profile-right {
    flex: 2;
    display: flex;
    flex-direction: column;
}
.popular-title {
    font-weight: bold;
    font-size: 1.5em;
    margin-bottom: 20px;
}
.artworks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
    gap: 24px;
}
.artwork-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px #eee;
    padding: 12px;
    text-align: center;
}
.artwork-card img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 8px;
}
.artwork-card h4 {
    font-size: 1.1em;
    margin: 8px 0;
}
.artwork-card p {
    font-weight: bold;
    color: #C89B3C;
}
.artwork-card .thm-btn {
    background: #C89B3C;
    color: #fff;
    border-radius: 8px;
    border: none;
    padding: 8px 24px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s;
}
.artwork-card .thm-btn:hover {
    background: #a07a2c;
}

/* Upload Button */
.artworks-header-row {
    display: flex;
    justify-content: flex-start;
    margin: 24px 0;
}
.thm-btnp {
    background: #222869;
    color: #fff;
    border-radius: 8px;
    border: none;
    padding: 12px 36px;
    font-size: 1.08em;
    font-weight: 600;
    text-decoration: none;
}
.thm-btnp:hover {
    background: #000;
}
</style>

<div class="profile-main-container">
    <div class="profile-left">
        <img src="<?= htmlspecialchars($profile_img_path); ?>" alt="Profile Picture" class="profile-img">
        <div class="profile-name"><?= htmlspecialchars($username); ?></div>
        <div class="profile-role"><?= htmlspecialchars($role); ?></div>
        <div class="profile-position"><?= htmlspecialchars($position); ?></div>
        <div class="profile-info-desc"><?= htmlspecialchars($bio); ?></div>
        <div class="profile-actions">
            <button class="follow-btn">Follow</button>
            <a href="user-pf-edit.php" class="edit-btn">Edit Profile</a>
        </div>
    </div>

    <div class="profile-right">
        <div class="popular-title">Your Artworks</div>
        <div class="artworks-grid">
            <?php if (!empty($artworks)): ?>
                <?php foreach ($artworks as $art): ?>
                    <div class="artwork-card">
                        <img src="<?= htmlspecialchars($art['ImagePath']); ?>" alt="<?= htmlspecialchars($art['Title']); ?>">
                        <h4><?= htmlspecialchars($art['Title']); ?></h4>
                        <p>$<?= number_format($art['Price'], 2); ?></p>
                        <a class="thm-btn" href="shop-details.php?id=<?= $art['DetailID']; ?>"><span class="txt">Views Details</span></a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center;color:#777;">You haven't uploaded any artworks yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="artworks-header-row">
    <a class="thm-btnp" href="list-new-art.php">Upload New Artwork &#10753;</a>
</div>

<?php require_once('parts/footer/footer.php'); ?>
<?php require_once('parts/layout/bottom-layout.php'); ?>
