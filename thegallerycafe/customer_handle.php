<?php
// Include your database connection file
include('db_connection.php');

// Handle delete request
if (isset($_GET['delete_id'])) {
    $customer_id = $_GET['delete_id'];

    // Delete query with correct column name
    $delete_query = "DELETE FROM customer WHERE Cus_Id = '$customer_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        echo "<script>alert('Customer deleted successfully!');</script>";
    } else {
        echo "<script>alert('Failed to delete customer');</script>";
    }

    // Redirect to avoid multiple delete prompts on refresh
    header("Location: customer_handle.php");
    exit(); // Ensure no further code is executed
}

// Handle edit request
if (isset($_POST['update'])) {
    $customer_id = $_POST['Cus_Id']; // Hidden field in the form
    $name = $_POST['Cus_Name'];
    $email = $_POST['Cus_Email'];
    $phone = $_POST['Cus_Phoneno'];
    $address = $_POST['Cus_Address'];
    $username = $_POST['Cus_Username'];

    // Update query with correct column names
    $update_query = "UPDATE customer SET Cus_Name='$name', Cus_Email='$email', Cus_Phoneno='$phone', Cus_Address='$address', Cus_Username='$username' WHERE Cus_Id='$customer_id'";
    $update_result = mysqli_query($conn, $update_query);

    if ($update_result) {
        echo "<script>alert('Customer updated successfully!');</script>";
    } else {
        echo "<script>alert('Failed to update customer');</script>";
    }
}

// Initialize the search query and handle search request
$search_query = ''; // Default query condition is empty
if (isset($_GET['search']) && !empty($_GET['search'])) { // Check if search term exists and is not empty
    $search_username = mysqli_real_escape_string($conn, $_GET['search']);
    $search_query = " WHERE Cus_Username LIKE '%$search_username%'";
}

// Fetch customer data, filtered by search if applicable
$query = "SELECT * FROM customer" . $search_query;
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($conn)); // Error handling for failed queries
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Customers</title>
    <link rel="stylesheet" href="style/adminpanel.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <!-- Header Start -->
    <header class="header">
        <div class="logo-container">
            <a href="home.html" class="logo-text">The Gallery Cafe</a>
        </div>

        <nav class="navbar">
            <ul>
                <li>Welcome Admin</li>
            </ul>
        </nav>              

        <div class="header-buttons">
            <a class="ord" href="logout.php">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Log Out
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->
     
    <div class="container">
        <div class="search">
            <form method="GET" action="customer_handle.php">
                <input type="text" id="searchInput" name="search" placeholder="Search by Username..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>

        <!-- Table to display customer data -->
        <table border="1">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['Cus_Name']; ?></td>
                        <td><?php echo $row['Cus_Email']; ?></td>
                        <td><?php echo $row['Cus_Phoneno']; ?></td>
                        <td><?php echo $row['Cus_Address']; ?></td>
                        <td><?php echo $row['Cus_Username']; ?></td>
                        <td>
                            <!-- Edit button triggers the form to fill with customer data -->
                            <button onclick="editCustomer(<?php echo $row['Cus_Id']; ?>, '<?php echo $row['Cus_Name']; ?>', '<?php echo $row['Cus_Email']; ?>', '<?php echo $row['Cus_Phoneno']; ?>', '<?php echo $row['Cus_Address']; ?>', '<?php echo $row['Cus_Username']; ?>')">Edit</button> |
                            <a href="customer_handle.php?delete_id=<?php echo $row['Cus_Id']; ?>" onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Edit Customer Form (hidden by default, shown when edit button is clicked) -->
        <div id="editForm" style="display: none;">
            <h3>Edit Customer</h3>
            <form method="POST" action="">
                <input type="hidden" name="Cus_Id" id="Cus_Id">
                <label for="Cus_Name">Name:</label>
                <input type="text" name="Cus_Name" id="Cus_Name" required><br>

                <label for="Cus_Email">Email:</label>
                <input type="email" name="Cus_Email" id="Cus_Email" required><br>

                <label for="Cus_Phoneno">Phone:</label>
                <input type="text" name="Cus_Phoneno" id="Cus_Phoneno" required><br>

                <label for="Cus_Address">Address:</label>
                <input type="text" name="Cus_Address" id="Cus_Address" required><br>

                <label for="Cus_Username">Username:</label>
                <input type="text" name="Cus_Username" id="Cus_Username" required><br>

                <button type="submit" name="update">Update Customer</button>
            </form>
        </div>

    </div>

    <!-- JavaScript to fill form with customer data for editing -->
    <script>
    function editCustomer(id, name, email, phone, address, username) {
        document.getElementById('Cus_Id').value = id;
        document.getElementById('Cus_Name').value = name;
        document.getElementById('Cus_Email').value = email;
        document.getElementById('Cus_Phoneno').value = phone;
        document.getElementById('Cus_Address').value = address;
        document.getElementById('Cus_Username').value = username;

        // Show the edit form
        document.getElementById('editForm').style.display = 'block';
    }
    </script>

</body>
</html>
