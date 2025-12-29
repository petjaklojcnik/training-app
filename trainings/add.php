<?php
// preveri, ali je uporabnik prijavljen

require_once "../includes/auth.php";

// če je obrazec oddan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // privzeto ni slike
    $ime_slike = null;

    // preveri, ali je uporabnik izbral sliko
    if (!empty($_FILES['slika']['name'])) {

        // originalno ime
        $original = $_FILES['slika']['name'];

        // unikatno ime (čas + original)
        $ime_slike = time() . "_" . $original;

        // kam shranimo sliko
        $pot = "../uploads/" . $ime_slike;

        // premakni sliko iz temp mape
        if (!move_uploaded_file($_FILES['slika']['tmp_name'], $pot)) {
            die("Napaka pri nalaganju slike.");
        }
    }

    // osnovni podatki
    $naslov = $_POST['naslov'];
    $datum = $_POST['datum'];
    $razdalja = $_POST['razdalja'];

    // dodatni podatki
    $opis = $_POST['opis'] ?? null;
    $tezavnost = $_POST['tezavnost'] ?? null;
    $temperatura = $_POST['temperatura'] ?? null;
    $lat = $_POST['lat'] ?? null;
    $lng = $_POST['lng'] ?? null;

    // ID-ji iz selectov
    $vrsta_treninga_id = $_POST['vrsta_treninga_id'];
    $vreme_id = $_POST['vreme_id'];

    // SQL INSERT
    $stmt = $pdo->prepare("
        INSERT INTO trening
        (naslov, datum, skupna_razdalja_km, temperatura, opis, pocutje, lat, lng, slika, vrsta_treninga_id, vreme_id, uporabnik_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $naslov,
        $datum,
        $razdalja,
        $temperatura,
        $opis,
        $tezavnost,
        $lat,
        $lng,
        $ime_slike,
        $vrsta_treninga_id,
        $vreme_id,
        $_SESSION['user_id']
    ]);

    // preusmeritev
    header("Location: list.php");
    exit;
}
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<h2>Dodaj trening</h2>

<form method="post" enctype="multipart/form-data">

    <input name="naslov" placeholder="Naslov treninga" required><br><br>

    <input type="date" name="datum" required><br><br>

    <input name="razdalja" placeholder="Razdalja (km)" required><br><br>

    <textarea name="opis" placeholder="Opis (neobvezno)"></textarea><br><br>

    <label>Težavnost (1–10)</label><br>
    <input type="number" name="tezavnost" min="1" max="10"><br><br>

    <label>Vrsta treninga</label><br>
    <select name="vrsta_treninga_id" required>
        <option value="">-- Vrsta treninga --</option>
        <option value="1">Sprinti</option>
        <option value="2">Dolgi tek</option>
        <option value="3">Iztek</option>
        <option value="4">Fitnes</option>
        <option value="5">Krožna vadba</option>
        <option value="6">Kolo</option>
        <option value="7">Tempotek</option>
        <option value="8">Trebušne in hrbtne</option>
        <option value="9">Distance</option>
        <option value="10">Threshold</option>
        <option value="11">Kros</option>
        <option value="12">Klanci</option>
    </select><br><br>

    <label>Vreme</label><br>
    <select name="vreme_id" required>
        <option value="">-- Izberi vreme --</option>
        <option value="1">Sonce</option>
        <option value="2">Dež</option>
        <option value="3">Veter</option>
        <option value="4">Močan veter</option>
        <option value="5">Oblačno</option>
        <option value="6">Megla</option>
        <option value="7">Sneg</option>
    </select><br><br>

    <label>Temperatura (°C)</label><br>
    <button type="button" onclick="getWeather()">Izmeri trenutno temperaturo</button><br><br>
    <input type="number" name="temperatura" id="temperatura" readonly><br><br>

    <label>Lokacija treninga</label>
    <div id="map" style="height: 300px;"></div>
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng"><br><br>

    <label>Slika treninga</label><br>
    <input type="file" name="slika"><br><br>

    <button type="submit">Dodaj trening</button>
</form>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
const map = L.map('map').setView([46.05, 14.5], 8);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

let marker;

map.on('click', function (e) {
    if (marker) map.removeLayer(marker);
    marker = L.marker(e.latlng).addTo(map);
    document.getElementById("lat").value = e.latlng.lat;
    document.getElementById("lng").value = e.latlng.lng;
});

function getWeather() {
    if (!navigator.geolocation) {
        alert("Geolokacija ni podprta");
        return;
    }

    navigator.geolocation.getCurrentPosition(function (position) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        const apiKey = "7cef73401d5f6e18c8ea4ff253f0c36c";
        const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&units=metric&appid=${apiKey}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                document.getElementById("temperatura").value = Math.round(data.main.temp);
            })
            .catch(error => {
                alert("Napaka pri pridobivanju vremena");
            });
    });
}
</script>
