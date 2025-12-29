<?php
require_once "../includes/auth.php";

// privzete vrednosti
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'datum';
$order = $_GET['order'] ?? 'DESC';

// dovoljeni stolpci za sort
$allowedSort = ['datum', 'skupna_razdalja_km'];
if (!in_array($sort, $allowedSort)) {
    $sort = 'datum';
}

$sql = "
SELECT *
FROM trening
WHERE uporabnik_id = ?
AND naslov LIKE ?
ORDER BY $sort $order
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_SESSION['user_id'],
    "%$search%"
]);

$treningi = $stmt->fetchAll();
?>

<h2>Moji treningi</h2>
<a href="add.php">Dodaj trening</a><br><br>

<form method="get">
    <input type="text" name="search" id="search" placeholder="Išči po naslovu" value="<?= htmlspecialchars($search) ?>">

    <select name="sort">
        <option value="datum" <?= $sort === 'datum' ? 'selected' : '' ?>>Datum</option>
        <option value="skupna_razdalja_km" <?= $sort === 'skupna_razdalja_km' ? 'selected' : '' ?>>Razdalja</option>
    </select>

    <select name="order">
        <option value="DESC" <?= $order === 'DESC' ? 'selected' : '' ?>>Padajoče</option>
        <option value="ASC" <?= $order === 'ASC' ? 'selected' : '' ?>>Naraščajoče</option>
    </select>

    <button type="submit">Išči</button>
</form>

<hr>

<table border="1" cellpadding="5">
    <tr>
        <th>Naslov</th>
        <th>Datum</th>
        <th>Razdalja (km)</th>
        <th>Slika</th>
        <th>Uredi</th>
        <th>Izbriši</th>
    </tr>
    <?php foreach ($treningi as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['naslov']) ?></td>
            <td><?= $t['datum'] ?></td>
            <td><?= $t['skupna_razdalja_km'] ?></td>
            <td>
                <?php if (!empty($t['slika'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($t['slika']) ?>" width="100">
                <?php endif; ?>
            </td>
            <td><a href="edit.php?id=<?= $t['id'] ?>">Uredi</a></td>
            <td><a href="delete.php?id=<?= $t['id'] ?>" onclick="return confirm('Res želite izbrisati?')">Izbriši</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<script>
document.getElementById("search").addEventListener("input", function () {
    localStorage.setItem("searchText", this.value);
});

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search");
    if (localStorage.getItem("searchText")) {
        searchInput.value = localStorage.getItem("searchText");
    }
});
</script>

<a href="../dashboard.php">Nazaj na dashboard</a>
