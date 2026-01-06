<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Charging Status API
 *
 * Returns real-time charging status for current session.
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

$sql = "SELECT cs.id, cs.station_id, cs.start_time, cs.status, s.name as station_name
        FROM charging_sessions cs
        JOIN stations s ON cs.station_id = s.id
        WHERE cs.user_id = ? AND cs.status = 'In Progress'
        ORDER BY cs.start_time DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    $startTime = strtotime($row['start_time']);
    $elapsed = time() - $startTime;
    $chargeLevel = min(100, floor($elapsed / 60 * 5)); // Simulated: 5% per minute

    echo json_encode([
        'sessionId' => $row['id'],
        'stationId' => $row['station_id'],
        'stationName' => $row['station_name'],
        'status' => $row['status'],
        'chargeLevel' => $chargeLevel,
        'elapsedMinutes' => floor($elapsed / 60)
    ]);
} else {
    echo json_encode(['status' => 'Idle', 'message' => 'No active session']);
}

$stmt->close();
