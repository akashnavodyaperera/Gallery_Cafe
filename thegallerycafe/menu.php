<?php
// Include your database connection file
include('db_connection.php');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Define the categories you want to display
$categories = ['MainCourses', 'SideDishes', 'Soup', 'Desserts', 'Beverages'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/menu.css">
    <title>Menu Page</title>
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
        <div class="cart">
            <a class="ord" href="cart.php">
                <i class="fa-solid fa-cart-shopping fa-xl" style="color: #d9534f;"></i>
            </a>
        </div>
    </header>
    <!-- Header End --> 

    <!-- Menu Tabs Start -->
    <div class="menutabs">
        <button class="tablink" onclick="openMenu(event, 'MainCourses')" id="defaultOpen">
            <i class="fa-solid fa-utensils" style="color: #d9534f;"></i> Main Courses
        </button>
        <button class="tablink" onclick="openMenu(event, 'SideDishes')">
            <i class="fa-solid fa-bowl-food" style="color: #d5534f;"></i> Side Dishes
        </button>
        <button class="tablink" onclick="openMenu(event, 'Soup')">
            <i class="fa-solid fa-plate-wheat" style="color: #d9534f;"></i> Soup
        </button>
        <button class="tablink" onclick="openMenu(event, 'Desserts')">
            <i class="fa-solid fa-ice-cream" style="color: #d9534f;"></i> Desserts
        </button>
        <button class="tablink" onclick="openMenu(event, 'Beverages')">
            <i class="fa-solid fa-martini-glass-citrus" style="color: #d9534f;"></i> Beverages
        </button>
    </div>
    <!-- Menu Tabs End -->

    <!-- Menu Content Start -->
  <div id="menu-content">
    <?php
    foreach ($categories as $category) {
        echo "<div id='$category' class='tabcontent'>";
        
        $query = "SELECT * FROM item WHERE Item_Category = '$category'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $counter = 0;  // Counter to keep track of items per row
            echo "<div class='menurow'>";  // Start a new row

            while ($row = mysqli_fetch_assoc($result)) {
                if ($counter % 2 == 0 && $counter != 0) {
                    echo "</div><div class='menurow'>";  // Close the row and start a new one after every 2 items
                }

                $itemName = $row['Item_Name'];
                $itemDescription = $row['Item_Description'];
                $itemPrice = $row['Item_Price'];
                $itemImage = $row['Item_Image'];

                echo "
                <div class='menuitem'>
                    <img src='images/$itemImage' alt='$itemName'>
                    <div class='menuinfo'>
                        <h3>$itemName</h3>
                        <p>$itemDescription</p>
                    </div>
                    <div class='menuprice'>
                        <span>Rs.$itemPrice</span>
                        <button class='add-to-cart' data-name='$itemName' data-price='$itemPrice' data-img='images/$itemImage'>Add to Cart</button>
                    </div>
                </div>";

                $counter++;  // Increment counter after displaying each item
            }

            echo "</div>";  // Close the last row
        } else {
            echo "<p>No items found in this category.</p>";
        }

        echo "</div>";
    }
    ?>
</div>
    <!-- Menu Content End -->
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
