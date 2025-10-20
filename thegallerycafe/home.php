<?php
    // Check if the form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Include the database connection file
        include 'db_connection.php';

        // Retrieve form data and sanitize it
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $message = $_POST['message'];

        // Prepare and execute SQL query to insert data into the database
        $sql = "INSERT INTO contactus (Con_Name, Con_Phoneno, Con_Email, Con_Message) 
                VALUES (?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $name, $phone, $email, $message);

            if ($stmt->execute()) {
                // Redirect to a thank you page or display a success message
                echo "<script>alert('Your Message sent Successfully');</script>";
                // Optionally redirect to another page using header("Location: thank_you.php");
            } else {
                echo "<script>alert('Error: Could not execute the query.');</script>";
            }

            $stmt->close();
        }
    }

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

    <!--Home Page Start-->
    <section class="home">
        <div class="homepage">
            <h2>The Gallery Cafe</h2>
            <p>THE BEST EXPERIENCE</p>
            <a href="reservation.php" class="btn">Make A Reservation</a>
        </div>
        <div class="homepage img">
            <img src="images/homepage/home.jpg" alt="Restaurant Image">
        </div>
    </section>
   <!--Home Page End-->

   <!--Our Services-->
   <section class="services-section">
    <h3>Offering</h3>
    <h1>Our Amazing Services</h1>
    <div class="services-container">
        <div class="service-item">
            <img src="images/services/restaurant.png" alt="Excellent food">
            <h2>Excellent food</h2>
            <p>We offer our clients excellent quality services for many years, with the best and delicious food in the city.</p>
            <button class="service-button"><a href="menu.php">View Menu</a></button>
        </div>
        <div class="service-item">
            <img src="images/services/food-delivery.png" alt="Fast food">
            <h2>Pre Order</h2>
            <p>Now you can pre order you favorite foods through online. Come and grab your food. Save your time and enjoy.</p>
            <button class="service-button"><a href="menu.php">View Menu</a></button>
        </div>
        <div class="service-item">
            <img src="images/services/fast-delivery.png" alt="Delivery">
            <h2>Delivery</h2>
            <p>Deliver your favorite food to your place. No need to come. We deliver your food 2x faster. Enjoy in hot and fresh. </p>
            <button class="service-button"><a href="menu.php">View Menu</a></button>
        </div>
    </div>
</section>


    <!--About us Start-->
    <section id="aboutus-section" class="aboutus">
    <div class="container">
        <div class="abouttext">
            <h2>--About Us</h2>
            <h3>Where every flavor tells a story !</h3>
            <p>
                Nestled in the vibrant city of Colombo, The Gallery Cafe is a culinary haven that brings 
                together the rich flavors of Chinese, Italian, and Sri Lankan cuisine. Our restaurant is more
                 than just a place to eat—it's an experience. At The Gallery Cafe, we believe in creating unforgettable 
                 dining moments by combining exquisite food with exceptional service. Each dish is crafted with passion,
                  whether it's a classic Italian pasta, a fiery Sri Lankan curry, or a delicate Chinese stir-fry. Our commitment 
                  to quality and customer satisfaction is at the heart of everything we do. Join us at The Gallery Cafe, where every
                   meal is a masterpiece, and every visit is a celebration of taste.   
            </p>
            <p><a href="www.facebook.com">Visit Our Social Media<br> </a></p>
            <div class="smallimages">
                <img src="images/aboutus/1.png" alt="Dish 1">
                <img src="images/aboutus/2.png" alt="Dish 2">
                <img src="images/aboutus/3.png" alt="Dish 3">
            </div>
        </div>
        <div class="aboutimg">
            <img src="images/aboutus/aboutus.jpg" alt="About Us Image">
        </div>
    </div>
</section>
<!--About us End-->



<!--Most Trendings Start-->
<div class="topic"><h3>--Trending Dishes</h3></div>
<section class="trending">
    
    <div class="trendingcard">
        <img src="images/Spaghetti Carbonara.jpeg" alt="Lasagna Bolognese">
        <h3>Spaghetti Carbonara</h3>
        <button class="service-button"><a href="menu.php">View Menu</a></button>
    </div>
    <div class="trendingcard">
        <img src="images/Caprese Salad.jpeg" alt="Italian Minestrone Soup">
        <h3>Caprese Salad</h3>
        <p>Hearty vegetable soup with beans and pasta.</p>
        <button class="service-button"><a href="menu.php">View Menu</a></button>
    </div>
    <div class="trendingcard">
        <img src="images/Lamprais.jpeg" alt="Spring Rolls">
        <h3>Lampraiss</h3>
        <button class="service-button"><a href="menu.php">View Menu</a></button>
    </div>
</section>

<!--Most Trending End-->



<!--Chief Start-->
<section class="ourchefs">
    <h2>Our Chefs</h2>
    <h3>We offer the best ingredients for you</h3>
    <div class="chef">
        <div class="chefs">
            <img src="images/chef/chef1.png" alt="Randy Walker">
            <h4>Martin Smith</h4>
            <p>Italian Chef</p>
        </div>
        <div class="chefs">
            <img src="images/chef/chef2.png" alt="David Martin">
            <h4>Rebecca Jecub</h4>
            <p>Chinese Chef</p>
        </div>
        <div class="chefs">
            <img src="images/chef/chef3.jpg" alt="Peter Perkson">
            <h4>Saman Abeywickrama</h4>
            <p>Sri Lankan Chef</p>
        </div>
    </div>
</section>
<!--Chief End-->


<!--Contact Start-->
<section id="contactus-section" class="contactus">
    <div class="contact">
        <div class="contactinfo">
            <h2>Contact Us</h2>
            <ul>
                <li>
                    <span class="icon"><img src="images/contactuspng/icons8-location-32.png" alt="Location"></span>
                    <span class="text">No.54, Galle Road, Colombo, Sri Lanka</span>
                </li>
                <li>
                    <span class="icon"><img src="images/contactuspng/icons8-phone-30.png" alt="Phone"></span>
                    <span class="text">(+94) 123456789012</span>
                </li>
                <li>
                    <span class="icon"><img src="images/contactuspng/icons8-email-30.png" alt="Email"></span>
                    <span class="text">gallerycafe@gmail.com</span>
                </li>
            </ul>
        </div>
        <div class="contactform">
        <form method="POST" action="home.php">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="4" required></textarea>

                    <button type="submit" class="button">Send Message</button>
                </form>
        </div>
    </div>
</section>
<!--Contact End-->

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
                <li><a href="staffadminlogin.php">Staff</a></li>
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


