<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Get Charging Data API
 *
 * Returns active charging session data for a user.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];

$sql = "SELECT cs.*, s.name as station_name
        FROM charging_sessions cs
        JOIN stations s ON cs.station_id = s.id
        WHERE cs.user_id = ? AND cs.status = 'In Progress'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(['message' => 'No active charging session']);
}

$stmt->close();
