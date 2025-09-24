<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../auth/signin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Article</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../asset/css/articleadd.css" />
</head>

<body>
    <!-- Header -->
    <div class="header-wrapper">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="logo-text">Article Editor</div>
            </div>
            <a href="../admin.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Main Form Container -->
    <div class="form-container">
        <div class="form-header">
            <h1 class="form-title">Edit Article</h1>
            <p class="form-subtitle">Share your story with the world</p>
        </div>

        <div id="alertContainer"></div>

        <?php
        require_once "../config/database_conn.php";

        if (!isset($_GET['id']) || empty($_GET['id'])) {
            die("Artcle ID is missing.");
        }

        $id = intval($_GET['id']);


        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
        ?>

        <form class="article-form" id="articleForm" enctype="multipart/form-data" action="../actions/admin/editarticle.inc.php?id=<?= $id ?>" method="post">
            <!-- Title -->
            <div class="form-group">
                <label class="form-label" for="title">
                    Article Title <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="form-input"
                    value="<?= htmlspecialchars($article["title"]) ?>"
                    placeholder="Enter a compelling title for your article"
                    maxlength="255"
                    required>
                <div class="char-counter" data-max="255">0 / 255 characters</div>
            </div>

            <!-- Category -->
            <div class="form-group">
                <label class="form-label" for="category">
                    Category
                </label>
                <select id="category" name="category" class="form-input form-select">
                    <option value="">Select a category</option>
                    <option value="Technology" <?= $article['category'] === 'Techonoly' ? 'selected' : '' ?>>Technology</option>
                    <option value="Business" <?= $article['category'] === 'Business' ? 'selected' : '' ?>>Business</option>
                    <option value="Politics" <?= $article['category'] === 'Politics' ? 'selected' : '' ?>>Politics</option>
                    <option value="Sports" <?= $article['category'] === 'Sports' ? 'selected' : '' ?>>Sports</option>
                    <option value="Entertainment" <?= $article['category'] === 'Entertainment' ? 'selected' : '' ?>>Entertainment</option>
                    <option value="Health" <?= $article['category'] === 'Health' ? 'selected' : '' ?>>Health</option>
                    <option value="Science" <?= $article['category'] === 'Science' ? 'selected' : '' ?>>Science</option>
                    <option value="World" <?= $article['category'] === 'World' ? 'selected' : '' ?>>World</option>
                    <option value="Opinion" <?= $article['category'] === 'Opinion' ? 'selected' : '' ?>>Opinion</option>
                    <option value="Lifestyle" <?= $article['category'] === 'Lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
                </select>
            </div>

            <!-- Main Image -->
            <div class="form-group">
                <label class="form-label">Main Image</label>
                <div class="image-upload-area" id="imageUploadArea">
                    <div class="upload-content" style="<?= !empty($article['main_image']) ? 'display:none;' : '' ?>">
                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                        <div class="upload-text">Drag and drop your image here</div>
                        <div class="upload-subtext">or click to browse</div>
                        <button type="button" class="upload-btn" id="browseBtn">
                            <i class="fas fa-folder-open"></i>
                            Browse Files
                        </button>
                    </div>

                    <input type="file" id="mainImage" name="main_image" accept="image/*" style="display: none;">

                    <div class="image-preview" id="imagePreview" style="<?= !empty($article['main_image']) ? 'display:block;' : 'display:none;' ?>">
                        <?php if (!empty($article['main_image'])): ?>
                            <img class="preview-image" id="previewImage" src="../<?= htmlspecialchars($article['main_image']) ?>" alt="Preview">
                            <div class="image-info" id="imageInfo">
                                <strong>File:</strong> <?= basename($article['main_image']) ?>
                            </div>
                        <?php else: ?>
                            <img class="preview-image" id="previewImage" alt="Preview">
                            <div class="image-info" id="imageInfo"></div>
                        <?php endif; ?>
                        <button type="button" class="remove-image" id="removeImage">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Paragraph -->
            <div class="form-group">
                <label class="form-label" for="mainParagraph">
                    Main Paragraph <span class="required">*</span>
                </label>
                <textarea
                    id="mainParagraph"
                    name="main_paragraph"
                    class="form-input form-textarea"
                    placeholder="Write the main content of your article. This should be the primary focus and key message you want to convey to your readers."
                    style="min-height: 150px;"
                    required><?= htmlspecialchars($article['main_paragraph']) ?></textarea>
                <div class="char-counter" data-max="5000">0 characters</div>
            </div>

            <!-- Second Paragraph -->
            <div class="form-group">
                <label class="form-label" for="secondParagraph">
                    Second Paragraph <span class="required">*</span>
                </label>
                <textarea
                    id="secondParagraph"
                    name="second_paragraph"
                    class="form-input form-textarea"
                    placeholder="Add supporting content, additional details, or expand on your main points. This paragraph should complement and enhance your main message."
                    style="min-height: 150px;"
                    required><?= htmlspecialchars($article['second_paragraph']) ?></textarea>
                <div class="char-counter" data-max="5000">0 characters</div>
            </div>

            <!-- User ID (Hidden for now, you can modify based on your authentication system) -->
            <input type="hidden" name="user_id" value="2">

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="publishBtn">
                    <i class="fas fa-paper-plane"></i>
                    Edit Article
                </button>
            </div>
        </form>
    </div>

    <script>
        const imageUploadArea = document.getElementById('imageUploadArea');
        const mainImageInput = document.getElementById('mainImage');
        const browseBtn = document.getElementById('browseBtn');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const removeImageBtn = document.getElementById('removeImage');
        const imageInfo = document.getElementById('imageInfo');
        const form = document.getElementById('articleForm');

        let selectedFile = null;

        // ---- Drag & Drop ----
        imageUploadArea.addEventListener('dragover', e => {
            e.preventDefault();
            imageUploadArea.classList.add('drag-over');
        });

        imageUploadArea.addEventListener('dragleave', e => {
            e.preventDefault();
            if (!imageUploadArea.contains(e.relatedTarget)) {
                imageUploadArea.classList.remove('drag-over');
            }
        });

        imageUploadArea.addEventListener('drop', e => {
            e.preventDefault();
            imageUploadArea.classList.remove('drag-over');

            const files = e.dataTransfer.files;
            if (files.length && files[0].type.startsWith('image/')) {
                handleFileSelect(files[0]);
            }
        });

        // ---- Browse button click ----
        browseBtn.addEventListener('click', () => mainImageInput.click());

        // ---- Clicking the upload area triggers file input ----
        imageUploadArea.addEventListener('click', e => {
            if (e.target === imageUploadArea || e.target.closest('.upload-content')) {
                mainImageInput.click();
            }
        });

        // ---- File input change ----
        mainImageInput.addEventListener('change', e => {
            if (e.target.files.length) {
                handleFileSelect(e.target.files[0]);
            }
        });

        // ---- Handle selected file ----
        function handleFileSelect(file) {
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB.');
                return;
            }

            selectedFile = file;

            // Set the file on the input to guarantee PHP sees it
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            mainImageInput.files = dataTransfer.files;

            const reader = new FileReader();
            reader.onload = e => {
                previewImage.src = e.target.result;
                imagePreview.style.display = 'block';
                imageUploadArea.querySelector('.upload-content').style.display = 'none';
                imageUploadArea.classList.add('has-image');

                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                imageInfo.innerHTML = `
      <strong>File:</strong> ${file.name}<br>
      <strong>Size:</strong> ${fileSize} MB<br>
      <strong>Type:</strong> ${file.type}
    `;
            };
            reader.readAsDataURL(file);
        }

        // ---- Remove selected file ----
        removeImageBtn.addEventListener('click', () => {
            selectedFile = null;
            mainImageInput.value = '';
            imagePreview.style.display = 'none';
            imageUploadArea.querySelector('.upload-content').style.display = 'block';
            imageUploadArea.classList.remove('has-image');
        });
    </script>
</body>

</html>