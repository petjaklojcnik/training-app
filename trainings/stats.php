<?php
require_once "../includes/auth.php";

// Pridobi vse treninge za prijavljenega uporabnika
$stmt = $pdo->prepare("SELECT datum, skupna_razdalja_km FROM trening WHERE uporabnik_id = ? ORDER BY datum ASC");
$stmt->execute([$_SESSION['user_id']]);
$treningi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pripravi podatke za Chart.js
$labels = [];
$data = [];
foreach ($treningi as $t) {
    $labels[] = $t['datum'];
    $data[] = $t['skupna_razdalja_km'];
}
?>

<h2>Statistika treningov</h2>
<canvas id="treningChart" width="600" height="400"></canvas>
<a href="list.php">Nazaj na seznam treningov</a>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('treningChart').getContext('2d');
const treningChart = new Chart(ctx, {
    type: 'line', // linijski graf
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Razdalja (km)',
            data: <?= json_encode($data) ?>,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
