<?php
session_start();

// ✅ Database connection
require_once('parts/db_config1.php'); // $pdo



$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role = $_POST['role'];
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $country = trim($_POST['country']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Basic validation
    if ($password !== $confirm_password) {
        die("❌ Passwords do not match.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("❌ Invalid email format.");
    }

    // ✅ Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("❌ Email already registered.");
    }
    $stmt->close();

    // ✅ Hash the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert new user
    $stmt = $conn->prepare("INSERT INTO users (role, email, username, country, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $role, $email, $username, $country, $password_hash);

    if ($stmt->execute()) {
        // ✅ Optionally log in the user automatically
        $_SESSION['user_id'] = $stmt->insert_id;
        header("Location: user-pf.php"); // Redirect to profile page
        exit();
    } else {
        die("❌ Registration failed: " . $conn->error);
    }

    $stmt->close();
}
$conn->close();
?>



<?php $head_title="Upload Artwork || SNADAI"; ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php $page_title = "Upload Artwork"; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* CSS STYLES (Kept as you provided them) */
.upload-main-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 32px;
    max-width: 1100px;
    margin: 60px auto 0 auto;
    font-family: 'Poppins', Arial, Helvetica, sans-serif;
}
.upload-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px #eee;
    padding: 32px 32px 28px 32px;
    flex: 1;
    min-width: 340px;
}
.upload-title {
    font-size: 3em;
    font-weight: 700;
    margin-bottom: 20px;
    margin-top: 32px;
    color: #222;
}
.upload-subtitle {
    color: #888;
    font-size: 1.08em;
    margin-bottom: 32px;
}
.upload-image-area {
    border: 2px dashed #e0e0e0;
    border-radius: 16px;
    min-height: 340px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin-bottom: 24px;
    padding: 32px 0;
    background: #fafbfc;
}
.upload-image-icon {
    font-size: 3em;
    color: #bbb;
    margin-bottom: 18px;
}
.upload-image-note {
    color: #888;
    font-size: 0.98em;
    margin-bottom: 18px;
}
.upload-add-view-btn {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 8px 18px;
    font-size: 1em;
    color: #222;
    cursor: pointer;
    font-weight: 500;
    margin-top: 8px;
    transition: background 0.2s;
}
.upload-add-view-btn:hover {
    background: #f6f6f8;
}
.upload-details-area {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.upload-label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #222;
    font-size: 1em;
}
.upload-input, .upload-textarea, .upload-select {
    width: 100%;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 1em;
    font-family: inherit;
    margin-bottom: 0;
    background: #fafbfc;
    color: #222;
    resize: none;
}
.upload-textarea {
    min-height: 60px;
}
.upload-category-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 0;
}
.upload-category-btn {
    background: #f6f6f8;
    color: #222;
    border: none;
    border-radius: 16px;
    padding: 6px 22px;
    font-size: 1em;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
}
.upload-category-btn.selected {
    background: #cb8a20;
    color: #fff;
    font-weight: 700;
}
.upload-category-btn.selected:hover {
    background: #000000ff;
}
.upload-dimensions-row {
    display: flex;
    gap: 10px;
    align-items: center;
}
.upload-dim-input {
    width: 70px;
}
.upload-select {
    width: 70px;
}
.upload-save-draft-btn {
    position: absolute;
    top: 32px;
    right: 60px;
    background: #fafbfc;
    color: #222;
    border: 1px solid #e0e0e0;
    border-radius: 16px;
    padding: 10px 28px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 8px #eee;
    transition: background 0.2s;
}
.upload-save-draft-btn:hover {
    background: #eaeaea;
}
.upload-form-relative {
    position: relative;
}
.upload-pricing-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px #eee;
    padding: 32px 32px 24px 32px;
    max-width: 1170px;
    margin: 40px auto 0 auto;
    font-family: 'Poppins', Arial, Helvetica, sans-serif;
}
.upload-tabs-row {
    display: flex;
    gap: 18px;
    margin-bottom: 28px;
}
.upload-tab-btn.active {
    color: #222;
    border-bottom: 2px solid #cb8a20;
}
.upload-pricing-field {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.upload-pricing-label {
    font-weight: 600;
    color: #222;
    font-size: 1em;
}
.upload-pricing-input {
    width: 100%;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 1em;
    font-family: inherit;
    background: #fafbfc;
    color: #222;
}
.upload-pricing-actions-row {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 16px;
    margin-top: 18px;
}
.upload-preview-btn {
    background: #fff;
    color: #222;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 10px 32px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.upload-preview-btn:hover {
    background: #f6f6f8;
}
.upload-publish-btn {
    background: #cb8a20;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px 32px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.upload-publish-btn:hover {
    background: #000000ff;
}

.upload-image-thumbs {
    display: flex;
    gap: 12px;
    margin-top: 12px;
    flex-wrap: wrap;
}
.upload-image-thumb-wrapper {
    position: relative;
    display: inline-block;
}

.upload-image-thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.remove-image-btn {
    position: absolute;
    top: -6px;
    right: -6px;
    background: red;
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    cursor: pointer;
    font-size: 14px;
    line-height: 18px;
    padding: 0;
}

</style>
<form id="uploadForm" method="POST" action="new-art.php" enctype="multipart/form-data">

    <input type="hidden" name="Category" id="selectedCategory" value="Digital">

    <div class="upload-form-relative">
        <button class="upload-save-draft-btn" type="button">Save draft</button>
        <div class="container"> 
            <div class="upload-title">Upload Artwork</div>
            <div class="upload-subtitle">Standardize listings so buyers instantly understand your piece.</div>

            <div class="upload-main-container">

                <div class="upload-card">
                    <div class="upload-label">Artwork image</div>
                    <div class="upload-image-area" id="uploadArea">
                        <div class="upload-image-icon">&#8682;</div>
                        <input type="file" name="ImagePath[]" id="mainImage" accept="image/png, image/jpeg" required>
                        <div class="upload-image-note">
                            JPEG/PNG up to 10MB. Min 2000px on the long edge.
                        </div>
                        <div class="upload-image-thumbs" id="thumbsContainer"></div>
                        <button type="button" class="upload-add-view-btn" id="addMoreBtn">Add more views</button>
                    </div>
                </div>

                <div class="upload-card">
                    <div class="upload-label">Artwork details</div>
                    <div class="upload-details-area">
                        <input class="upload-input" type="text" placeholder="Artist Name" name="ArtistName">
                        <textarea class="upload-textarea" placeholder="Artist Bio" name="ArtistBio"></textarea>
                        <textarea class="upload-textarea" placeholder="Profile / Description" name="Profile"></textarea>
                        <input class="upload-input" type="text" placeholder="Title" name="Title">

                        <div class="upload-category-row">
                            <button type="button" class="upload-category-btn selected" data-value="Digital">Digital</button>
                            <button type="button" class="upload-category-btn" data-value="Oil">Oil</button>
                            <button type="button" class="upload-category-btn" data-value="Sketch">Sketch</button>
                            <button type="button" class="upload-category-btn" data-value="Photography">Photography</button>
                            <button type="button" class="upload-category-btn" data-value="Acrylic">Acrylic</button>
                            <button type="button" class="upload-category-btn" data-value="Watercolor">Watercolor</button>
                            <button type="button" class="upload-category-btn" data-value="Mixed Media">Mixed Media</button>
                            <button type="button" class="upload-category-btn" data-value="3D">3D</button>
                        </div>

                        <div class="upload-dimensions-row">
                            <input class="upload-input upload-dim-input" type="text" placeholder="Width" name="Width">
                            <input class="upload-input upload-dim-input" type="text" placeholder="Height" name="Height">
                            <input class="upload-input upload-dim-input" type="text" placeholder="Depth (Optional)" name="Depth"> 
                            <select class="upload-select" name="DimensionsUnit">
                                <option>cm</option>
                                <option>in</option>
                            </select>
                            <input class="upload-input" style="flex:1;" type="text" placeholder="Medium / Materials Used" name="MediumMaterialsUsed">
                        </div>

                        <textarea class="upload-textarea" placeholder="Story / Inspiration" name="Story"></textarea>
                        <input class="upload-input" type="text" placeholder="Year Created" name="YearCreated">
                        <input class="upload-input" type="text" placeholder="Size / Fit" name="SizeFit">
                        <input class="upload-input" type="text" placeholder="Style" name="Style">
                    </div>
                </div>
            </div>

            <div class="upload-pricing-card">
                <div class="upload-tabs-row">
                    <button type="button" class="upload-tab-btn active">Pricing</button>
                </div>
                <div class="upload-pricing-fields-row">
                    <div class="upload-pricing-field">
                        <div class="upload-pricing-label">Price (USD)</div>
                        <input class="upload-pricing-input" type="text" placeholder="e.g., 400" name="Price">
                    </div>
                </div>
                <div class="upload-pricing-actions-row">
                    <button type="button" class="upload-preview-btn">Preview</button>
                    <button type="submit" class="upload-publish-btn" id="publishBtn">Publish</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
const mainInput = document.getElementById("mainImage");
const thumbsContainer = document.getElementById("thumbsContainer");
const addMoreBtn = document.getElementById("addMoreBtn");
const uploadArea = document.getElementById("uploadArea");
let fileInputs = [mainInput];

function setupFilePreview(input, file) {
    if (!file.type.startsWith("image/")) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        const wrapper = document.createElement("div");
        wrapper.classList.add("upload-image-thumb-wrapper");

        const img = document.createElement("img");
        img.src = e.target.result;
        img.classList.add("upload-image-thumb");

        const removeBtn = document.createElement("button");
        removeBtn.type = "button";
        removeBtn.classList.add("remove-image-btn");
        removeBtn.innerHTML = "&times;";

        // Remove image, input, and update fileInputs array
        removeBtn.addEventListener("click", () => {
            wrapper.remove();
            input.remove(); 
            const index = fileInputs.indexOf(input);
            if (index > -1) {
                fileInputs.splice(index, 1);
            }
        });

        wrapper.appendChild(img);
        wrapper.appendChild(removeBtn);
        thumbsContainer.appendChild(wrapper);
    };
    reader.readAsDataURL(file);
}

// Initial input setup
mainInput.addEventListener("change", () => {
    [...mainInput.files].forEach(file => {
        setupFilePreview(mainInput, file);
    });
});

// Add more views functionality
addMoreBtn.addEventListener("click", () => {
    const newInput = document.createElement("input");
    newInput.type = "file";
    newInput.name = "ImagePath[]"; 
    newInput.accept = "image/png, image/jpeg";
    newInput.style.display = "none";
    newInput.multiple = true; 

    uploadArea.appendChild(newInput);
    newInput.click();
    fileInputs.push(newInput);

    newInput.addEventListener("change", () => {
        [...newInput.files].forEach(file => {
            setupFilePreview(newInput, file);
        });
    });
});

// Category selection logic
document.querySelectorAll('.upload-category-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.upload-category-btn').forEach(function(b) {
            b.classList.remove('selected');
        });
        btn.classList.add('selected');
        document.getElementById('selectedCategory').value = btn.dataset.value;
    });
});

</script>
    <?php require_once('parts/footer/footer.php'); ?>
    <?php require_once('parts/layout/bottom-layout.php'); ?>