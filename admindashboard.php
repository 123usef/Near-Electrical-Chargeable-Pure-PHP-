<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Admin Dashboard
 *
 * Management interface for stations, bookings, users, and alerts.
 */

session_start();

// Check admin authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once 'db_connection.php';

// Handle form submission to add a new station
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addStation'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    $query = "INSERT INTO stations (name, location, status) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $name, $location, $status);

    if ($stmt->execute()) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo 'Error adding station: ' . $stmt->error;
    }
}

// Handle form submission to edit a station
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editStation'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    $query = "UPDATE stations SET name = ?, location = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $name, $location, $status, $id);

    if ($stmt->execute()) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo 'Error updating station: ' . $stmt->error;
    }
}

// Handle form submission to delete a station
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deleteStation'])) {
    $id = $_POST['id'];

    $query = "DELETE FROM stations WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo 'Error deleting station: ' . $stmt->error;
    }
}

// Fetch stations from the database
$stations = [];
$result = $conn->query("SELECT * FROM stations");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }
}

// Fetch registered users from the database
$users = [];
$userResult = $conn->query("SELECT * FROM users");
if ($userResult && $userResult->num_rows > 0) {
    while ($row = $userResult->fetch_assoc()) {
        $users[] = $row;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - EV Charging System</title>
  <!-- <link rel="stylesheet" href="styles.css"> -->
</head>
<body>

<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f9;
  margin: 0;
  padding: 20px;
}

header {
  background-color: #333;
  color: #fff;
  padding: 15px;
  text-align: center;
}

header nav a {
  color: #fff;
  margin: 0 10px;
  text-decoration: none;
}

.section {
  background-color: #fff;
  border-radius: 8px;
  padding: 20px;
  margin: 20px 0;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

h2 {
  color: #333;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

table, th, td {
  border: 1px solid #ddd;
}

th, td {
  padding: 10px;
  text-align: left;
}

th {
  background-color: #0073e6;
  color: white;
}

button {
  padding: 8px 16px;
  color: #fff;
  background-color: #0073e6;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:hover {
  background-color: #005bb5;
}

form input, form select {
  padding: 8px;
  margin: 5px 0;
  border: 1px solid #ccc;
  border-radius: 5px;
  width: 100%;
}
#time-slots-container table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

#time-slots-container th, #time-slots-container td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

#time-slots-container th {
    background-color: #0073e6;
    color: white;
}

.slot-status {
    font-weight: bold;
    color: green;
}

#station-select, #slot-date {
    border: 1px solid #ccc;
    border-radius: 4px;
}
</style>

<header>
  <h1>Admin Dashboard</h1>
  <nav>
    <a href="admindashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="section">
  <h2>Manage Stations</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Location</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
  <?php foreach ($stations as $station): ?>
  <tr>
    <td><?php echo htmlspecialchars($station['id']); ?></td>
    <td><?php echo htmlspecialchars($station['name']); ?></td>
    <td><?php echo htmlspecialchars($station['location']); ?></td>
    <td><?php echo htmlspecialchars($station['status']); ?></td>
    <td>
      <!-- Edit Station Form -->
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display: inline;">
        <input type="hidden" name="editStation" value="1">
        <input type="hidden" name="id" value="<?php echo $station['id']; ?>">
        <input type="text" name="name" value="<?php echo htmlspecialchars($station['name']); ?>" required>
        <input type="text" name="location" value="<?php echo htmlspecialchars($station['location']); ?>" required>
        <select name="status">
          <option value="Available" <?php if ($station['status'] === 'Available') echo 'selected'; ?>>Available</option>
          <option value="Busy" <?php if ($station['status'] === 'Busy') echo 'selected'; ?>>Busy</option>
          <option value="Under Maintenance" <?php if ($station['status'] === 'Under Maintenance') echo 'selected'; ?>>Under Maintenance</option>
        </select>
        <button type="submit">Save</button>
      </form>

      <!-- Delete Station Form -->
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display: inline;">
        <input type="hidden" name="deleteStation" value="1">
        <input type="hidden" name="id" value="<?php echo $station['id']; ?>">
        <button type="submit" onclick="return confirm('Are you sure you want to delete this station?');">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</tbody>

  </table>



  <h3>Add New Station</h3>
  <form method="POST" action="">
    <input type="hidden" name="addStation" value="1">
    <input type="text" name="name" placeholder="Station Name" required>
    <input type="text" name="location" placeholder="Location" required>
    <select name="status">
      <option value="Available">Available</option>
      <option value="Busy">Busy</option>
      <option value="Under Maintenance">Under Maintenance</option>
    </select>
    <button type="submit">Add Station</button>
  </form>
</div>
<!-- Add this right after the Manage Stations section -->
<!-- Add this section after your existing stations management section -->
<div class="section">
    <h2>Booking Monitor</h2>
    <div class="booking-filters">
        <select id="station-filter" style="padding: 8px; margin-right: 10px;">
            <option value="">All Stations</option>
            <?php foreach ($stations as $station): ?>
                <option value="<?php echo htmlspecialchars($station['id']); ?>">
                    <?php echo htmlspecialchars($station['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="date" id="date-filter" value="<?php echo date('Y-m-d'); ?>" style="padding: 8px;">
        <button onclick="fetchBookings()" class="btn" style="margin-left: 10px;">View Bookings</button>
    </div>

    <div id="bookings-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Station</th>
                    <th>User</th>
                    <th>Status</th>
                    <!-- <th>Booked At</th> -->
                </tr>
            </thead>
            <tbody id="bookings-table-body">
                <!-- Bookings will be loaded here -->
            </tbody>
        </table>
    </div>
</div>

<script>
function fetchBookings() {
    const stationId = document.getElementById('station-filter').value;
    const date = document.getElementById('date-filter').value;
    
    // Show loading state
    const tbody = document.getElementById('bookings-table-body');
    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Loading bookings...</td></tr>';
    
    fetch(`fetch_bookings.php?station_id=${stationId}&date=${date}`)
        .then(response => response.json())
        .then(data => {
            tbody.innerHTML = '';
            
            if (data.error) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: red;">Error: ${data.error}</td></tr>`;
                return;
            }
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No bookings found for selected criteria</td></tr>';
                return;
            }
            
            data.forEach(booking => {
                const row = `
                    <tr>
                        <td>${booking.date}</td>
                        <td>${booking.start_time} - ${booking.end_time}</td>
                        <td>${booking.station_name}</td>
                        <td>${booking.username}</td>
                        <td><span class="status-badge ${booking.status.toLowerCase()}">${booking.status}</span></td>
                       
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; color: red;">Error loading bookings</td></tr>';
        });
}

// Load bookings for current date on page load
document.addEventListener('DOMContentLoaded', fetchBookings);

// Add event listeners for filters
document.getElementById('station-filter').addEventListener('change', fetchBookings);
document.getElementById('date-filter').addEventListener('change', fetchBookings);
</script>

<style>
.status-badge {
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 0.9em;
    font-weight: bold;
}

.status-badge.pending {
    background-color: #ffd700;
    color: #000;
}

.status-badge.in.progress {
    background-color: #87ceeb;
    color: #000;
}

.status-badge.completed {
    background-color: #90ee90;
    color: #000;
}

#bookings-container {
    margin-top: 20px;
    overflow-x: auto;
}

#bookings-container table {
    width: 100%;
    border-collapse: collapse;
}

#bookings-container th,
#bookings-container td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
}

#bookings-container th {
    background-color: #0073e6;
    color: white;
}

.booking-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.booking-filters select,
.booking-filters input {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.booking-filters button {
    padding: 8px 16px;
    background-color: #0073e6;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.booking-filters button:hover {
    background-color: #0056b3;
}
</style>


<div class="section">
  <h2>Registered Users</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
      <tr>
        <td><?php echo htmlspecialchars($user['id']); ?></td>
        <td><?php echo htmlspecialchars($user['username']); ?></td>
        <td><?php echo htmlspecialchars($user['email']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="section">
  <h2>Send Alerts</h2>
  <form method="POST" action="send_alert.php">
    <textarea name="alertMessage" rows="4" placeholder="Write your alert message here..." required></textarea>
    <button type="submit">Send Alert</button>
  </form>
</div>

</body>
</html>