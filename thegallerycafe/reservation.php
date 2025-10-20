<?php
session_start();
include 'db_connection.php'; // Assumes you have a connection file to your MySQL database

// Default values for form fields
$name = "";
$email = "";
$phone = "";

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

// Fetch customer details from the customer table
$sql = "SELECT Cus_Name, Cus_Email, Cus_Phoneno FROM customer WHERE Cus_Username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// If customer exists, auto-fill the form fields
if ($result->num_rows > 0) {
    $customer = $result->fetch_assoc();
    $name = $customer['Cus_Name'];
    $email = $customer['Cus_Email'];
    $phone = $customer['Cus_Phoneno'];
}

// Function to count total guest reservations for the day
function getGuestCountForDate($conn, $date) {
    $sql = "SELECT SUM(Res_Guests) as total_guests FROM reservations WHERE Res_Date = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total_guests'] ?? 0;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $res_name = $_POST['name'];
    $res_email = $_POST['email'];
    $res_phone = $_POST['phone'];
    $res_guests = (int) $_POST['guests'];
    $res_date = $_POST['date'];
    $res_time = $_POST['time'];
    $res_message = $_POST['message'];
    
    // Check the total number of guests for the selected date
    $total_guests = getGuestCountForDate($conn, $res_date);

    if ($total_guests >= 80) {
        echo "<script>alert('All tables are full for this date. Please choose another day.');</script>";
    } elseif (($total_guests + $res_guests) > 80) {
        echo "<script>alert('Maximum guests limit of 80 reached for this date.');</script>";
    } else {
        // Insert reservation into the database
        if (isset($_SESSION['C_username'])) {
            $sql = "SELECT Cus_Id FROM customer WHERE Cus_Username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $_SESSION['C_username']);
            $stmt->execute();
            $result = $stmt->get_result();
            $customer = $result->fetch_assoc();
            $cus_id = $customer['Cus_Id'];
        } else {
            // If not logged in, set customer ID as null or 0
            $cus_id = null;
        }

        $sql = "INSERT INTO reservations (Cus_Id, Res_Date, Res_Time, Res_Guests, Res_Message) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $cus_id, $res_date, $res_time, $res_guests, $res_message);
        $stmt->execute();

        echo "<script>alert('Reservation successful!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/home.css">
    <title>Document</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4On




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= , initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/reservation.css">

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
                <li><a href="promotion.php">Promotion</a></li>
                <li><a href="reservation.php">Reservation</a></li>
                <li><a href="home.php#aboutus-section">About Us</a></li>
                <li><a href="home.php#contactus-section">Contact Us</a></li>
            </ul>
        </nav>              

        <div class="header-buttons">
            <a class="ord" href=" <?php echo $myaccount; ?>">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> <?php echo $username; ?>
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->



    <div class="reservation-section">
        <div class="reservation-container">
            <div class="reservation-info">
                <h2>Reserve Now</h2>
                <h3>Here You Can Make A Reservation Or Just Walk in to our cafe</h3>
                <p>Make time day and come to gallery cafe. Enjoy meals together with your family or friends and make a tasteful memory together.</p>
            </div>
            <div class="reservation-form">
                <h3>Table Reservation</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name*" value="<?php echo $name; ?>" required>
                        <input type="email" name="email" placeholder="Your Email Address" value="<?php echo $email; ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="phone" placeholder="Phone Number*" value="<?php echo $phone; ?>" required>
                        <input type="text" name="guests" placeholder="Number Of Guests" required>
                    </div>
                    <div class="form-group">
                        <input type="date" name="date" required>
                        <input type="time" name="time" required>
                    </div>
                    <textarea name="message" placeholder="Message" rows="5"></textarea>
                    <button type="submit">Make A Reservation</button>
                </form>
            </div>
        </div>
    </div>


    <!--Footer Start-->
<footer class="footer">
    <div class="fcontainer">
        <div class="fcolumn">
            <h3>The Gallery Cafe</h3>
            <p>Since 1996</p>
        </div>
        <div class="fcolumn">
            <h3>Community</h3>
            <ul>
                <li><a href="#">Community Central</a></li>
                <li><a href="#">Support</a></li>
            </ul>
        </div>
        <div class="fcolumn">
            <h3>Gallery(Pvt)Ltd</h3>
            <ul>
                <li><a href="#">About us</a></li>
                <li><a href="#">Careers</a></li>
                <li><a href="#">Contact us</a></li>
            </ul>
        </div>
        <div class="fcolumn">
            <h3>Further Information</h3>
            <ul>
                <li><a href="#">Terms & Conditions</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
        <div class="fcolumn">
            <h3>Follow us</h3>
            <div class="socialicons">
                <a href="#"><img src="images/footer/icons8-facebook-24.png" alt="Facebook"></a>
                <a href="#"><img src="images/footer/icons8-twitter-24.png" alt="Twitter"></a>
                <a href="#"><img src="images/footer/icons8-linkedin-24.png" alt="LinkedIn"></a>
              
            </div>
        </div>
    </div>
</footer>
    
</body>
</html>