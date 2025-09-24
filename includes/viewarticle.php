<?php
require '../config/database_conn.php';

// Get article ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Article ID is missing.");
}
$articleId = intval($_GET['id']);

// Fetch article
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
$stmt->execute([':id' => $articleId]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> | Global News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../asset/css/viewarticle.css"/>
</head>
<body>

    <div class="header-wrapper">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <a href="../index.php" class="logo-text">TONews</a>
            </div>
            <a href="javascript:history.back()" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>
    </div>

    <div class="article-container">

        <div class="article-header">
            <?php if (!empty($article['category'])): ?>
                <div class="category-badge">
                    <i class="fas fa-tag"></i>
                    <?= htmlspecialchars($article['category']) ?>
                </div>
            <?php endif; ?>

            <h1 class="article-title"><?= htmlspecialchars($article['title']) ?></h1>

            <div class="article-meta">
                <div class="meta-item">
                    <i class="fas fa-calendar-alt meta-icon"></i>
                    <span><?= date('F j, Y', strtotime($article['created_at'])) ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock meta-icon"></i>
                    <span><?= date('g:i A', strtotime($article['created_at'])) ?></span>
                </div>
            </div>
        </div>


        <div class="article-image-section">
            <?php if (!empty($article['main_image']) && file_exists('../' . $article['main_image'])): ?>
                <img src="../<?= htmlspecialchars($article['main_image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="article-image">
            <?php else: ?>
                <div class="no-image">
                    <i class="fas fa-image no-image-icon"></i>
                    <p>No image available for this article</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Article Content -->
        <div class="article-content">
            <!-- Main Paragraph -->
            <div class="content-section">
                <?= nl2br(htmlspecialchars($article['main_paragraph'])) ?>
            </div>

            <!-- Second Paragraph -->
            <div class="content-section">
                <?= nl2br(htmlspecialchars($article['second_paragraph'])) ?>
            </div>
        </div>

        <!-- Social Actions -->
        <div class="social-section">
            <h3 class="social-title">Share this article</h3>
            <div class="social-actions">
                <button class="social-btn" onclick="likeArticle(this)">
                    <i class="far fa-heart"></i>
                    <span>Like</span>
                </button>
                <button class="social-btn" onclick="bookmarkArticle(this)">
                    <i class="far fa-bookmark"></i>
                    <span>Save</span>
                </button>
                <button class="social-btn" onclick="shareArticle('twitter')">
                    <i class="fab fa-twitter"></i>
                    <span>Twitter</span>
                </button>
                <button class="social-btn" onclick="shareArticle('facebook')">
                    <i class="fab fa-facebook"></i>
                    <span>Facebook</span>
                </button>
                <button class="social-btn" onclick="shareArticle('linkedin')">
                    <i class="fab fa-linkedin"></i>
                    <span>LinkedIn</span>
                </button>
                <button class="social-btn" onclick="copyLink()">
                    <i class="fas fa-link"></i>
                    <span>Copy Link</span>
                </button>
            </div>
        </div>

    <script>
        // Like functionality
        function likeArticle(button) {
            const icon = button.querySelector('i');
            const text = button.querySelector('span');
            
            if (button.classList.contains('liked')) {
                button.classList.remove('liked');
                icon.classList.remove('fas');
                icon.classList.add('far');
                text.textContent = 'Like';
            } else {
                button.classList.add('liked');
                icon.classList.remove('far');
                icon.classList.add('fas');
                text.textContent = 'Liked';
                
                // Add animation
                button.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    button.style.transform = '';
                }, 200);
            }
        }

        // Bookmark functionality
        function bookmarkArticle(button) {
            const icon = button.querySelector('i');
            const text = button.querySelector('span');
            
            if (icon.classList.contains('fas')) {
                icon.classList.remove('fas');
                icon.classList.add('far');
                text.textContent = 'Save';
                button.style.background = 'white';
                button.style.color = '#6b7280';
            } else {
                icon.classList.remove('far');
                icon.classList.add('fas');
                text.textContent = 'Saved';
                button.style.background = '#dc2626';
                button.style.color = 'white';
                
                // Add animation
                button.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    button.style.transform = '';
                }, 200);
            }
        }

        // Share functionality
        function shareArticle(platform) {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            
            let shareUrl;
            switch(platform) {
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                    break;
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'linkedin':
                    shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
                    break;
            }
            
            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        }

        // Copy link functionality
        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                // Create toast notification
                const toast = document.createElement('div');
                toast.textContent = 'Link copied to clipboard!';
                toast.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #dc2626;
                    color: white;
                    padding: 1rem 1.5rem;
                    border-radius: 8px;
                    font-weight: 600;
                    z-index: 1000;
                    animation: slideIn 0.3s ease;
                `;
                
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.style.animation = 'slideOut 0.3s ease forwards';
                    setTimeout(() => document.body.removeChild(toast), 300);
                }, 2000);
            });
        }

        // Add CSS for toast animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Smooth scroll to top on page load
        window.scrollTo({ top: 0, behavior: 'smooth' });
    </script>
</body>
</html>