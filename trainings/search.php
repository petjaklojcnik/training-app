<?php
// 1. Zaščita strani in povezava z bazo
require_once "../includes/auth.php";

// 2. Pridobi iskalni poizvedbeni niz iz URL-ja
$query = $_GET['query'] ?? '';

// 3. Poišči treninge uporabnika, ki vsebujejo iskalni niz
$stmt = $pdo->prepare("SELECT * FROM trening WHERE uporabnik_id = ? AND (naslov LIKE ? OR opombe LIKE ?) ORDER BY datum DESC");
$stmt->execute([$_SESSION['user_id'], "%$query%", "%$query%"]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. Izpiši rezultate
foreach ($results as $r) {
    echo "<p>{$r['datum']} - {$r['naslov']} ({$r['skupna_razdalja_km']} km)</p>";
}
