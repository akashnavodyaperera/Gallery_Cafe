<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "thegallerycafe";
$port = 3306;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // If the connection is successful, output to the JavaScript console
    echo "<script>console.log('Database connection successful');</script>";
}
?>
