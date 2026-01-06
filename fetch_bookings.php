<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Bookings Fetch API
 *
 * Returns booking information for admin dashboard.
 */

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$station_id = isset($_GET['station_id']) ? $_GET['station_id'] : '';
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$query = "SELECT 
    cs.id,
    cts.start_time,
    cts.end_time,
    cs.status,
    s.name as station_name,
    u.username,
    cts.date,
    cts.is_available
FROM charging_sessions cs
JOIN stations s ON cs.station_id = s.id
JOIN users u ON cs.user_id = u.id
JOIN charging_time_slots cts ON cs.slot_id = cts.id
WHERE cts.date = ?";

$params = [$date];
$types = "s";

if (!empty($station_id)) {
    $query .= " AND cs.station_id = ?";
    $params[] = $station_id;
    $types .= "i";
}

$query .= " ORDER BY cts.start_time ASC";

try {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = [
            'start_time' => date('H:i', strtotime($row['start_time'])),
            'end_time' => date('H:i', strtotime($row['end_time'])),
            'station_name' => $row['station_name'],
            'username' => $row['username'],
            'status' => $row['status'],
            // 'created_at' => $row['created_at'],
            // 'date' => $row['date']
        ];
    }
    
    echo json_encode($bookings);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}