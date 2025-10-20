<?php
// Include the database connection
include 'db_connection.php';
session_start();

if (!isset($_SESSION['C_username'])) {
    header("Location: loginregister.php");
    exit();
}

$username = $_SESSION['C_username'];

// Fetch user details from the database
$query = "SELECT * FROM customer WHERE Cus_Username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "<script>alert('User not found');</script>";
    exit();
}

// Update user details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_details'])) {
    $name = $_POST['C_name'];
    $email = $_POST['C_email'];
    $phoneno = $_POST['C_phoneno'];
    $address = $_POST['C_address'];
    $new_username = $_POST['C_username'];

    // Check if email or username already exists
    $checkEmail = "SELECT * FROM customer WHERE Cus_Email = ? AND Cus_Username != ?";
    $checkStmtEmail = $conn->prepare($checkEmail);
    $checkStmtEmail->bind_param("ss", $email, $username);
    $checkStmtEmail->execute();
    $emailResult = $checkStmtEmail->get_result();

    // Check if the new username already exists
    $checkUsername = "SELECT * FROM customer WHERE Cus_Username = ? AND Cus_Username != ?";
    $checkStmtUsername = $conn->prepare($checkUsername);
    $checkStmtUsername->bind_param("ss", $new_username, $username);
    $checkStmtUsername->execute();
    $usernameResult = $checkStmtUsername->get_result();

    if ($emailResult->num_rows > 0) {
        echo "<script>alert('Email already exists');</script>";
    } elseif ($usernameResult->num_rows > 0) {
        echo "<script>alert('Username already exists');</script>";
    } else {
        // Update query
        $updateQuery = "UPDATE customer SET Cus_Name = ?, Cus_Email = ?, Cus_Phoneno = ?, Cus_Address = ?, Cus_Username = ? WHERE Cus_Username = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("ssssss", $name, $email, $phoneno, $address, $new_username, $username);

        if ($stmt->execute()) {
            // Update the session username
            $_SESSION['C_username'] = $new_username;
            echo "<script>alert('Details updated successfully!');</script>";
        } else {
            echo "<script>alert('Error updating details');</script>";
        }
    }
}

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verify current password
    if (password_verify($current_password, $row['Cus_Password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            $updatePasswordQuery = "UPDATE customer SET Cus_Password = ? WHERE Cus_Username = ?";
            $stmt = $conn->prepare($updatePasswordQuery);
            $stmt->bind_param("ss", $hashed_password, $username);

            if ($stmt->execute()) {
                echo "<script>alert('Password changed successfully!');</script>";
            } else {
                echo "<script>alert('Error updating password');</script>";
            }
        } else {
            echo "<script>alert('New passwords do not match');</script>";
        }
    } else {
        echo "<script>alert('Current password is incorrect');</script>";
    }
}

// Handle account deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_account'])) {
    $deleteQuery = "DELETE FROM customer WHERE Cus_Username = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("s", $username);

    if ($stmt->execute()) {
        // Destroy the session and redirect to loginregister.php
        session_destroy();
        echo "<script>alert('Account deleted successfully');</script>";
        echo "<script>window.location.href = 'loginregister.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error deleting account');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account</title>
    <link rel="stylesheet" href="style/myaccount.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>
        // Function to open modal
        function openChangePasswordModal() {
            document.getElementById("changePasswordModal").style.display = "block";
        }

        // Function to close modal
        function closeChangePasswordModal() {
            document.getElementById("changePasswordModal").style.display = "none";
        }
    </script>
</head>
<body>

 <!-- Header Start -->
 <header class="header">
        <div class="logo-container">
            <!-- Text logo for The Gallery Cafe -->
            <a href="home.html" class="logo-text">The Gallery Cafe</a>
        </div>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="reservation.php">Reservation</a></li>
                <li><a href="#home.php#aboutus-section">About Us</a></li>
                <li><a href="promotion.php">Promotions</a></li>
                <li><a href="home.php#contactus-section">Contact Us</a></li>
            </ul>
        </nav>              

        <div class="cart">
            <a class="ord" href="cart.html">
                <i class="fa-solid fa-cart-shopping fa-xl" style="color: #d9534f;"></i>
            </a>
        </div>
    </header>
    <!-- Header End -->

    <h2>My Profile</h2>
    <form action="myaccount.php" method="POST">
        <label>
            <span>Name:</span>
            <input type="text" name="C_name" value="<?php echo $row['Cus_Name']; ?>" required />
        </label>
        <label>
            <span>Email:</span>
            <input type="email" name="C_email" value="<?php echo $row['Cus_Email']; ?>" required />
        </label>
        <label>
            <span>Phone No.:</span>
            <input type="text" name="C_phoneno" value="<?php echo $row['Cus_Phoneno']; ?>" required />
        </label>
        <label>
            <span>Address:</span>
            <input type="text" name="C_address" value="<?php echo $row['Cus_Address']; ?>" required />
        </label>
        <label>
            <span>Username:</span>
            <input type="text" name="C_username" value="<?php echo $row['Cus_Username']; ?>" required />
        </label>

        <button type="submit" name="update_details">Update Details</button>
    </form>

    <!-- Change Password Button -->
    <button type="button" onclick="openChangePasswordModal()">Change Password</button>

    <!-- Modal for Change Password -->
    <div id="changePasswordModal" style="display:none;">
        <form action="myaccount.php" method="POST">
            <label>
                <span>Current Password:</span>
                <input type="password" name="current_password" required />
            </label>
            <label>
                <span>New Password:</span>
                <input type="password" name="new_password" required />
            </label>
            <label>
                <span>Confirm New Password:</span>
                <input type="password" name="confirm_password" required />
            </label>
            <button type="submit" name="change_password">Change Password</button>
            <button type="button" onclick="closeChangePasswordModal()">Close</button>
        </form>
    </div>

    <!-- Delete My Account Button -->
    <form action="myaccount.php" method="POST">
        <button type="submit" name="delete_account">Delete My Account</button>
    </form>

    <!-- Logout Button (Edited Part) -->
    <form action="logout.php" method="POST">
        <button type="submit">Logout</button>
    </form>

    <!--Footer-->
    <footer>
      <p>&copy; 2024 The Gallery Cafe. All rights reserved.</p>
    </footer>
</body>
</html>
