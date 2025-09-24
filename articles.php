<?php
require_once 'config/database_conn.php';

// Fetch all articles
$stmt = $pdo->prepare("SELECT * FROM articles ORDER BY id DESC");
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles | Global News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/articles.css"/>
</head>
<body>
    <!-- Header -->
    <div class="header-wrapper">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <a href="index.php" style="text-decoration: none;"><div class="logo-text">TONews</div></a>
            </div>
            <div class="header-actions">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Search articles...">
                </div>
            </div>
        </div>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Latest Articles</h1>
        <p class="page-subtitle">Discover the most recent stories and insights from our global network of journalists</p>
        
        <div class="stats-bar">
            <div class="stat-item">
                <span class="stat-number"><?= count($articles) ?></span>
                <span class="stat-label">Articles</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?= count(array_unique(array_filter(array_column($articles, 'category')))) ?></span>
                <span class="stat-label">Categories</span>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-tabs">
            <button class="filter-tab active" onclick="filterArticles('all')">All</button>
            <?php
            $categories = array_unique(array_filter(array_column($articles, 'category')));
            foreach ($categories as $category):
            ?>
                <button class="filter-tab" onclick="filterArticles('<?= strtolower($category) ?>')"><?= htmlspecialchars($category) ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Articles Grid -->
    <div class="news-section">
        <?php if (empty($articles)): ?>
            <div class="articles-grid">
                <div class="empty-state">
                    <i class="fas fa-newspaper empty-icon"></i>
                    <h2 class="empty-title">No Articles Available</h2>
                    <p>Check back later for the latest news and updates.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($articles as $article): ?>
                    <?php 
                    $imagePath = __DIR__ . '/uploads/' . basename($article['main_image']); 
                    $imageUrl  = 'uploads/' . basename($article['main_image']); 
                    ?>
                    
                    <div class="news-card" 
                         data-category="<?= strtolower($article['category'] ?? '') ?>" 
                         onclick="window.location.href='view_article.php?id=<?= $article['id'] ?>'">
                        
                        <div class="image-wrapper">
                            <?php if (!empty($article['main_image']) && file_exists($imagePath)): ?>
                                <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="news-image">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400&h=300&fit=crop" alt="No Image" class="news-image">
                            <?php endif; ?>
                            
                            <div class="image-overlay"></div>
                            
                            <?php if (!empty($article['category'])): ?>
                                <div class="category-badge">
                                    <?= htmlspecialchars($article['category']) ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-actions">
                                <button class="action-btn" onclick="event.stopPropagation(); bookmarkArticle(this)" title="Bookmark">
                                    <i class="far fa-bookmark"></i>
                                </button>
                                <button class="action-btn" onclick="event.stopPropagation(); likeArticle(this)" title="Like">
                                    <i class="far fa-heart"></i>
                                </button>
                                <button class="action-btn" onclick="event.stopPropagation(); shareArticle(<?= $article['id'] ?>)" title="Share">
                                    <i class="fas fa-share"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="news-content">
                            <div class="news-meta">
                                <div class="meta-left">
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span><?= date('M j, Y', strtotime($article['created_at'])) ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?= date('g:i A', strtotime($article['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <h3 class="news-title"><?= htmlspecialchars($article['title']) ?></h3>
                            <p class="news-summary"><?= htmlspecialchars(substr($article['main_paragraph'], 0, 160)) ?>...</p>
                            
                            <div class="card-footer">
                                <a href="includes/viewarticle.php?id=<?= $article['id'] ?>" class="read-more" onclick="event.stopPropagation()">
                                    Read Article
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Filter functionality
        function filterArticles(category) {
            const cards = document.querySelectorAll('.news-card');
            const tabs = document.querySelectorAll('.filter-tab');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach((card, index) => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    card.style.animation = 'none';
                    card.offsetHeight;
                    card.style.animation = `fadeInUp 0.8s ease ${index * 0.1}s forwards`;
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.news-card');
            
            cards.forEach(card => {
                const title = card.querySelector('.news-title').textContent.toLowerCase();
                const summary = card.querySelector('.news-summary').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || summary.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Like functionality
        function likeArticle(button) {
            const icon = button.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.classList.add('active');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                button.classList.remove('active');
            }
        }

        // Bookmark functionality
        function bookmarkArticle(button) {
            const icon = button.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.classList.add('active');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                button.classList.remove('active');
            }
        }

        // Share functionality
        function shareArticle(articleId) {
            const url = `${window.location.origin}/view_article.php?id=${articleId}`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Check out this article',
                    url: url
                });
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    const toast = document.createElement('div');
                    toast.textContent = 'Article link copied!';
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
                        document.body.removeChild(toast);
                    }, 3000);
                });
            }
        }

        // Add animation styles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>