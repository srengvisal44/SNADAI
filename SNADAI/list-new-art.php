<?php
session_start();
$head_title = "Upload Artwork || SNADAI";

// ✅ Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ✅ Database connection (already gives $pdo)
require_once('parts/db_config1.php');

// ✅ Get logged-in user info
$userId = $_SESSION['user_id'];
$stmtUser = $pdo->prepare("SELECT username, bio, profile_image FROM users WHERE id = ?");
$stmtUser->execute([$userId]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

$message = "";

// ✅ Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form data safely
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

    // Combine dimensions (e.g., 20x30x5cm)
    $dimensions = $width . "x" . $height;
    if (!empty($depth)) $dimensions .= "x" . $depth;
    $dimensions .= $unit;

    // ✅ Handle image upload
    $imagePath = null;
    if (isset($_FILES['ImagePath']) && $_FILES['ImagePath']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fileName   = time() . "_" . basename($_FILES['ImagePath']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['ImagePath']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            $message = "❌ Failed to move uploaded file.";
        }
    } else {
        $message = "❌ Please upload an artwork image.";
    }

    // ✅ Insert into DB if image uploaded
    if ($imagePath) {
        $sql = "INSERT INTO artworkdetails 
            (Price, ArtistName, ArtistBio, Profile, Title, Category, Dimensions, 
             MediumMaterialsUsed, Story, YearCreated, SizeFit, Style, ImagePath, FrameStatus)
             VALUES (:price, :artist, :bio, :profile, :title, :category, :dimensions, 
                     :medium, :story, :year, :sizefit, :style, :image, :frame)";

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
            $message = "✅ Artwork uploaded successfully!";
        } else {
            $errorInfo = $stmt->errorInfo();
            $message = "❌ Failed to upload artwork: " . $errorInfo[2];
        }
    }
}
?>


<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php $page_title = "Upload Artwork"; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* Your existing CSS styles remain the same */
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
    position: relative;
}

.file-input-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    margin-top: 12px;
}

.choose-files-btn {
    background: #cb8a20;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.choose-files-btn:hover {
    background: #a56d1a;
}

#mainImage {
    display: none;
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

/* Required field styling */
.required {
    border-color: #d32f2f !important;
}

.required-label::after {
    content: " *";
    color: #d32f2f;
}
</style>

<div class="container">
    <?php if (!empty($message)): ?>
        <p style="text-align:center; font-weight:600; margin-bottom:20px; color:<?= strpos($message, '✅') !== false ? 'green' : 'red' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form id="uploadForm" method="POST" action="new-art.php" enctype="multipart/form-data">
        <input type="hidden" name="Category" id="selectedCategory" value="Digital">

        <div class="upload-main-container">
            <!-- Image card -->
            <div class="upload-card">
                <div class="upload-label required-label">Artwork image</div>
                <div class="upload-image-area" id="uploadArea">
                    <div class="upload-image-icon">&#8682;</div>
                    <div class="upload-image-note">JPEG/PNG up to 10MB. Min 2000px on the long edge.</div>
                    <div class="file-input-wrapper">
                        <span id="fileStatus">No file chosen</span>
                        <input type="file" name="ImagePath" id="mainImage" accept="image/png, image/jpeg" required>
                        <div class="upload-image-thumbs" id="thumbsContainer"></div>
                        <button type="button" class="choose-files-btn" id="chooseFilesBtn">Choose File</button>
                    </div>
                    <div class="upload-image-thumbs" id="thumbsContainer"></div>
                </div>
            </div>

            <!-- Details card -->
            <div class="upload-card">
                <div class="upload-label">Artwork details</div>
                <div class="upload-details-area">
                    <input class="upload-input" type="text" placeholder="Title" name="Title" required>

                    <!-- category buttons -->
                    <div class="upload-category-row">
                        <button type="button" class="upload-category-btn selected" data-value="Digital">Digital</button>
                        <button type="button" class="upload-category-btn" data-value="Oil">Oil</button>
                        <button type="button" class="upload-category-btn" data-value="Sketch">Sketch</button>
                        <button type="button" class="upload-category-btn" data-value="Photography">Photography</button>
                        <button type="button" class="upload-category-btn" data-value="Sculpture">Sculpture</button>
                        <button type="button" class="upload-category-btn" data-value="Watercolor">Watercolor</button>
                        <button type="button" class="upload-category-btn" data-value="Mixed Media">Mixed Media</button>
                        <button type="button" class="upload-category-btn" data-value="3D">3D</button>
                    </div>

                    <div class="upload-dimensions-row">
                        <input class="upload-input upload-dim-input" type="number" step="0.01" placeholder="Width" name="Width" required>
                        <input class="upload-input upload-dim-input" type="number" step="0.01" placeholder="Height" name="Height" required>
                        <input class="upload-input upload-dim-input" type="number" step="0.01" placeholder="Depth (Optional)" name="Depth">
                        <select class="upload-select" name="DimensionsUnit" required>
                            <option value="cm">cm</option>
                            <option value="in">in</option>
                        </select>
                        <input class="upload-input" style="flex:1;" type="text" placeholder="Medium / Materials Used" name="MediumMaterialsUsed">
                    </div>

                    <textarea class="upload-textarea" placeholder="Story / Inspiration" name="Story"></textarea>
                    <input class="upload-input" type="number" min="1800" max="2030" placeholder="Year Created (e.g. 2023)" name="YearCreated">
                    <input class="upload-input" type="text" placeholder="Size / Fit" name="SizeFit">
                    <input class="upload-input" type="text" placeholder="Style" name="Style">
                </div>
            </div>
        </div>

        <!-- Pricing -->
        <div class="upload-pricing-card">
            <div class="upload-pricing-fields-row">
                <div class="upload-pricing-field">
                    <div class="upload-pricing-label required-label">Price (USD)</div>
                    <input class="upload-pricing-input" type="number" step="0.01" min="0" placeholder="e.g., 400" name="Price" required>
                </div>
                <div class="upload-pricing-field">
                    <div class="upload-pricing-label">Frame Status</div>
                    <select name="FrameStatus">
                        <option value="Free">Free</option>
                        <option value="Extra Cost">Extra Cost</option>
                        <option value="N/A" selected>N/A</option>
                    </select>
                </div>
            </div>
            <div class="upload-pricing-actions-row">
                <button type="submit" class="upload-publish-btn">Publish</button>
            </div>
        </div>
    </form>
</div>
<script>
// File chooser
document.getElementById("chooseFilesBtn").addEventListener("click", () => {
    document.getElementById("mainImage").click();
});

document.getElementById("mainImage").addEventListener("change", function() {
    const fileStatus = document.getElementById("fileStatus");
    const thumbsContainer = document.getElementById("thumbsContainer");
    thumbsContainer.innerHTML = ""; // clear previous previews

    if (this.files.length > 0) {
        const file = this.files[0];
        fileStatus.textContent = file.name;

        // ✅ Create image preview
        const reader = new FileReader();
        reader.onload = function(e) {
            const imgWrapper = document.createElement("div");
            imgWrapper.classList.add("upload-image-thumb-wrapper");

            const img = document.createElement("img");
            img.src = e.target.result;
            img.classList.add("upload-image-thumb");

            // ✅ Add zoom feature
            img.addEventListener("click", () => {
                const zoomOverlay = document.createElement("div");
                zoomOverlay.style.position = "fixed";
                zoomOverlay.style.top = "0";
                zoomOverlay.style.left = "0";
                zoomOverlay.style.width = "100vw";
                zoomOverlay.style.height = "100vh";
                zoomOverlay.style.background = "rgba(0, 0, 0, 0.8)";
                zoomOverlay.style.display = "flex";
                zoomOverlay.style.alignItems = "center";
                zoomOverlay.style.justifyContent = "center";
                zoomOverlay.style.zIndex = "9999";
                zoomOverlay.style.cursor = "zoom-out";

                const zoomImg = document.createElement("img");
                zoomImg.src = e.target.result;
                zoomImg.style.maxWidth = "90%";
                zoomImg.style.maxHeight = "90%";
                zoomImg.style.borderRadius = "10px";
                zoomImg.style.boxShadow = "0 0 20px rgba(255,255,255,0.3)";
                zoomImg.style.transition = "transform 0.3s ease";

                // Optional zoom in/out on scroll
                let scale = 1;
                zoomImg.addEventListener("wheel", (event) => {
                    event.preventDefault();
                    if (event.deltaY < 0) scale += 0.1;
                    else scale = Math.max(1, scale - 0.1);
                    zoomImg.style.transform = `scale(${scale})`;
                });

                // Click to close overlay
                zoomOverlay.addEventListener("click", () => {
                    document.body.removeChild(zoomOverlay);
                });

                zoomOverlay.appendChild(zoomImg);
                document.body.appendChild(zoomOverlay);
            });

            // ❌ Add remove button for preview
            const removeBtn = document.createElement("button");
            removeBtn.textContent = "×";
            removeBtn.classList.add("remove-image-btn");
            removeBtn.addEventListener("click", () => {
                document.getElementById("mainImage").value = "";
                thumbsContainer.innerHTML = "";
                fileStatus.textContent = "No file chosen";
            });

            imgWrapper.appendChild(img);
            imgWrapper.appendChild(removeBtn);
            thumbsContainer.appendChild(imgWrapper);
        };
        reader.readAsDataURL(file);
    } else {
        fileStatus.textContent = "No file chosen";
        thumbsContainer.innerHTML = "";
    }
});

// Category selection
document.querySelectorAll(".upload-category-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".upload-category-btn").forEach(b => b.classList.remove("selected"));
        btn.classList.add("selected");
        document.getElementById("selectedCategory").value = btn.getAttribute("data-value");
    });
});
</script>


<?php require_once('parts/footer/footer.php'); ?>
<?php require_once('parts/layout/bottom-layout.php'); ?>