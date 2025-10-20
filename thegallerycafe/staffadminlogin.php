<?php
// Enable error reporting to catch issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include the database connection file
require 'db_connection.php'; // assuming $conn is your mysqli connection

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUsername = $_POST['username'];
    $inputPassword = $_POST['password'];

    // Admin login check
    if ($inputUsername === 'admin' && $inputPassword === '12345') {
        // Admin login successful
        $_SESSION['username'] = $inputUsername;
        header('Location: adminpanel.php');
        exit();
    } else {
        // Staff login validation with mysqli
        $stmt = $conn->prepare("SELECT * FROM staff WHERE S_Username = ?");
        $stmt->bind_param('s', $inputUsername); // 's' for string type
        
        // Execute the query
        $stmt->execute();
        
        // Get the result
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
        
        // Verify password
        if ($staff && password_verify($inputPassword, $staff['S_Password'])) {
            // Password matches, log in to staff panel
            $_SESSION['username'] = $staff['S_Username'];
            header('Location: staffpanel.php');
            exit();
        } else {
            // Invalid credentials
            echo "<script>alert('Invalid username or password');</script>";
        }

        // Close statement
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff/Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .login-container h1 {
            margin-bottom: 20px;
            text-align: center;
        }
        .login-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .login-container button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h1>Login</h1>
    <form action="staffadminlogin.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
