<?php
/**
 * SmartIOT - EV Charging Station Management System
 * User Info API
 *
 * Returns current user's profile information.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'User not authenticated']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$sql = "SELECT id, username, email, created_at, role FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    echo json_encode([
        'id' => $row['id'],
        'username' => $row['username'],
        'email' => $row['email'],
        'created_at' => $row['created_at'],
        'role' => $row['role']
    ]);
} else {
    echo json_encode(['error' => 'User not found']);
}

$stmt->close();
