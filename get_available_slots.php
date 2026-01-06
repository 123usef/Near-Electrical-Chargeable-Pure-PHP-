<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Available Time Slots API
 *
 * Returns available charging time slots for a specific station and date.
 */

require_once 'db_connection.php';
header('Content-Type: application/json');

$stationId = $_GET['station'] ?? null;
$date = $_GET['date'] ?? null;

if (!$stationId || !$date) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit;
}

try {
    // First check if the station exists and is available
    $stationCheck = $conn->prepare("SELECT status FROM stations WHERE id = ?");
    $stationCheck->bind_param("i", $stationId);
    $stationCheck->execute();
    $stationResult = $stationCheck->get_result();
    
    if ($stationResult->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Station not found']);
        exit;
    }
    
    $stationStatus = $stationResult->fetch_assoc()['status'];
    if ($stationStatus === 'Under Maintenance') {
        echo json_encode(['success' => false, 'error' => 'Station is under maintenance']);
        exit;
    }

    // Get all booked slots for the station and date
    $query = "
        SELECT start_time, end_time 
        FROM charging_time_slots 
        WHERE station_id = ? 
        AND date = ? 
        AND is_available = 0";
        
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $stationId, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bookedSlots = [];
    while ($row = $result->fetch_assoc()) {
        $bookedSlots[] = [
            'start_time' => date('H:i', strtotime($row['start_time'])),
            'end_time' => date('H:i', strtotime($row['end_time']))
        ];
    }
    
    // Generate all possible time slots
    $allSlots = [];
    $startHour = 6; // 6 AM
    $endHour = 22; // 10 PM
    
    for ($hour = $startHour; $hour < $endHour; $hour++) {
        for ($minute = 0; $minute < 60; $minute += 45) {
            $start = sprintf('%02d:%02d', $hour, $minute);
            $endMinute = ($minute + 45) % 60;
            $endHour = $hour + floor(($minute + 45) / 60);
            $end = sprintf('%02d:%02d', $endHour, $endMinute);
            
            $isAvailable = true;
            foreach ($bookedSlots as $bookedSlot) {
                if ($start >= $bookedSlot['start_time'] && $start < $bookedSlot['end_time']) {
                    $isAvailable = false;
                    break;
                }
            }
            
            $allSlots[] = [
                'start_time' => $start,
                'end_time' => $end,
                'is_available' => $isAvailable
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'slots' => $allSlots,
        'booked_slots' => $bookedSlots
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error fetching available slots: ' . $e->getMessage()
    ]);
}