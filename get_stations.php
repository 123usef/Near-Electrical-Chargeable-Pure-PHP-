<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Get Stations API
 *
 * Returns charging stations with GPS coordinates for map display.
 */

require_once 'db_connection.php';
header('Content-Type: application/json');

$sql = "SELECT id, name, latitude, longitude, availability_status FROM charging_stations";
$result = $conn->query($sql);

if ($result) {
    $stations = [];
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }
    echo json_encode($stations);
} else {
    echo json_encode(["error" => "Error fetching data"]);
}
