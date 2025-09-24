<?php
session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../../auth/signin.php");
    exit;
}

require_once '../../config/database_conn.php';

if (isset($_GET['id'])) {
    $userId = (int) $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM articles WHERE user_id = :id");
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: ../../admin.php?msg=User+deleted+successfully");
            exit;
        } else {
            header("Location: ../../admin.php?error=Failed+to+delete+user");
            exit;
        }
    } catch (PDOException $e) {
        header("Location: ../../admin.php?error=" . urlencode("Error deleting user: " . $e->getMessage()));
        exit;
    }
} else {
    header("Location: ../../admin.php?error=Invalid+request");
    exit;
}
