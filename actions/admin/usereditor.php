<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../../auth/signin.php");
    exit;
}


require '../../config/database_conn.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("User ID is missing.");
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = $_POST['role'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirmPassword'];

    if (empty($username) || empty($email) || empty($role)) {
        die("All fields except password are required.");
    }

    $passwordSql = "";
    $params = [
        ':username' => $username,
        ':email'    => $email,
        ':role'     => $role,
        ':id'       => $id
    ];

    if (!empty($password)) {
        if ($password !== $confirm) {
            die("Passwords do not match.");
        }
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $passwordSql = ", password = :password";
        $params[':password'] = $hashed;
    }


    $sql = "UPDATE users SET username = :username, email = :email, role = :role $passwordSql WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header("Location: ../../admin.php?msg=User+updated");
    exit;
}
