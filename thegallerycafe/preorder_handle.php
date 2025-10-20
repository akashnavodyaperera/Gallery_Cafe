<?php
session_start();
include 'db_connection.php'; // Ensure this connects to your database

// Check if the user is logged in
if (!isset($_SESSION['C_username'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$username = $_SESSION['C_username'];

// Decode the JSON data received from the frontend
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['arrivalDate'], $data['arrivalTime'], $data['cartItems'])) {
    echo json_encode(['success' => false, 'message' => 'Incomplete data']);
    exit();
}

$arrivalDate = $data['arrivalDate'];
$arrivalTime = $data['arrivalTime'];
$cartItems = $data['cartItems']; // This should be an array of items

// Begin the database transaction to ensure all items are saved
$conn->begin_transaction();

try {
    foreach ($cartItems as $item) {
        $itemName = $item['itemName'];
        $itemQuantity = $item['itemQuantity']; // Ensure quantity is captured
        $itemPrice = $item['itemPrice'];

        // Insert each item into the Pre_orders table
        $sql = "INSERT INTO pre_orders (C_username, Pre_order_details, Pre_arrival_date, Pre_arrival_time) 
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $orderDetails = "Item: $itemName, Quantity: $itemQuantity, Price: $itemPrice";
        $stmt->bind_param("ssss", $username, $orderDetails, $arrivalDate, $arrivalTime);

        // Execute the query for each item
        if (!$stmt->execute()) {
            throw new Exception("Failed to insert order item: $itemName");
        }
    }

    // Commit the transaction if all items were successfully inserted
    $conn->commit();

    // Return success response
    echo json_encode(['success' => true, 'message' => 'Pre-order saved']);
} catch (Exception $e) {
    // Rollback the transaction in case of an error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    $stmt->close();
    $conn->close();
}
?>