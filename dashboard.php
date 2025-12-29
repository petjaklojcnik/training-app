<?php


require 'includes/auth.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


?>

<h1>Dashboard</h1>
<p>Uspešno ste prijavljeni.</p>

<a href="trainings/list.php">Moji treningi</a><br>
<a href="logout.php">Odjava</a>
