<?php
$apiKey = "80a7ba943cd447879fca2f9b2f1e9d76";
$url = "https://newsapi.org/v2/top-headlines?country=us&category=general&pageSize=70&page=1&apiKey=$apiKey";

// cURL request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "User-Agent: TO-News-App/1.0"
]);
$response = curl_exec($ch);
curl_close($ch);

$news_data = json_decode($response);
$articles = $news_data->articles ?? [];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TO NEWS - Latest News & Updates</title>
    <link rel="stylesheet" href="asset/css/style.css" />
</head>

<body>

    <?php include "includes/header.php"; ?>

    <!-- Main Container -->
    <div class="container">
        <!-- Featured Article -->
        <?php if (!empty($articles[0])): $featured = $articles[2]; ?>
            <a href="<?= $featured->url  ?>">
                <div class="featured-article">
                    <img src="<?= $featured->urlToImage ?? 'https://via.placeholder.com/1024x400' ?>" alt="Featured News">
                    <div class="featured-overlay">
                        <h2><?= htmlspecialchars($featured->title) ?></h2>
                    </div>
                </div>
            </a>
        <?php endif; ?>

        <!-- Sidebar -->
        <div class="sidebar">
            <?php for ($i = 21; $i <= 23; $i++):
                if (!empty($articles[$i])): $a = $articles[$i]; ?>
                    <a href="<?= $a->url ?>" style="text-decoration: none;">
                        <div class="sidebar-article">
                            <img src="<?= $a->urlToImage ?? 'https://via.placeholder.com/80' ?>" alt="News">
                            <div class="sidebar-content">
                                <h3 style="height: 3em; overflow: hidden;"><?= htmlspecialchars($a->title) ?></h3>
                                <p style="height: 5em; overflow: hidden;"><?= htmlspecialchars($a->description ?? '') ?></p>
                                <div class="article-meta"><?= date("M d, H:i", strtotime($a->publishedAt)) ?></div>
                            </div>
                        </div>
                    </a>
            <?php endif;
            endfor; ?>
        </div>
    </div>

    <!-- Trending News -->
    <section class="trending-section">
        <div class="container" style="display: block;">
            <div class="section-header">
                <h2 class="section-title">Trending News</h2>
                <a href="globalnews.php" class="see-all">See All →</a>
            </div>
            <div class="trending-grid">
                <?php for ($i = 18; $i <= 20; $i++):
                    if (!empty($articles[$i])): $t = $articles[$i]; ?>
                        <a href="<?= $t->url ?>" style ="text-decoration: none;">
                            <div class="trending-card">
                                <img src="<?= $t->urlToImage ?? 'https://via.placeholder.com/400x200' ?>" alt="News">
                                <div class="trending-content">
                                    <h3 style="height: 3em; overflow: hidden;"><?= htmlspecialchars($t->title) ?></h3>
                                    <p style="height: 3em; overflow: hidden;"><?= htmlspecialchars($t->description ?? '') ?></p>
                                    <div class="article-meta"><?= date("M d, H:i", strtotime($t->publishedAt)) ?></div>
                                </div>
                            </div>
                        </a>
                <?php endif;
                endfor; ?>
            </div>
        </div>
    </section>

    <!-- Latest News -->
    <section class="latest-news">
        <div class="container" style="display: block;">
            <div class="section-header">
                <h2 class="section-title">Latest News</h2>
                <a href="globalnews.php" class="see-all">See All →</a>
            </div>
            <div class="news-grid">
                <?php for ($i = 25; $i <= 28; $i++):
                    if (!empty($articles[$i])): $l = $articles[$i]; ?>
                        <a href="<?= $l->url?>" style="text-decoration: none;">
                            <div class="news-card">
                            <img src="<?= $l->urlToImage ?? 'https://via.placeholder.com/300x150' ?>" alt="News">
                            <div class="news-card-content">
                                <h4 style="height: 3em; overflow:hidden;"><?= htmlspecialchars($l->title) ?></h4>
                                <div class="article-meta"><?= date("M d, H:i", strtotime($l->publishedAt)) ?></div>
                            </div>
                        </div>
                        </a>
                <?php endif;
                endfor; ?>
            </div>
        </div>
    </section>

    <!-- Featured Large Article -->
    <section class="container" style="display: block;">
        <?php if (!empty($articles[28])): $f = $articles[28]; ?>
            <a href="<?= $f->url?>" style="text-decoration: none;">
                <div class="featured-large">
                <img src="<?= $f->urlToImage ?? 'https://via.placeholder.com/600x300' ?>" alt="News">
                <div class="featured-large-content">
                    <h2><?= htmlspecialchars($f->title) ?></h2>
                    <p><?= htmlspecialchars($f->description ?? '') ?></p>
                    <div class="article-meta">Published <?= date("M d, H:i", strtotime($f->publishedAt)) ?></div>
                </div>
            </div>
            </a>
        <?php endif; ?>
    </section>

    <!-- Weekly Highlights / Fun News -->
    <section class="weekly-highlights">
        <div class="container" style="display: block;">
            <div class="section-header">
                <h2 class="section-title">Weekly Highlights</h2>
                <a href="globalnews.php" class="see-all">See All →</a>
            </div>
            <div class="highlights-grid">
                <?php for ($i = 12; $i <= 14; $i++):
                    if (!empty($articles[$i])): $h = $articles[$i]; ?>
                        <a href="<?=$h->url?>" style="text-decoration: none;">
                            <div class="highlight-card">
                            <img src="<?= $h->urlToImage ?? 'https://via.placeholder.com/400x200' ?>" alt="News">
                            <div class="highlight-content">
                                <h3 style="height: 3em; overflow: hidden;"><?= htmlspecialchars($h->title) ?></h3>
                                <p style="height: 3em; overflow: hidden;"><?= htmlspecialchars($h->description ?? '') ?></p>
                                <div class="article-meta"><?= date("M d, H:i", strtotime($h->publishedAt)) ?></div>
                            </div>
                        </div>
                        </a>
                <?php endif;
                endfor; ?>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"; ?>
</body>

</html>