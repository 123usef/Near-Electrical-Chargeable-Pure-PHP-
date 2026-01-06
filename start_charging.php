<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Start Charging API
 *
 * Initiates a new charging session.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];
$station_id = $_POST['station_id'] ?? null;

if (!$station_id) {
    echo json_encode(['success' => false, 'message' => 'Station ID required']);
    exit;
}

$start_time = date('Y-m-d H:i:s');

$sql = "INSERT INTO charging_sessions (user_id, station_id, start_time, status) VALUES (?, ?, ?, 'In Progress')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $user_id, $station_id, $start_time);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Charging started', 'session_id' => $conn->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to start charging']);
}

$stmt->close();
