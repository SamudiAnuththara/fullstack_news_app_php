<?php
session_start();
require_once '../../config/database_conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username    = $_POST['username'];
    $email       = $_POST['email'];
    $password    = $_POST['password'];
    $re_password = $_POST['re-password'];

    if ($password !== $re_password) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: ../../auth/signup.php");
        exit;
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->rowCount() > 0) {
        $_SESSION['error'] = "Email already exists!";
        header("Location: ../../auth/signup.php");
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'USER')");
        $stmt->execute([$username, $email, $hashedPassword]);

        $_SESSION['success'] = "Signup successful! Please login.";
        header("Location: ../../auth/signin.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: ../../auth/signup.php");
        exit;
    }
}
?>
