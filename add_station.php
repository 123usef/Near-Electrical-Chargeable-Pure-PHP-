<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Add Station API
 *
 * Handles adding new charging stations (Admin only).
 */

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once 'db_connection.php';
header('Content-Type: application/json');

$station_name = $_POST['station_name'] ?? '';
$location = $_POST['location'] ?? '';

if (empty($station_name) || empty($location)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$sql = "INSERT INTO stations (name, location, status) VALUES (?, ?, 'Available')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $station_name, $location);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Station added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add station']);
}

$stmt->close();
