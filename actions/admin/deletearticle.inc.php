<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../../auth/signin.php");
    exit;
}


require_once '../../config/database_conn.php'; 

if (isset($_GET['id'])) {
    $articleId = (int) $_GET['id']; 

    try {

        $stmt = $pdo->prepare("SELECT main_image FROM articles WHERE id = :id");
        $stmt->bindParam(':id', $articleId, PDO::PARAM_INT);
        $stmt->execute();
        $article = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$article) {
            header("Location: ../../admin.php?error=Article+not+found");
            exit;
        }


        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $stmt->bindParam(':id', $articleId, PDO::PARAM_INT);

        if ($stmt->execute()) {
            if (!empty($article['main_image']) && file_exists('../../' . $article['main_image'])) {
                unlink('../../' . $article['main_image']);
            }

            header("Location: ../../admin.php?msg=Article+deleted+successfully");
            exit;
        } else {
            header("Location: ../../admin.php?error=Failed+to+delete+article");
            exit;
        }
    } catch (PDOException $e) {
        die("Error deleting article: " . $e->getMessage());
    }
} else {
    header("Location: ../../admin.php?error=Invalid+request");
    exit;
}
