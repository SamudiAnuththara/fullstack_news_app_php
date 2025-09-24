<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../auth/signin.php");
    exit;
}
$apiKey = "80a7ba943cd447879fca2f9b2f1e9d76";
$url = "https://newsapi.org/v2/top-headlines?country=us&category=general&pageSize=4&page=2&apiKey=$apiKey";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "User-Agent: TO-News-App/1.0"
]);
$response = curl_exec($ch);
curl_close($ch);


$news_data = json_decode($response, true);
$articles = $news_data['articles'] ?? [];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Form with News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../asset/css/useradd.css" rel="stylesheet" />
</head>

<body>
    <div class="container">

        <?php
        require_once '../config/database_conn.php';

        if (!isset($_GET['id']) || empty($_GET['id'])) {
            die("User ID is missing.");
        }

        $id = intval($_GET['id']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            die("User not found.");
        }
        ?>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-header">
                <h2>Update User</h2>
                <p>Keep remeber the role</p>
            </div>

            <form action="../actions/admin/usereditor.php?id=<?= $id ?>" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user["username"]) ?>" id="username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user["email"]) ?>" id="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" value="<?= htmlspecialchars($user["password"]) ?>" id="password" required disabled>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" value="<?= htmlspecialchars($user["password"]) ?>" required disabled>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select class="form-control" name="role" id="role" required>
                        <option value="ADMIN" <?= $user['role'] === 'ADMIN' ? 'selected' : '' ?>>ADMIN</option>
                        <option value="USER" <?= $user['role'] === 'USER' ? 'selected' : '' ?>>USER</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-rocket"></i> Update User
                </button>
            </form>

            <a href="../admin.php" class="btn btn-secondary">
                <i class="fas fa-shield-alt"></i> Admin Dashboard
            </a>
        </div>

        <!-- News Section -->
        <div class="news-section">
            <div class="news-header">
                <h2>Latest News</h2>
                <div class="news-badge">Live</div>
            </div>

            <?php foreach ($articles as $news): ?>
                <div class="news-card">
                    <?php if (!empty($news['urlToImage'])): ?>
                        <img src="<?= htmlspecialchars($news['urlToImage']) ?>" class="news-image" alt="<?= htmlspecialchars($news['title']) ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/400x200?text=No+Image" class="news-image" alt="No Image">
                    <?php endif; ?>
                    <div class="news-content">
                        <div class="news-category"><?= htmlspecialchars($news['source']['name'] ?? 'General') ?></div>
                        <h3 class="news-title"><?= htmlspecialchars($news['title'] ?? 'No title') ?></h3>
                        <p class="news-summary"><?= htmlspecialchars($news['description'] ?? 'No description available.') ?></p>
                        <a href="<?= htmlspecialchars($news['url']) ?>" target="_blank" class="news-link">Read more</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</body>

</html>