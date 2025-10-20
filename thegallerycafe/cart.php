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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="style/cart.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>

    
     <!-- Header Start -->
     <header class="header">
        <div class="logo-container">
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


    <div class="cart-container">
        <!-- Cart items will be injected here dynamically -->
    </div>

    <div class="cart-footer">
        <div class="cart-total">
            <span>Total: Rs. 0.00</span>
        </div>
        <div class="cart-buttons">
            <button id="preorder-btn">Pre-order</button>
            <button id="ordernow-btn">Order Now</button>
            <button id="clearcart-btn">Clear Cart</button>
            <button id="back-btn">Back</button> <!-- New Back button -->
        </div>
    </div>


    <!--order now model-->

    <div id="order-now-modal" class="modal">
  <div class="modal-content">
    <span id="close-order-now" class="close">&times;</span>
    <h2>Order Now</h2>
    <form id="order-now-form">
      <label for="order-name">Full Name:</label>
      <input type="text" id="order-name" name="order-name" required><br>

      <label for="order-address">Address:</label>
      <input type="text" id="order-address" name="order-address" required><br>

      <label for="order-phone">Phone Number:</label>
      <input type="text" id="order-phone" name="order-phone" required><br>

      <button type="submit" id="ordernow-submit-btn">Submit Order</button>
    </form>
  </div>
</div>





    <!-- Pre-order Modal -->
<div id="preorder-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn" id="close-preorder">&times;</span>
        <h2>Pre-order</h2>
        <form id="preorder-form">
            <label for="arrival-date">Arrival Date:</label>
            <input type="date" id="arrival-date" name="arrival-date" required>

            <label for="arrival-time">Arrival Time:</label>
            <input type="time" id="arrival-time" name="arrival-time" required>

            <button type="submit" id="preorder-submit-btn">Submit</button>
        </form>

        <!-- Success message placeholder -->
        <div id="preorder-success-message" style="display:none; margin-top: 10px; color: green;">
            Pre-order successful! We look forward to serving you.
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


   

    <script src="cart.js"></script>
</body>
</html>


    