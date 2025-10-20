<?php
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

// Include your database connection file
include 'db_connection.php';

// Fetch event data from the database
$sql = "SELECT * FROM events LIMIT 1"; // Adjust the query as needed to fetch the desired event
$result = mysqli_query($conn, $sql);

// Check if any events were returned
if ($result && mysqli_num_rows($result) > 0) {
    $event = mysqli_fetch_assoc($result);
} else {
    echo "No events found.";
    exit;
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Slider Example</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <link rel="stylesheet" href="style/promotion.css">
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

        <div class="cart">
            <a class="ord" href="cart.php">
                <i class="fa-solid fa-cart-shopping fa-xl" style="color: #d9534f;"></i>
            </a>
        </div>

    </header>
    <!-- Header End --> 


    <!-- Event Section Start -->
<section class="event-section" style="background-image: url('images/<?php echo $event['E_image']; ?>');">
    <div class="event-content">
        <h1><?php echo $event['E_title']; ?></h1>
        <p><?php echo $event['E_description']; ?></p>
    </div>
</section>
<!-- Event Section End -->

    <!--Today Offers-->
<div class="topic"><h3>Today Offers</h3></div>
<section class="trending">
    
<?php
// Include database connection
include 'db_connection.php';

// SQL query to fetch promotion data
$sql = "SELECT P_image, P_name, P_description, P_price FROM promotion";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
     // Loop through each promotion and display it in the HTML structure

 

     while($row = $result->fetch_assoc()) {
        // Assign values to variables
        $itemName = $row['P_name'];
        $itemPrice = $row['P_price'];
        $itemImage = $row['P_image'];
        $itemDescription = $row['P_description'];
    
        // Echo all HTML structure in one statement
        echo '
        <div class="trendingcard">
            <img src="' . $itemImage . '" alt="' . $itemName . '">
            <h3>' . $itemName . '</h3>
            <p>' . $itemDescription . '</p>
            <p><strong>Promotion Price:</strong> Rs.' . number_format($itemPrice, 2) . '</p>
            <button class="add-to-cart" data-name="' . $itemName . '" data-price="' . $itemPrice . '" data-img="images/' . $itemImage . '">Add to Cart</button>
        </div>';
    }
    
    echo '</section>';
} else {
    echo "No promotions found.";
}

$conn->close();
?>
</section>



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

<script src="script.js"></script>
</body>
</html>
