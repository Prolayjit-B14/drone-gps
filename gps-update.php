<?php
$data = json_decode(file_get_contents("php://input"), true);

$lat = $data["lat"];
$lon = $data["lon"];
$speed = $data["speed"];
$time = date("Y-m-d H:i:s");

$file = fopen("gps_data.json", "w");
fwrite($file, json_encode([
    "lat" => $lat,
    "lon" => $lon,
    "speed" => $speed,
    "time" => $time
]));
fclose($file);

echo "GPS updated";
?>
