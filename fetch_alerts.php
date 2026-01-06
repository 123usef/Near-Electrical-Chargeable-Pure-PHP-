<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Fetch Alerts API
 *
 * Returns system alerts data.
 */

require_once 'db_connection.php';
header('Content-Type: application/json');

$sql = "SELECT id, message, created_at FROM alerts ORDER BY created_at DESC";
$result = $conn->query($sql);

$alerts = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $alerts[] = $row;
    }
}

echo json_encode($alerts);
