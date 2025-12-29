<?php
require 'config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("
        SELECT * FROM uporabnik WHERE uporabnisko_ime = ?
    ");
    $stmt->execute([$_POST['uporabnisko_ime']]);
    $user = $stmt->fetch();

   if ($user && password_verify($_POST['geslo'], $user['geslo'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['uporabnisko_ime'] = $user['uporabnisko_ime'];
    $_SESSION['role'] = $user['role'];   // ⬅️ TO JE KLJUČNO
    header("Location: dashboard.php");
    exit;


    } else {
        echo "Napačni podatki!";
    }
}
?>

<form method="post">
    <input name="uporabnisko_ime" placeholder="Uporabniško ime" required><br>
    <input type="password" name="geslo" placeholder="Geslo" required><br>
    <button type="submit">Prijava</button>
</form>
