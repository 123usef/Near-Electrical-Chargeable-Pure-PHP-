<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Alert Broadcast Handler
 *
 * Sends alerts to all registered users (Admin only).
 */

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alertMessage = $_POST['alertMessage'];

    // Insert the alert into the alerts table
    $query = "INSERT INTO alerts (message) VALUES (?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $alertMessage);

    if ($stmt->execute()) {
        // Get the last inserted alert ID
        $alertId = $stmt->insert_id;

        // Fetch all registered users
        $userQuery = "SELECT id FROM users";
        $result = $conn->query($userQuery);

        if ($result && $result->num_rows > 0) {
            // Prepare the query to insert alerts for users
            $userAlertQuery = "INSERT INTO user_alerts (user_id, alert_id) VALUES (?, ?)";
            $userAlertStmt = $conn->prepare($userAlertQuery);

            while ($row = $result->fetch_assoc()) {
                $userId = $row['id'];
                $userAlertStmt->bind_param('ii', $userId, $alertId);
                $userAlertStmt->execute();
            }

            echo "Alert sent to all users!";
        } else {
            echo "No users found to send the alert.";
        }
    } else {
        echo "Error sending alert: " . $stmt->error;
    }
}
?>
