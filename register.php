<?php
/**
 * SmartIOT - EV Charging Station Management System
 * User Registration Handler
 *
 * Handles new user registration with secure password hashing.
 */

require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if username or email already exists
    $checkQuery = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $checkQuery->bind_param("ss", $username, $email);
    $checkQuery->execute();
    $checkQuery->store_result();

    if ($checkQuery->num_rows > 0) {
        echo "Username or email already exists!";
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $insertQuery = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $insertQuery->bind_param("sss", $username, $email, $hashedPassword);

    if ($insertQuery->execute()) {
        echo "Registration successful!";
        header('Location: index.html'); // Redirect to login page
        exit;
    } else {
        echo "Registration failed!";
    }

    // Close statements
    $checkQuery->close();
    $insertQuery->close();
}

// Close the database connection
$conn->close();
?>

