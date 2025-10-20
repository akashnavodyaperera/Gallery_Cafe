<?php
include 'db_connection.php';
session_start();

// Check if the user is logged in
if (isset($_SESSION['C_username'])) {
    // Get the logged-in username
    $username = $_SESSION['C_username'];
    $myaccount = "myaccount.php";
} else {
    // If the user is not logged in, set the button name as "Sign In"
    $username = "Sign In";
    $myaccount = "loginregister.php";
}

// Fetch available parking spots from the database
$sql = "SELECT COUNT(*) as available FROM parking_slots WHERE is_booked = 0";
$result = $conn->query($sql);

// Check if the query executed successfully
if ($result) {
    $row = $result->fetch_assoc();
    $available_spots = $row['available']; // Number of available parking spots
} else {
    $available_spots = 0; // Default to 0 if there was an error
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/home.css">
    <title>Parking Availability</title>

    <style> 
    .header {
        position: relative; /* Position relative to allow z-index to work */
        z-index: 10; /* Higher than .full-page-cover */
    }

    .full-page-cover {
        position: fixed; /* Keep it fixed to the viewport */
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh; /* Full height of the viewport */
        background-image: url('style/carpark.jpg'); /* Replace with your image path */
        background-size: cover; /* Cover the entire section */
        background-position: center; /* Center the image */
        display: flex; /* Center the content */
        justify-content: center; /* Horizontally center */
        align-items: center; /* Vertically center */
        color: white; /* Text color */
        text-align: center; /* Center the text */
        z-index: 1; /* Ensure it is below the header and footer */
    }

    .cover-content {
        background: rgba(0, 0, 0, 0.5); /* Optional: Semi-transparent background for better readability */
        padding: 20px; /* Some padding for the content */
        border-radius: 10px; /* Optional: Rounded corners */
    }

    .button {
        background-color: #d9534f; /* Your button color */
        color: white; /* Button text color */
        padding: 10px 20px; /* Button padding */
        text-decoration: none; /* Remove underline */
        border-radius: 5px; /* Rounded corners for button */
    }
    </style>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>

    <!-- Header Start -->
    <header class="header">
        <div class="logo-container">
            <!-- Text logo for The Gallery Cafe -->
            <a href="home.php" class="logo-text">The Gallery Cafe</a>
        </div>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="reservation.php">Reservation</a></li>
                <li><a href="#aboutus-section">About Us</a></li>
                <li><a href="promotion.php">Promotions</a></li>
                <li><a href="#contactus-section">Contact Us</a></li>
                <li><a href="park_show.php">Parking</a></li>
            </ul>
        </nav>              

        <div class="header-buttons">
            <a class="ord" href="<?php echo $myaccount; ?>">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> <?php echo $username; ?>
                </button>
            </a>
        </div>

        <div class="cart">
            <a class="ord" href="cart.php">
                <i class="fa-solid fa-cart-shopping fa-xl" style="color: #d9534f;"></i>
            </a>
        </div>
    </header>
    <!-- Header End -->

    <section class="full-page-cover">
        <div class="cover-content">
            <h1>Parking Availability: <?php echo $available_spots; ?> / 20</h1> <!-- Updated to show available spots -->
            <p>Your satisfaction is our priority.</p>
            <a href="home.php" class="button">Back to Home</a>
        </div>
    </section>

    <script src="script.js"></script>

</body>
</html>
