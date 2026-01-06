<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Process Payment API
 *
 * Processes and updates payment status for charging sessions.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $session_id = $_POST['session_id'] ?? null;
    $amount = $_POST['amount'] ?? 0;
    $user_id = $_SESSION['user_id'];

    if (!$session_id) {
        echo json_encode(['success' => false, 'message' => 'Session ID required']);
        exit;
    }

    try {
        $conn->begin_transaction();

        // Update payment status in the payments table
        $updateQuery = $conn->prepare("UPDATE payments SET payment_status = 'completed' WHERE session_id = ? AND user_id = ?");
        $updateQuery->bind_param("si", $session_id, $user_id);
        $updateQuery->execute();

        // Update the corresponding charging session
        $chargingUpdateQuery = $conn->prepare("UPDATE charging_sessions SET payment_status = 'Paid' WHERE id = ? AND user_id = ?");
        $chargingUpdateQuery->bind_param("ii", $session_id, $user_id);
        $chargingUpdateQuery->execute();

        $conn->commit();

        echo json_encode(['success' => true, 'message' => 'Payment processed successfully']);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Payment processing failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
