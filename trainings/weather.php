<?php
require_once "../config/db.php";

// Preberemo koordinate iz URL-ja
$lat = $_GET['lat'];
$lng = $_GET['lng'];

// Kličemo OpenWeather API
$url = "https://api.openweathermap.org/data/2.5/weather?lat=$lat&lon=$lng&appid=$OPENWEATHER_API_KEY&units=metric";

$response = file_get_contents($url);
$data = json_decode($response, true);

// Pripravimo podatke za frontend
echo json_encode([
    "temp" => $data['main']['temp'],
    "weather" => $data['weather'][0]['main']
]);
