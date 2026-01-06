<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Charging History API
 *
 * Returns user's past charging sessions.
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

$sql = "SELECT cs.id as sessionId,
               DATE(cs.start_time) as date,
               s.name as station,
               TIMESTAMPDIFF(MINUTE, cs.start_time, cs.end_time) as duration,
               cs.amount as cost,
               cs.status,
               cs.payment_status
        FROM charging_sessions cs
        JOIN stations s ON cs.station_id = s.id
        WHERE cs.user_id = ?
        ORDER BY cs.start_time DESC
        LIMIT 50";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $history[] = [
            'sessionId' => $row['sessionId'],
            'date' => $row['date'],
            'station' => $row['station'],
            'duration' => $row['duration'] . ' mins',
            'cost' => '$' . number_format($row['cost'], 2),
            'status' => $row['status'],
            'paymentStatus' => $row['payment_status']
        ];
    }
}

echo json_encode($history);

$stmt->close();
