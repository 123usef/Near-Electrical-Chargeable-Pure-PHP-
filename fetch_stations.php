<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Fetch Stations API
 *
 * Returns station data for management interface.
 */

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$query = "SELECT id, name, location, status FROM stations";
$result = $conn->query($query);

$stations = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }
}

echo json_encode($stations);
