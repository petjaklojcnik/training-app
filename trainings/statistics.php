<?php
require_once "../includes/auth.php";

/*
 SQL: razdalja po mesecih
*/
$stmt = $pdo->prepare("
    SELECT MONTH(datum) AS mesec, SUM(skupna_razdalja_km) AS km
    FROM trening
    WHERE uporabnik_id = ?
    GROUP BY mesec
    ORDER BY mesec
");

$stmt->execute([$_SESSION['user_id']]);
$data = $stmt->fetchAll();
?>

<h2>Razdalja po mesecih</h2>

<canvas id="chart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = <?= json_encode(array_column($data, 'mesec')) ?>;
const values = <?= json_encode(array_column($data, 'km')) ?>;

new Chart(document.getElementById("chart"), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Kilometri',
            data: values
        }]
    }
});
</script>
