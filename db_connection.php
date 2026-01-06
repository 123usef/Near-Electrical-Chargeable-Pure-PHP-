<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Database Connection Handler
 *
 * Establishes and manages the MySQL database connection.
 */

// Load configuration
require_once __DIR__ . '/config/config.php';

// Establish database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    if (APP_DEBUG) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        die("Database connection error. Please try again later.");
    }
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");
