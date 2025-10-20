<?php
// Include your database connection file
include 'db_connection.php';

// Check if a reservation delete request has been made
if (isset($_GET['delete'])) {
    $resId = $_GET['delete'];

    // Prepare the DELETE SQL query
    $deleteQuery = "DELETE FROM reservations WHERE Res_Id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $resId);

    if ($stmt->execute()) {
        echo "<script>alert('Reservation deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting reservation');</script>";
    }
}

// Check if a reservation confirmation request has been made
if (isset($_GET['confirm'])) {
    $resId = $_GET['confirm'];

    // Prepare the UPDATE SQL query to mark as confirmed
    $confirmQuery = "UPDATE reservations SET Res_Confirmed = 1 WHERE Res_Id = ?";
    $stmt = $conn->prepare($confirmQuery);
    $stmt->bind_param("i", $resId);

    if ($stmt->execute()) {
        echo "<script>alert('Reservation confirmed successfully');</script>";
    } else {
        echo "<script>alert('Error confirming reservation');</script>";
    }
}

// Fetch reservations and customer names from the database
$query = "
    SELECT reservations.Res_Id, reservations.Res_Date, reservations.Res_Time, reservations.Res_Guests, reservations.Res_Message, reservations.Res_Confirmed, customer.Cus_Name
    FROM reservations
    JOIN customer ON reservations.Cus_Id = customer.Cus_Id
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reservations</title>
    <link rel="stylesheet" href="style/adminpanel.css">
    <style>
        /* Add some custom styles for the new button */

        .processing-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        .processing-btn.confirmed {
            background-color: green;
            color: white;
        }

        .processing-btn.disabled {
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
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

    <!-- Reservations Management Table -->
    <div class="container">
        <h2>Manage Reservations</h2>
        <table border="1">
            <tr>
                <th>Reservation ID</th>
                <th>Customer Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Guests</th>
                <th>Message</th>
                <th>Action</th>
            </tr>

            <?php
            // Loop through the reservation data and display it
            while ($row = $result->fetch_assoc()) {
                // Check if the reservation is confirmed
                $confirmed = $row['Res_Confirmed'] == 1 ? true : false;
                $buttonText = $confirmed ? "Confirmed" : "Processing";
                $buttonClass = $confirmed ? "confirmed disabled" : "";
                $disabledAttr = $confirmed ? "disabled" : "";

                echo "<tr>
                        <td>{$row['Res_Id']}</td>
                        <td>{$row['Cus_Name']}</td>
                        <td>{$row['Res_Date']}</td>
                        <td>{$row['Res_Time']}</td>
                        <td>{$row['Res_Guests']}</td>
                        <td>{$row['Res_Message']}</td>
                        <td>
                            <a href='reservation_handle.php?delete={$row['Res_Id']}' onclick=\"return confirm('Are you sure you want to delete this reservation?');\">
                                <button>Delete</button>
                            </a>
                            <a href='reservation_handle.php?confirm={$row['Res_Id']}'>
                                <button class='processing-btn $buttonClass' $disabledAttr>$buttonText</button>
                            </a>
                        </td>
                    </tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
