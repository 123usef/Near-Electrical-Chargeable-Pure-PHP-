<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Stop Charging API
 *
 * Ends a charging session and prepares for payment.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$session_id = $_POST['session_id'] ?? null;

if (!$session_id) {
    echo json_encode(['success' => false, 'message' => 'Session ID required']);
    exit;
}

$end_time = date('Y-m-d H:i:s');

$sql = "UPDATE charging_sessions SET end_time = ?, status = 'Completed', payment_status = 'Unpaid' WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $end_time, $session_id, $_SESSION['user_id']);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Charging stopped. Please proceed with payment.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to stop charging or session not found']);
}

$stmt->close();
