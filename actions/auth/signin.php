<?php
session_start();
require_once '../../config/database_conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and Password required!";
        header("Location: ../../auth/signin.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];

            // Redirect based on role
            if ($user['role'] == 'ADMIN') {
                header("Location: ../../admin.php");
            } else {
                header("Location: ../../index.php");
            }
            exit;
        } else {
            $_SESSION['error'] = "Invalid login credentials!";
            header("Location: ../../auth/signin.php");
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: ../../auth/signin.php");
        exit;
    }
}
