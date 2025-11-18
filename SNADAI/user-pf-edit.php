
<?php
session_start();

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ✅ Database connection (PDO)
require_once('parts/db_config1.php');

$user_id = $_SESSION['user_id'];

// ✅ If form is submitted, update user info
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $bio      = $_POST['bio'] ?? '';
    $role     = $_POST['role'] ?? '';
    $position = $_POST['position'] ?? '';

    // Handle profile image upload
    $profile_image_sql = "";
    $params = [$username, $email, $bio, $role, $position, $user_id];

    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir  = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            $profile_image_sql = ", profile_image = ?";
            array_splice($params, -1, 0, $target_file); // insert before user_id
        }
    }

    $sql = "UPDATE users 
            SET username = ?, email = ?, bio = ?, role = ?, position = ? 
            $profile_image_sql
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    if ($stmt->execute($params)) {
        header("Location: user-pf.php");
        exit();
    } else {
        echo "❌ Error updating profile.";
    }
}

// ✅ Fetch current user info
$stmt = $pdo->prepare("SELECT username, email, bio, profile_image, role, position FROM users WHERE id = ?");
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
    echo "❌ User not found.";
}

// ✅ Use default profile image if empty
$profile_img_path = !empty($profile_image) ? $profile_image : "assets/img/default-profile.png";
?>



<?php $head_title="Edit Profile || SNADAI" ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php $page_title = "Edit Profile"; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
.profile-main-container {
    display: flex;
    justify-content: center;
    margin: 60px auto;
    max-width: 1200px;
    gap: 32px;
}
.profile-left {
    flex: 1;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px #eee;
    padding: 40px 32px;
    min-width: 340px;
}
.profile-left h2 {
    font-size: 3em;
    margin-bottom: 24px;
    color: #222;
}
.profile-left form {
    max-width: 500px;
    margin: 0 auto;
}
.profile-left form label {
    font-weight: 600;
    display: block;
    margin: 12px 0 6px;
}
.profile-left form input,
.profile-left form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1em;
    margin-bottom: 16px;
    box-sizing: border-box;
}
.profile-left form button {
    background: #C89B3C;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 28px;
    font-size: 1.1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.profile-left form button:hover {
    background: #a07a2c;
}
.profile-left img.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin-top: 10px;
}
</style>

<div class="profile-main-container">
    <div class="profile-left">
        <h2>Edit Profile</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

            <label>Bio</label>
            <textarea name="bio" rows="4"><?php echo htmlspecialchars($bio); ?></textarea>

            <label>Role</label>
            <input type="text" name="role" value="<?php echo htmlspecialchars($role); ?>">

            <label>Position</label>
            <input type="text" name="position" value="<?php echo htmlspecialchars($position); ?>">

            <label>Profile Image</label>
            <input type="file" name="profile_image">
            <?php if ($profile_image): ?>
                <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Image" class="profile-img">
            <?php endif; ?>

            <div style="margin-top: 12px;">
                <button type="submit" style="margin-right: 10px;">Save Changes</button>
                <a href="user-pf.php">
                    <button type="button" style="background:#ccc;color:#000;">Cancel</button>
                </a>
            </div>
        </form>
    </div>
</div>


<?php require_once('parts/footer/footer.php'); ?>
<?php require_once('parts/layout/bottom-layout.php'); ?>
