<?php
session_start();

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'USER' && $_SESSION['role'] !== 'ADMIN')) {
    header("Location: auth/signin.php");
    exit;
}


$user_id = $_SESSION['user_id'];


require_once "config/database_conn.php";

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);


$articles_stmt = $pdo->prepare("SELECT * FROM articles WHERE user_id = ? ORDER BY created_at DESC");
$articles_stmt->execute([$user_id]);
$articles = $articles_stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="asset/css/profilepage.css"/>
</head>

<body>
    <?php
    include_once "includes/header.php";
    ?>

    <div class="profile-container">
        <div class="left-container">
            <!-- user info form -->
            <div class="user-profile-form">
                <div class="form-header">
                    <h2>Profile Information</h2>
                </div>

                <?php if (!empty($users)): ?>
                    <?php $user = $users[0]; ?>

                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="form-value"><?php echo htmlspecialchars($user['username']); ?></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="form-value"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">User Role</label>
                        <div class="form-value role"><?php echo $user['role']; ?></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Member Since</label>
                        <div class="form-value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Statistics</label>
                        <div class="form-stats">
                            <div class="stat-group">
                                <div class="form-label">Articles</div>
                                <div class="form-value"><?php echo count($articles); ?></div>
                            </div>
                            <div class="stat-group">
                                <div class="form-label">Categories</div>
                                <div class="form-value"><?php echo count(array_unique(array_column($articles, 'category'))); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="add-article" style="margin-top: 5px;">
                        <button style="background-color: black; padding: 8px; width: 100%;"><a href="includes/articleadd.php" style="font-size:medium; color: white; text-decoration: none; ">Add Article</a></button>
                    </div>

                <?php else: ?>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div class="form-value">User Not Found</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="right-container">
            <!-- articles fetch -->
            <div class="articles-header">
                <h2 class="articles-title">Published Articles</h2>
                <p class="articles-count"><?php echo count($articles); ?> articles</p>
            </div>

            <div class="articles-container">
                <?php if (empty($articles)): ?>
                    <div class="no-articles">
                        <div class="no-articles-icon">📝</div>
                        <div class="no-articles-text">No articles published yet</div>
                        <div class="no-articles-subtext">Start creating your first article today!</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($articles as $article): ?>
                        <div class="article-card">
                            <?php if (!empty($article['main_image'])): ?>
                                <img src="<?php echo htmlspecialchars($article['main_image']); ?>" alt="Article Image" class="article-image">
                            <?php endif; ?>

                            <h3 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h3>

                            <p class="article-excerpt">
                                <?php echo htmlspecialchars(substr($article['main_paragraph'], 0, 120)) . '...'; ?>
                            </p>

                            <div class="article-meta">
                                <span class="article-category"><?php echo htmlspecialchars($article['category'] ?? 'Uncategorized'); ?></span>
                                <span class="article-date"><?php echo date('M j, Y', strtotime($article['created_at'])); ?></span>
                            </div>
                            <div><button class="view-btn" style=""><a style="text-decoration: none; color: white;" href="includes/viewarticle.php?id=<?= $article['id'] ?>">View Article</a></button></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Simple hover effects for articles
        const articleCards = document.querySelectorAll('.article-card');
        articleCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Smooth scrolling for articles container
        const articlesContainer = document.querySelector('.articles-container');
        if (articlesContainer) {
            articlesContainer.style.scrollBehavior = 'smooth';
        }
    </script>

</body>

</html>