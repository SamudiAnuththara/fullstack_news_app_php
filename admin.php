<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: auth/signin.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="asset/css/dashboard.css" />
    <link rel="stylesheet" href="asset/css/model-form.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .article-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .item-image {
            margin-right: 1rem;
        }

        .item-image img.thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">DashBoard</div>
            </div>
            <nav class="nav-menu">
                <div class="nav-item active" onclick="showPage('users')">
                    Users
                </div>
                <div class="nav-item" onclick="showPage('articles')">
                    Articles
                </div>
                <a href="index.php" style="text-decoration: none;">
                    <div class="nav-item">
                        Home
                    </div>
                </a>
                <a href="userprofile.php" style="text-decoration: none;">
                    <div class="nav-item">
                        Profile
                    </div>
                </a>
                <a href="actions/auth/logout.php" style="text-decoration: none;">
                    <div class="nav-item" onclick="logout()" style="margin-top: 50px; border-top: 1px solid rgba(255, 71, 87, 0.2); padding-top: 20px;">
                        Logout
                    </div>
                </a>

            </nav>
        </div>

        <div class="main-content">
            <div class="header">
                <h1 class="header-title" id="page-title">Users Dashboard</h1>
                <div class="user-info">
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </div>
            </div>

            <!-- Users Page -->
            <?php
            require_once "config/database_conn.php";

            // Fetch all users
            $stmt = $pdo->query("SELECT * FROM users");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- Users Page -->
            <div id="users-page" class="page-content">
                <div class="content-section">
                    <h2 class="section-title">Recent Users</h2>
                    <div class="add-user">
                        <button class="add-user-btn"><a href="includes/useradd.php">Add User</a></button>
                    </div>

                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <div class="user-item">
                                <div class="user-info-group">
                                    <div class="user-info-label">Username</div>
                                    <div class="user-info-value"><?= htmlspecialchars($user['username']) ?></div>
                                </div>
                                <div class="user-info-group">
                                    <div class="user-info-label">Email Address</div>
                                    <div class="user-info-value"><?= htmlspecialchars($user['email']) ?></div>
                                </div>
                                <div class="user-info-group">
                                    <div class="user-info-label">Role</div>
                                    <div class="user-info-value"><?= htmlspecialchars($user['role']) ?></div>
                                </div>
                                <div class="action-buttons">
                                    <a href="includes/useredit.php?id=<?= $user['id'] ?>" class="action-btn btn-edit">Edit</a>
                                    <a href="actions/admin/deleteuser.inc.php?id=<?= $user['id'] ?>"
                                        class="action-btn btn-delete"
                                        onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($user['username']) ?>?');">
                                        Delete
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No users found.</p>
                    <?php endif; ?>
                </div>
            </div>


            <?php
            if (isset($_GET['success'])) {
                echo '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
                unset($_SESSION["success"]);
            }

            if (isset($_GET['error'])) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['error']) . '</div>';
                unset($_SESSION["error"]);
            }
            ?>

            <?php
            require_once "config/database_conn.php";

            $stmt = $pdo->prepare("SELECT id, title, main_image FROM articles ORDER BY created_at DESC");
            $stmt->execute();
            $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>


            <!-- Articles Page -->
            <div id="articles-page" class="page-content hidden">
                <div class="content-section">
                    <h2 class="section-title">Articles</h2>
                    <div class="add-user">
                        <button class="add-user-btn">
                            <a href="includes/articleadd.php">Add Article</a>
                        </button>
                    </div>

                    <?php foreach ($articles as $article): ?>
                        <div class="article-item">
                            <div class="item-image">
                                <?php if (!empty($article['main_image'])): ?>
                                    <img src="<?= htmlspecialchars($article['main_image']) ?>" alt="Thumbnail" class="thumbnail">
                                <?php else: ?>
                                    <img src="assets/default-thumbnail.png" alt="No Image" class="thumbnail">
                                <?php endif; ?>
                            </div>
                            <div class="item-title"><?= htmlspecialchars($article['title']) ?></div>
                            <div class="action-buttons">
                                <a href="includes/editarticle.php?id=<?= $article['id'] ?>" class="action-btn btn-edit">Edit</a>
                                <a href="includes/viewarticle.php?id=<?= $article['id'] ?>" class="action-btn btn-view">View</a>
                                <a href="actions/admin/deletearticle.inc.php?id=<?= $article['id'] ?>"
                                    class="action-btn btn-delete"
                                    onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($article['title']) ?>?');">
                                    Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>


        </div>
    </div>

    <script src="asset/js/dasboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>