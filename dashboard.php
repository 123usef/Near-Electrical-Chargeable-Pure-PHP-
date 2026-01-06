<?php
/**
 * SmartIOT - EV Charging Station Management System
 * User Dashboard
 *
 * Displays available charging stations and booking interface.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'db_connection.php';

// Fetch stations from the database
$stations = [];
$sql = "SELECT id, name, location, status FROM stations"; // Query to fetch station data
// $sql = "SELECT id, name, latitude as location, availability_status as status 
//         FROM charging_stations";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row; // Store each row of data in the $stations array
    }
} else {
    $stations = []; // If no rows are returned, $stations remains empty
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stations - EV Charging System</title>
  <link rel="stylesheet" href="dashboard.css">
</head>
<body>


<header>
  <h1>EV Charging Stations</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="locator.html">Stations</a>
    <a href="index1.html">Logout</a>
    <a href="alerts.php">Alerts</a>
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
          <!-- <button onclick="selectStation('<?php echo $station['name']; ?>')">Select</button> -->
          <button onclick="selectStation(<?php echo $station['id']; ?>, '<?php echo htmlspecialchars($station['name']); ?>')">Select</button>
          <?php else: ?>
          <button disabled><?php echo htmlspecialchars($station['status']); ?></button>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<div class="section" id="booking-section" style="display: none;">
  <div class="time-slot-selector" id="timeSlotSelector">
    <div class="selector-header">
      <svg class="calendar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
        <line x1="16" y1="2" x2="16" y2="6"></line>
        <line x1="8" y1="2" x2="8" y2="6"></line>
        <line x1="3" y1="10" x2="21" y2="10"></line>
      </svg>
      <h3>Select Charging Time Slot</h3>
    </div>
    
    <input type="date" id="dateSelector" class="date-selector">
    
    <div class="time-slots-grid" id="timeSlotsGrid">
      <!-- Time slots will be generated here -->
    </div>
    
    <button id="confirmButton" class="confirm-button disabled">
      Confirm Booking
    </button>
  </div>
</div>


<script>
  // Global variable to store selected station ID
  let selectedStationId = null;

class TimeSlotSelector {
  constructor(stationId) {  // Add stationId parameter
    this.selectedDate = new Date();
    this.selectedSlot = null;
    this.stationId = stationId;  // Store the station ID in the class
    this.initializeElements();
    this.init();
  }
  
  initializeElements() {
    this.dateSelector = document.getElementById('dateSelector');
    this.timeSlotsGrid = document.getElementById('timeSlotsGrid');
    this.confirmButton = document.getElementById('confirmButton');
    
    if (!this.dateSelector || !this.timeSlotsGrid || !this.confirmButton) {
      console.error('Required elements not found');
      return;
    }
  }
  
  init() {
    const today = new Date().toISOString().split('T')[0];
    this.dateSelector.min = today;
    this.dateSelector.value = today;
    
    this.addEventListeners();
    this.generateTimeSlots();
  }
  
  addEventListeners() {
    this.dateSelector.addEventListener('change', () => this.handleDateChange());
    this.confirmButton.addEventListener('click', () => this.handleConfirm());
  }
  
  generateTimeSlots() {
    if (!this.stationId) {
      console.error('No station selected');
      return;
    }

    this.timeSlotsGrid.innerHTML = '<div class="text-center">Loading available slots...</div>';
    
    fetch(`get_available_slots.php?station=${this.stationId}&date=${this.dateSelector.value}`)
      .then(response => {
        if (!response.ok) {
          throw new Error('Network response was not ok');
        }
        return response.json();
      })
      .then(availableSlots => this.renderTimeSlots(availableSlots))
      .catch(error => {
        console.error('Error:', error);
        this.timeSlotsGrid.innerHTML = '<div class="text-center text-red-500">Error loading time slots. Please try again.</div>';
      });
  }

  renderTimeSlots(availableSlots) {
    this.timeSlotsGrid.innerHTML = '';
    const startHour = 6;
    const endHour = 22;
    
    for (let hour = startHour; hour < endHour; hour++) {
      for (let minute = 0; minute < 60; minute += 45) {
        this.createTimeSlot(hour, minute, availableSlots);
      }
    }
  }

  createTimeSlot(hour, minute, availableSlots) {
    const startTime = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
    const endMinute = (minute + 45) % 60;
    const endHour = minute + 45 >= 60 ? hour + 1 : hour;
    const endTime = `${endHour.toString().padStart(2, '0')}:${endMinute.toString().padStart(2, '0')}`;
    
    // For testing, make all slots available initially
    const isAvailable = true; // or use availableSlots.some() when API is ready
    
    const slot = document.createElement('button');
    slot.className = `time-slot ${isAvailable ? 'available' : 'unavailable'}`;
    slot.textContent = `${startTime} - ${endTime}`;
    slot.dataset.slotId = `${hour}-${minute}`;
    slot.dataset.startTime = startTime;
    slot.dataset.endTime = endTime;
    
    if (isAvailable) {
      slot.addEventListener('click', () => this.handleSlotSelect(slot));
    }
    
    this.timeSlotsGrid.appendChild(slot);
  }
  
  handleSlotSelect(slotElement) {
    // Remove selection from previously selected slot
    const previousSelected = this.timeSlotsGrid.querySelector('.selected');
    if (previousSelected) {
      previousSelected.classList.remove('selected');
    }
    
    // Add selection to newly selected slot
    slotElement.classList.add('selected');
    this.selectedSlot = {
      id: slotElement.dataset.slotId,
      startTime: slotElement.dataset.startTime,
      endTime: slotElement.dataset.endTime
    };
    
    this.updateConfirmButton();
  }
  
  handleConfirm() {
    if (!this.selectedSlot || !this.stationId) {
      console.error('No slot or station selected');
      return;
    }
    
    const bookingData = {
      stationId: this.stationId,
      date: this.dateSelector.value,
      startTime: this.selectedSlot.startTime,
      endTime: this.selectedSlot.endTime,
      slotId: this.selectedSlot.id
    };
    
    this.setConfirmButtonState(true);
    
    console.log('Sending booking data:', bookingData); // Debug log
    
    fetch('booking.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(bookingData)
    })
    .then(response => response.json())
    .then(data => {
      console.log('Booking response:', data); // Debug log
      this.handleBookingResponse(data);
    })
    .catch(error => {
      console.error('Booking error:', error); // Debug log
      alert('Error making booking: ' + error.message);
      this.setConfirmButtonState(false);
    });
  }

  handleBookingResponse(data) {
    if (data.success) {
      alert('Booking successful!');
      window.location.href = `charging_details.php?station=${selectedStationId}&time=${this.selectedSlot.startTime}`;
    } else {
      alert('Booking failed: ' + data.message);
      this.setConfirmButtonState(false);
    }
  }

  setConfirmButtonState(isProcessing) {
    this.confirmButton.disabled = isProcessing;
    this.confirmButton.textContent = isProcessing ? 'Processing...' : 'Confirm Booking';
  }
}

// Function to handle station selection
function selectStation(stationId, stationName) {
  const carModel = prompt("Enter your car model:", "Tesla Model S");
  if (!carModel) return;
  
  // Store the station ID globally and initialize the selector with it
  selectedStationId = parseInt(stationId);
  
  const bookingSection = document.getElementById('booking-section');
  if (!bookingSection) {
    console.error('Booking section not found');
    return;
  }
  
  bookingSection.style.display = 'block';
  bookingSection.scrollIntoView({ behavior: 'smooth' });
  
  // Pass the station ID to the TimeSlotSelector constructor
  new TimeSlotSelector(selectedStationId);
}

// Initialize on document load
document.addEventListener('DOMContentLoaded', () => {
  const bookingSection = document.getElementById('booking-section');
  if (bookingSection) {
    new TimeSlotSelector();
  }
});

</script>

</body>
</html>
