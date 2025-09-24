<?php

$dsn = "mysql:host=sql108.infinityfree.com;dbname=news_app";

$dbusername = "if0_40010326";
$dbpassword = "m1l5obNuPQVBUc";

try {
    $pdo = new PDO($dsn,$dbusername,$dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage(); 
}

?>