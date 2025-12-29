<?php
require 'config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $ime = $_POST['ime'];
    $uporabnisko_ime = $_POST['uporabnisko_ime'];
    $email = $_POST['email'];
    $geslo = $_POST['geslo'];

    // 1️⃣ preveri EMAIL
    $checkEmail = $pdo->prepare("
        SELECT id FROM uporabnik WHERE email = ?
    ");
    $checkEmail->execute([$email]);

    if ($checkEmail->rowCount() > 0) {
        die("Uporabnik s tem e-mailom že obstaja.");
    }

    // 2️⃣ preveri UPORABNIŠKO IME
    $checkUsername = $pdo->prepare("
        SELECT id FROM uporabnik WHERE uporabnisko_ime = ?
    ");
    $checkUsername->execute([$uporabnisko_ime]);

    if ($checkUsername->rowCount() > 0) {
        die("Uporabniško ime je že zasedeno.");
    }

    // 3️⃣ hash gesla
    $hashedPassword = password_hash($geslo, PASSWORD_DEFAULT);

    // 4️⃣ INSERT uporabnika
    $stmt = $pdo->prepare("
        INSERT INTO uporabnik 
        (ime, uporabnisko_ime, email, geslo, datum_registracije, role)
        VALUES (?, ?, ?, ?, CURDATE(), 'user')
    ");

    $stmt->execute([
        $ime,
        $uporabnisko_ime,
        $email,
        $hashedPassword
    ]);

    header("Location: login.php");
    exit;
}
?>

<form method="post">
    <input name="ime" placeholder="Ime" required><br><br>
    <input name="uporabnisko_ime" placeholder="Uporabniško ime" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="geslo" placeholder="Geslo" required><br><br>
    <button type="submit">Registracija</button>
</form>
