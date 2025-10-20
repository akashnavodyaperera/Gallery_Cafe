<?php
include 'db_connection.php'; // Ensure this connects to your database

// Fetch pre-orders from the database, grouping by username, date, and time
$sql = "SELECT C_username, Pre_arrival_date, Pre_arrival_time, 
        GROUP_CONCAT(Pre_order_details SEPARATOR '\n') AS order_details, 
        GROUP_CONCAT(Pre_id) AS order_ids, 
        MAX(is_confirmed) AS is_confirmed
        FROM pre_orders
        GROUP BY C_username, Pre_arrival_date, Pre_arrival_time
        ORDER BY Pre_arrival_date, Pre_arrival_time";
$result = $conn->query($sql);

// Check if the form has been submitted for confirmation or deletion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['confirm'])) {
        // Confirm order
        $order_ids = $_POST['order_ids'];
        $sql = "UPDATE pre_orders SET is_confirmed = 1 WHERE Pre_id IN ($order_ids)";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: preorder_show.php?msg=Confirmed successfully");
            exit();
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } elseif (isset($_POST['delete'])) {
        // Delete order
        $order_ids = $_POST['order_ids'];
        $sql = "DELETE FROM pre_orders WHERE Pre_id IN ($order_ids)";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: preorder_show.php?msg=Deleted successfully");
            exit();
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Pre-Orders</title>
    <link rel="stylesheet" href="style/adminpanel.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <!-- Header Start -->
    <header class="header">
        <div class="logo-container">
            <a href="home.html" class="logo-text">The Gallery Cafe</a>
        </div>

        <nav class="navbar">
            <ul>
                <li>Welcome Admin</li>
            </ul>
        </nav>              

        <div class="header-buttons">
            <a class="ord" href="logout.php">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Log Out
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->

    <!-- Orders Section Start -->
    <main>
        <h2>Manage Pre-Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Order Details</th>
                    <th>Arrival Date</th>
                    <th>Arrival Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    // Output data for each grouped order
                    while ($row = $result->fetch_assoc()) {
                        // Extract order IDs for confirmation and deletion
                        $orderIds = $row['order_ids'];
                        $confirmationButtonText = $row['is_confirmed'] ? "Confirmed" : "Process";
                        $confirmationButtonColor = $row['is_confirmed'] ? "green" : "red";
                        
                        echo "<tr>
                                <td>" . htmlspecialchars($row['C_username']) . "</td>
                                <td>" . nl2br(htmlspecialchars($row['order_details'])) . "</td>
                                <td>" . htmlspecialchars($row['Pre_arrival_date']) . "</td>
                                <td>" . htmlspecialchars($row['Pre_arrival_time']) . "</td>
                                <td>
                                    <form action='preorder_show.php' method='POST' style='display:inline;'>
                                        <input type='hidden' name='order_ids' value='" . $orderIds . "'>
                                        <button type='submit' name='confirm' style='background-color: $confirmationButtonColor; color: white;'>$confirmationButtonText</button>
                                    </form>
                                    <form action='preorder_show.php' method='POST' style='display:inline;'>
                                        <input type='hidden' name='order_ids' value='" . $orderIds . "'>
                                        <button type='submit' name='delete'>Delete</button>
                                    </form>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No orders found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>
    <!-- Orders Section End -->

</body>
</html>

<?php
$conn->close(); // Close the database connection
?>
