<?php
// db_connection.php file to include your database connection
require 'db_connection.php';

// Check if a slot is being toggled
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $slotNumber = $data['slotNumber'];

    // Fetch current booking status
    $sql = "SELECT is_booked FROM parking_slots WHERE slot_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $slotNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $isBooked = $row['is_booked'];
        // Toggle the booking status
        $newStatus = $isBooked ? 0 : 1;

        // Update the booking status in the database
        $updateSql = "UPDATE parking_slots SET is_booked = ? WHERE slot_number = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ii", $newStatus, $slotNumber);
        $updateStmt->execute();

        // Return the new status
        echo json_encode(['success' => true, 'isBooked' => $newStatus]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Slot not found']);
    }

    $stmt->close();
} else {
    // Fetch all parking slots' status for the initial load
    $sql = "SELECT slot_number, is_booked FROM parking_slots";
    $result = $conn->query($sql);

    $slots = [];
    while ($row = $result->fetch_assoc()) {
        $slots[] = $row;
    }

    echo json_encode($slots);
}

$conn->close();
?>