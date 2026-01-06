<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Booking API Handler
 *
 * Handles charging session bookings with conflict detection.
 */

session_start();
require_once 'db_connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Input validation
    if (!isset($_SESSION['user_id']) || 
        !isset($data['stationId']) || 
        !isset($data['date']) || 
        !isset($data['startTime']) || 
        !isset($data['endTime'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required data']);
        exit;
    }
    
    $userId = $_SESSION['user_id'];
    $stationId = $data['stationId'];
    $date = $data['date'];
    $startTime = $data['startTime'];
    $endTime = $data['endTime'];
    
    // Validate date and time format
    if (!validateDateTime($date, $startTime, $endTime)) {
        echo json_encode(['success' => false, 'message' => 'Invalid date or time format']);
        exit;
    }
    
    try {
        // Start transaction
        $conn->begin_transaction();
        
        // Check if station exists and is operational
        $checkStation = $conn->prepare("
            SELECT id 
            FROM stations 
            WHERE id = ? AND status != 'Unavailable'
        ");
        $checkStation->bind_param("i", $stationId);
        $checkStation->execute();
        $result = $checkStation->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception('Station is not available for booking');
        }
        
        // Check for existing bookings in the same time slot
        $checkConflict = $conn->prepare("
            SELECT COUNT(*) as conflict_count 
            FROM charging_time_slots 
            WHERE station_id = ? 
            AND date = ? 
            AND ((start_time <= ? AND end_time > ?) 
                OR (start_time < ? AND end_time >= ?))
            AND is_available = 0
        ");
        $checkConflict->bind_param("isssss", 
            $stationId, $date, $startTime, $startTime, $endTime, $endTime
        );
        $checkConflict->execute();
        $conflictResult = $checkConflict->get_result()->fetch_assoc();
        
        if ($conflictResult['conflict_count'] > 0) {
            throw new Exception('This time slot conflicts with an existing booking');
        }
        
        // Check if user already has a booking for this time
        $checkUserBooking = $conn->prepare("
            SELECT COUNT(*) as booking_count 
            FROM charging_sessions cs
            JOIN charging_time_slots cts ON cs.slot_id = cts.id
            WHERE cs.user_id = ? 
            AND cts.date = ?
            AND ((cts.start_time <= ? AND cts.end_time > ?) 
                OR (cts.start_time < ? AND cts.end_time >= ?))
            AND cs.status != 'Completed'
        ");
        $checkUserBooking->bind_param("isssss", 
            $userId, $date, $startTime, $startTime, $endTime, $endTime
        );
        $checkUserBooking->execute();
        $userBookingResult = $checkUserBooking->get_result()->fetch_assoc();
        
        if ($userBookingResult['booking_count'] > 0) {
            throw new Exception('You already have a booking during this time');
        }
        
        // Create or update time slot
        $createSlot = $conn->prepare("
            INSERT INTO charging_time_slots 
            (station_id, date, start_time, end_time, is_available) 
            VALUES (?, ?, ?, ?, 0)
        ");
        $createSlot->bind_param("isss", $stationId, $date, $startTime, $endTime);
        $createSlot->execute();
        $slotId = $conn->insert_id;
        
        // Create charging session
        $startDateTime = $date . ' ' . $startTime;
        $endDateTime = $date . ' ' . $endTime;
        
        $createSession = $conn->prepare("
            INSERT INTO charging_sessions 
            (user_id, station_id, slot_id, start_time, end_time, status, payment_status) 
            VALUES (?, ?, ?, ?, ?, 'Pending', 'Unpaid')
        ");
        $createSession->bind_param("iiiss", 
            $userId, $stationId, $slotId, $startDateTime, $endDateTime
        );
        $createSession->execute();
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Booking successful',
            'data' => [
                'sessionId' => $conn->insert_id,
                'slotId' => $slotId,
                'startTime' => $startDateTime,
                'endTime' => $endDateTime
            ]
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'success' => false, 
            'message' => $e->getMessage()
        ]);
    }
}

// Helper function to validate date and time format
function validateDateTime($date, $startTime, $endTime) {
    // Validate date format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    
    // Validate time format (HH:MM)
    if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $startTime) ||
        !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $endTime)) {
        return false;
    }
    
    // Validate date is not in past
    if (strtotime($date) < strtotime(date('Y-m-d'))) {
        return false;
    }
    
    // Validate time slot duration
    $startDateTime = strtotime($date . ' ' . $startTime);
    $endDateTime = strtotime($date . ' ' . $endTime);
    $duration = ($endDateTime - $startDateTime) / 60; // Duration in minutes
    
    return $duration === 45; // Validate 45-minute slot
}
?>