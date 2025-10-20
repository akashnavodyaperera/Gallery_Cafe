<?php
// Include database connection
include 'db_connection.php'; // Adjust the path if necessary

// Handle the confirmation button click
if (isset($_GET['confirm'])) {
    $orderId = intval($_GET['confirm']);
    $query = "UPDATE `order` SET Order_Status = 1 WHERE Order_ID = $orderId";
    mysqli_query($conn, $query);
}

// Handle the delete button click
if (isset($_GET['delete'])) {
    $orderId = intval($_GET['delete']);
    $query = "DELETE FROM `order` WHERE Order_ID = $orderId";
    mysqli_query($conn, $query);
}

// Fetch all orders from the database
$query = "SELECT * FROM `order`";
$result = mysqli_query($conn, $query);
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
    <h2>Order Management</h2>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Date</th>
            <th>Items</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $orderId = $row['Order_ID'];
            $status = $row['Order_Status'] == 1 ? "Confirmed" : "Pending";
            $confirmButtonClass = $row['Order_Status'] == 1 ? "confirmed" : "confirm-btn";
            $confirmButtonText = $row['Order_Status'] == 1 ? "Confirmed" : "Confirm";

            echo "<tr>";
            echo "<td>{$row['Order_ID']}</td>";
            echo "<td>{$row['Order_Name']}</td>";
            echo "<td>{$row['Order_Address']}</td>";
            echo "<td>{$row['Order_Phone']}</td>";
            echo "<td>{$row['Order_Date']}</td>";
            echo "<td>{$row['Order_Items']}</td>";
            echo "<td>{$status}</td>";
            echo "<td>";
            echo "<a href='?confirm=$orderId'><button class='$confirmButtonClass'>$confirmButtonText</button></a> ";
            echo "<a href='?delete=$orderId'><button class='delete-btn'>Delete</button></a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>


