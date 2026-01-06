<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Charging Details Page
 *
 * Displays real-time charging progress and status.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get details from query parameters
$station = $_GET['station'] ?? 'Unknown Station';
$status = $_GET['status'] ?? 'Idle';
$chargeLevel = $_GET['chargeLevel'] ?? 0;
$car = $_GET['car'] ?? 'Unknown Car';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Charging Details</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<style>
body {
  background: url(img/pexels-pixabay-38570.jpg);
  font-family: Arial, sans-serif;
  background-color: #f4f4f9;
  margin: 0;
  padding: 20px;
}

.section {
  background-color: #fff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

h2 {
  color: #0073e6;
}

.progress {
  background-color: #ddd;
  border-radius: 5px;
  width: 100%;
  margin: 20px 0;
}

.progress-bar {
  height: 25px;
  background-color: #0073e6;
  width: 0;
  border-radius: 5px;
  transition: width 0.5s ease-in-out;
}
</style>

<div class="section">
  <h2>Charging Details</h2>
  <p><strong>Car:</strong> <?php echo htmlspecialchars($car); ?></p>
  <p><strong>Station:</strong> <?php echo htmlspecialchars($station); ?></p>
  <p><strong>Status:</strong> <span id="charge-status"><?php echo htmlspecialchars($status); ?></span></p>
  <p><strong>Charge Level:</strong> <span id="charge-level"><?php echo htmlspecialchars($chargeLevel); ?>%</span></p>
  <p><strong>Elapsed Time:</strong> <span id="elapsed-time">0 mins</span></p>

  <div class="progress">
    <div class="progress-bar" id="progress-bar"></div>
  </div>

  <button onclick="stopCharging()">Stop Charging</button>
</div>

<script>
let chargeLevel = parseInt('<?php echo $chargeLevel; ?>', 10);
let elapsedTime = 0;
let isChargingComplete = false;

// Simulate charging progress
const progressBar = document.getElementById('progress-bar');
const chargeLevelDisplay = document.getElementById('charge-level');
const elapsedTimeDisplay = document.getElementById('elapsed-time');
const chargeStatusDisplay = document.getElementById('charge-status');
const stopButton = document.querySelector('button');

function updateChargingStatus() {
  if (chargeLevel < 100) {
    chargeLevel += 5; // Increment charge level
    elapsedTime += 1; // Increment elapsed time

    // Update UI
    progressBar.style.width = `${chargeLevel}%`;
    chargeLevelDisplay.textContent = `${chargeLevel}%`;
    elapsedTimeDisplay.textContent = `${elapsedTime} mins`;

    // Call again in 1 second
    setTimeout(updateChargingStatus, 1000);
  } else {
    chargeStatusDisplay.textContent = "Charging Complete";
    isChargingComplete = true;
    stopButton.textContent = "Proceed to Payment";
    stopButton.style.backgroundColor = "#4CAF50"; // Green color for payment button
  }
}

// Start updating the charging status
updateChargingStatus();

function stopCharging() {
  if (isChargingComplete) {
    // Calculate payment amount based on time
    const amount = elapsedTime * 0.5; // Example: $0.50 per minute
    window.location.href = `payment.php?amount=${amount}&time=${elapsedTime}`;
  } else {
    const userConfirmation = confirm("Are you sure you want to stop charging early? You will be redirected to the payment page.");
    if (userConfirmation) {
      const amount = elapsedTime * 0.5; // Example: $0.50 per minute
      window.location.href = `payment.php?amount=${amount}&time=${elapsedTime}`;
    }
  }
}
</script>

</body>
</html>
