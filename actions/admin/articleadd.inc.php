<?php

session_start();

$user_id = null;

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'USER' && $_SESSION['role'] !== 'ADMIN')) {
    header("Location: ../../auth/signin.php");
    exit;
}


$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title            = $_POST["title"];
    $main_paragraph   = $_POST["main_paragraph"];
    $second_paragraph = $_POST["second_paragraph"];
    $category         = $_POST["category"];

    try {
        require_once "../../config/database_conn.php";

        $main_image = null;
        if (!empty($_FILES["main_image"]["name"])) {
            $uploadDir = __DIR__ . "/../../uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $filename   = time() . "_" . basename($_FILES["main_image"]["name"]);
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES["main_image"]["tmp_name"], $targetPath)) {
                $main_image = "uploads/" . $filename;
            } else {
                $error = urlencode("Failed to upload image");
                header("Location: ../../admin.php?error=$error");
                exit();
            }
        }

        // insert into database
        $stmt = $pdo->prepare("
            INSERT INTO articles (title, main_image, main_paragraph, second_paragraph, category, user_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        if ($stmt->execute([$title, $main_image, $main_paragraph, $second_paragraph, $category, $user_id])) {
            if ($_SESSION['role'] == "USER") {
                header("Location: ../../userprofile.php");
                exit();
            } else {
                header("Location: ../../admin.php?success=Article+added+successfully");
                exit();
            }
        } else {
            if ($_SESSION['role'] == "USER") {
                header("Location: ../../userprofile.php");
                exit();
            }
            header("Location: ../../admin.php?error=Failed+to+add+article");
            exit();
        }
    } catch (PDOException $e) {
        $error = urlencode("Database error: " . $e->getMessage());
        header("Location: ../../admin.php?error=$error");
        exit();
    }
} else {
    header("Location: ../../admin.php");
    exit();
}
