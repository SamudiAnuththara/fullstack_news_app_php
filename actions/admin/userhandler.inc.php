<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../../auth/signin.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirmPassword"];
    $email = $_POST["email"];
    $role = $_POST["role"];

    if ($password !== $confirm_password) {
        header("Location: ../../admin.php?error=Password+does+not+match");
        exit();
    }

    try {
        require_once "../../config/database_conn.php";

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);

        if ($stmt->execute([$username, $email, $hashed_password, $role])) {
            header("Location: ../../admin.php?success=User+added+successfully");
            exit();
        } else {
            header("Location: ../../admin.php?error=Failed+to+add+user");
            exit();
        }

    } catch (PDOException $e) {
        $error = urlencode("Database error: " . $e->getMessage());
        header("Location: ../../admin.php?error=$error");
        exit();
    }

} else {
    header("Location: ../../auth/signin.html");
    exit();
}
