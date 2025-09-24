<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live News Feed</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="asset/css/globalnews.css"/>
</head>
<body>
  <?php include "includes/header.php"; ?>
  
  <div class="header-wrapper">
    <div class="live-badge">
      <div class="live-dot"></div>
      <span>Live</span>
    </div>
    <h1><i class="fas fa-globe-americas"></i> Global News</h1>
  </div>

  <div class="news-container">
    <?php
      $url = "https://newsapi.org/v2/everything?q=apple&from=2025-09-21&to=2025-09-21&sortBy=popularity&apiKey=80a7ba943cd447879fca2f9b2f1e9d76";

      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


      curl_setopt($ch, CURLOPT_HTTPHEADER, [
          "User-Agent: MyNewsApp/1.0" 
      ]);

      $response = curl_exec($ch);
      curl_close($ch);

      if ($response === false) {
        echo "<div class='no-news'><i class='fas fa-exclamation-triangle'></i><p style='color:#dc3545;'>Error fetching news data.</p></div>";
        exit;
      }

      $news_data = json_decode($response);

      if (!empty($news_data->articles)) {
        $articleCount = 0;
        foreach ($news_data->articles as $article) {
          $title = htmlspecialchars($article->title ?? "No title");
          $description = htmlspecialchars($article->description ?? "No description available.");
          $urlToImage = $article->urlToImage ?? "https://via.placeholder.com/400x200?text=No+Image";
          $urlLink = htmlspecialchars($article->url ?? "#");
          $source = htmlspecialchars($article->source->name ?? "Unknown");
          $publishedAt = !empty($article->publishedAt) ? date("M d, Y H:i", strtotime($article->publishedAt)) : "Unknown";
          
          $badges = ['Breaking', 'Trending', 'Hot', 'Latest'];
          $showBadge = $articleCount < 3; // Show badge only on first 3 articles
          $randomBadge = $badges[array_rand($badges)];
          ?>
            <div class="news-card">
              <div class="image-wrapper">
                <img src="<?= $urlToImage ?>" class="news-image" alt="News Image">
                <div class="image-overlay"></div>
                <?php if ($showBadge): ?>
                  <div class="trending-badge"><?= $randomBadge ?></div>
                <?php endif; ?>
                <button class="bookmark-btn" onclick="toggleBookmark(this)">
                  <i class="far fa-bookmark"></i>
                </button>
              </div>
              <div class="news-content">
                <div class="news-meta">
                  <span class="source-highlight"><?= $source ?></span>
                  <span><i class="far fa-clock"></i> <?= $publishedAt ?></span>
                </div>
                <div class="news-title" style="height: 2.5em; overflow: hidden;"><?= $title ?></div>
                <div class="news-description" style="height: 3em; overflow: hidden;"><?= $description ?></div>
                <div class="card-actions">
                  <a href="<?= $urlLink ?>" target="_blank" class="read-more">
                    <span>Read More</span>
                    <i class="fas fa-external-link-alt"></i>
                  </a>
                </div>
              </div>
            </div>
          <?php
          $articleCount++;
        }
      } else {
        echo "<div class='no-news'><i class='fas fa-newspaper'></i><p>No news available right now. (Check API key or quota)</p></div>";
      }
    ?>
  </div>

  <script>
    function toggleBookmark(button) {
      const icon = button.querySelector('i');
      if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        button.style.background = '#dc3545';
        button.style.color = 'white';
      } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        button.style.background = 'rgba(0, 0, 0, 0.7)';
        button.style.color = 'white';
      }
    }

    function shareArticle(url) {
      if (navigator.share) {
        navigator.share({
          title: 'Check out this news article',
          url: url
        });
      } else {
        navigator.clipboard.writeText(url);
      }
    }

    function likeArticle(button) {
      const icon = button.querySelector('i');
      if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        button.style.background = '#dc3545';
        button.style.color = 'white';
      } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
        button.style.background = '#f8f9fa';
        button.style.color = '#666';
      }
    }

    // Add scroll animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);

    document.addEventListener('DOMContentLoaded', () => {
      const cards = document.querySelectorAll('.news-card');
      cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(card);
      });
    });
  </script>
</body>
</html>