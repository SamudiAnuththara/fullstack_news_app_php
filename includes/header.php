<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TO NEWS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        .header {
            width: 100%;
            background: black;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            width: 90%;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
        }

        .logo span {
            color: #ff4757;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #ff4757;
        }
    </style>
</head>

<body>
<header class="header">
    <nav class="nav-container">
        <div class="logo"><span>TO</span>NEWS</div>
        <ul class="nav-links">
            <li><a href="index.php">HOME</a></li>
            <li><a href="articles.php">NEWS</a></li>
            <li><a href="globalnews.php">GLOBAL</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Logged in -->
                <?php if ($_SESSION['role'] === 'ADMIN'): ?>
                    <li><a href="admin.php">ADMIN</a></li>
                <?php endif; ?>
                    <li><a href="userprofile.php">PROFILE</a></li>
                <li><a href="actions/auth/logout.php">LOGOUT</a></li>
            <?php else: ?>
                <!-- Not logged in -->
                <li><a href="auth/signin.php">LOGIN</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
</body>
</html>
