<?php
// Include database connection
include 'db_connection.php';

// Get the JSON input from the request
$orderData = json_decode(file_get_contents('php://input'), true);

// Check if all necessary data is present
if (!isset($orderData['name'], $orderData['address'], $orderData['phone'], $orderData['cartItems'])) {
    echo json_encode(['success' => false, 'message' => 'Incomplete data.']);
    exit();
}

// Escape input data to prevent SQL injection
$orderName = mysqli_real_escape_string($conn, $orderData['name']);
$orderAddress = mysqli_real_escape_string($conn, $orderData['address']);
$orderPhone = mysqli_real_escape_string($conn, $orderData['phone']);

// Serialize cart items (convert to JSON format)
$orderItems = json_encode($orderData['cartItems']);

// Insert the order into the database
$sql = "INSERT INTO `order` (Order_Name, Order_Address, Order_Phone, Order_Items)
        VALUES ('$orderName', '$orderAddress', '$orderPhone', '$orderItems')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}

// Close the database connection
mysqli_close($conn);
?>