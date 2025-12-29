<?php
$host = "localhost";
$db = "training_app";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );
    echo "Povezava z bazo uspešna!";
} catch (PDOException $e) {
    die("Napaka pri povezavi z bazo: " . $e->getMessage());
}
