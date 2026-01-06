<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Logout Handler
 *
 * Destroys user session and redirects to login page.
 */

session_start();
session_destroy();
header('Location: login.php');
exit;
?>
