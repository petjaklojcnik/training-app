<?php
require_once "../includes/auth.php";

// ali
require_once "../includes/auth.php";  // če file v trainings/


$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM trening WHERE id=? AND uporabnik_id=?");
    $stmt->execute([$id, $_SESSION['user_id']]);
}

header("Location: list.php");
exit;


if (!isAdmin()) {
    die("Nimaš dovoljenja za brisanje");
}
