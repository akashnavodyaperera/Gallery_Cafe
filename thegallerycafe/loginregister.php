<?php
// Include the database connection
include 'db_connection.php';

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['form_type'] == "signup") {
        // Sign Up logic
        $name = $_POST['C_name'];
        $email = $_POST['C_email'];
        $phoneno = $_POST['C_phoneno'];
        $address = $_POST['C_address'];
        $username = $_POST['C_username'];
        $password = password_hash($_POST['C_password'], PASSWORD_BCRYPT);

        // Check if the username or email already exists
        $checkQuery = "SELECT * FROM customer WHERE Cus_Username = ? OR Cus_Email = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Check if the existing record is due to username or email
            if ($row['Cus_Username'] == $username) {
                echo "<script>alert('The entered username already exists!');</script>";
            } elseif ($row['Cus_Email'] == $email) {
                echo "<script>alert('The entered email already exists!');</script>";
            }
        } else {
            // Insert the new customer
            $insertQuery = "INSERT INTO customer (Cus_Name, Cus_Email, Cus_Phoneno, Cus_Address, Cus_Username, Cus_Password) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param("ssssss", $name, $email, $phoneno, $address, $username, $password);

            if ($stmt->execute()) {
                echo "<script>alert('Registration successful!');</script>";
            } else {
                echo "<script>alert('Error: Could not register');</script>";
            }
        }

    } elseif ($_POST['form_type'] == "signin") {
        // Sign In logic
        $username = trim($_POST['C_username']);
        $password = trim($_POST['C_password']);

        // Fetch the user from the database using prepared statement
        $query = "SELECT * FROM customer WHERE Cus_Username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<script>console.log('User found');</script>";
            echo "<script>console.log('Stored Hash: " . $row['Cus_Password'] . "');</script>";
        
            if (password_verify($password, $row['Cus_Password'])) {
                $_SESSION['C_username'] = $row['Cus_Username'];
                echo "<script>alert('Login Successful'); window.location.href = 'home.php';</script>";
            } else {
                echo "<script>alert('Invalid username or password');</script>";
                echo "<script>console.log('Password mismatch');</script>";
            }
        } 
} else {
    echo "<script>alert('Invalid username or password');</script>";
    echo "<script>console.log('User not found');</script>";
}
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style/loginregister.css">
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
 
    </header>
    <!-- Header End -->
    <!-- Login Container Start -->
    <br>
    <br>
        <div class="cont">
        <form action="loginregister.php" method="POST">
    <input type="hidden" name="form_type" value="signin">
    <h2>Welcome</h2>
    <label>
        <span>Username</span>
        <input type="text" name="C_username" required />
    </label>
    <label>
        <span>Password</span>
        <input type="password" name="C_password" required />
    </label>
    <button type="submit" class="submit">Sign In</button>
</form>

            <div class="sub-cont">
                <div class="img">
                    <div class="img__text m--up">
                     
                        <h3>Don't have an account? Please Sign up!</h3>
                    </div>
                    <div class="img__text m--in">
                    
                        <h3>If you already has an account, just sign in.<h3>
                    </div>
                    <div class="img__btn">
                        <span class="m--up">Sign Up</span>
                        <span class="m--in">Sign In</span>
                    </div>
                </div>
                <form action="loginregister.php" method="POST">
    <input type="hidden" name="form_type" value="signup">
    <label>
        <span>Name</span>
        <input type="text" name="C_name" required />
    </label>
    <label>
        <span>Email</span>
        <input type="email" name="C_email" required />
    </label>
    <label>
        <span>Phone No.</span>
        <input type="text" name="C_phoneno" required />
    </label>
    <label>
        <span>Address</span>
        <input type="text" name="C_address" required />
    </label>
    <label>
        <span>Username</span>
        <input type="text" name="C_username" required />
    </label>
    <label>
        <span>Password</span>
        <input type="password" name="C_password" required />
    </label>
    <button type="submit" class="submit">Sign Up</button>
</form>


            </div>  
        </div>
    <!-- Login Container End -->

    <!-- Footer Start -->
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
    <!-- Footer End -->

    <script>
        document.querySelector('.img__btn').addEventListener('click', function() {
            document.querySelector('.cont').classList.toggle('s--signup');
        });
    </script>

</body>
</html>
