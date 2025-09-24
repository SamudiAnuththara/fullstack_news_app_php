<?php

session_start();

if ($_SESSION['role'] !== 'ADMIN') {
    header("Location: ../../auth/signin.php");
    exit;
}


require '../../config/database_conn.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Article ID is missing.");
}
$articleId = intval($_GET['id']);


$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
$stmt->execute([':id' => $articleId]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article not found.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $main_paragraph = trim($_POST['main_paragraph']);
    $second_paragraph = trim($_POST['second_paragraph']);
    $category = $_POST['category'];
    $user_id = intval($_POST['user_id'] ?? 0);

    if (empty($title) || empty($main_paragraph) || empty($second_paragraph) || empty($category)) {
        die("All fields are required.");
    }

    $params = [
        ':title' => $title,
        ':main_paragraph' => $main_paragraph,
        ':second_paragraph' => $second_paragraph,
        ':category' => $category,
        ':user_id' => $user_id,
        ':id' => $articleId
    ];

    $main_image_sql = "";
    if (!empty($_FILES['main_image']['name']) && $_FILES['main_image']['error'] === 0) {
        $uploadDir = __DIR__ . "/../../uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $filename = time() . "_" . basename($_FILES['main_image']['name']);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['main_image']['tmp_name'], $targetPath)) {

            if (!empty($article['main_image']) && file_exists('../../' . $article['main_image'])) {
                unlink('../../' . $article['main_image']);
            }
            $main_image = "uploads/" . $filename;
            $main_image_sql = ", main_image = :main_image";
            $params[':main_image'] = $main_image;
        } else {
            die("Failed to upload image.");
        }
    }


    $sql = "UPDATE articles SET title = :title, main_paragraph = :main_paragraph, 
            second_paragraph = :second_paragraph, category = :category, user_id = :user_id
            $main_image_sql
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header("Location: ../../admin.php?msg=Article+updated");
    exit;
}
