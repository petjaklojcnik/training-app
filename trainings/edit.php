<?php
require_once "../includes/auth.php";
  // če file v root
// ali
require_once "../includes/auth.php";  // če file v trainings/


$id = $_GET['id'] ?? null;
if (!$id) exit("Ni izbranega treninga.");

// Pridobi obstoječe podatke
$stmt = $pdo->prepare("SELECT * FROM trening WHERE id = ? AND uporabnik_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$trening = $stmt->fetch();
if (!$trening) exit("Trening ne obstaja.");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("
        UPDATE trening SET naslov=?, datum=?, skupna_razdalja_km=?
        WHERE id=? AND uporabnik_id=?
    ");
    $stmt->execute([
        $_POST['naslov'],
        $_POST['datum'],
        $_POST['razdalja'],
        $id,
        $_SESSION['user_id']
    ]);
    header("Location: list.php");
    exit;
}
?>

<h2>Uredi trening</h2>
<form method="post">
    <input name="naslov" value="<?= htmlspecialchars($trening['naslov']) ?>" required><br>
    <input type="date" name="datum" value="<?= $trening['datum'] ?>" required><br>
    <input name="razdalja" value="<?= $trening['skupna_razdalja_km'] ?>" type="number" step="0.01" required><br>
    <button type="submit">Shrani spremembe</button>
</form>
<a href="list.php">Nazaj na seznam treningov</a>
<?php if (isAdmin()): ?>
    <a href="admin.php">Admin panel</a>
<?php endif; ?>
