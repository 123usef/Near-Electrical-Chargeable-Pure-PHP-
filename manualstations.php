<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Manual Stations Page (Demo)
 *
 * Displays predefined demo stations for testing.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Predefined stations (for demo purposes)
$stations = [
    ['id' => 1, 'name' => 'Downtown Charging Hub', 'location' => '123 Main St', 'status' => 'Available'],
    ['id' => 2, 'name' => 'City Mall EV Station', 'location' => '456 City Ave', 'status' => 'Busy'],
    ['id' => 3, 'name' => 'Northside Charging Lot', 'location' => '789 North St', 'status' => 'Available'],
    ['id' => 4, 'name' => 'EcoPark Charging Spot', 'location' => '321 Eco Blvd', 'status' => 'Under Maintenance'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stations - EV Charging System</title>
  <link rel="stylesheet" href="styles.css">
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
  background-color: #0073e6;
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
  color: #0073e6;
}

table {
  width: 100%;
  border-collapse: collapse;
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
</style>

<header>
  <h1>EV Charging Stations</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="locator.php">Stations</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="section">
  <h2>Available Stations</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Location</th>
        <th>Status</th>
        <th>Action</th>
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
          <?php if ($station['status'] === 'Available'): ?>
          <button onclick="selectStation('<?php echo $station['name']; ?>')">Select</button>
          <?php else: ?>
          <button disabled><?php echo htmlspecialchars($station['status']); ?></button>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script>
function selectStation(stationName) {
  const carModel = prompt("Enter your car model:", "Tesla Model S");
  if (carModel) {
    // Redirect to charging details page
    window.location.href = `charging_details.php?station=${encodeURIComponent(stationName)}&car=${encodeURIComponent(carModel)}&chargeLevel=0&status=Charging`;
  }
}
</script>

</body>
</html>
