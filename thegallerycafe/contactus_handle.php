<?php
// Include the database connection
include 'db_connection.php';

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM contactus WHERE Con_Id = $delete_id";
    $result = mysqli_query($conn, $delete_query);
    if ($result) {
        echo "<script>alert('Record deleted successfully');</script>";
    } else {
        echo "<script>alert('Failed to delete record');</script>";
    }
}

// Fetch the data
$query = "SELECT * FROM contactus";
$result = mysqli_query($conn, $query);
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

<style>
        /* CSS styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: #d32f2f;
        }
    </style>
<body>

    <!-- Header Start -->
    <header class="header">
        <div class="logo-container">
            <a href="home.html" class="logo-text">The Gallery Cafe</a>
        </div>

        <nav class="navbar">
            <ul>
                <li>Welcome</li>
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
    <h2>Contact Us Messages</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone Number</th>
            <th>Email</th>
            <th>Message</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['Con_Id']; ?></td>
            <td><?php echo $row['Con_Name']; ?></td>
            <td><?php echo $row['Con_Phoneno']; ?></td>
            <td><?php echo $row['Con_Email']; ?></td>
            <td><?php echo $row['Con_Message']; ?></td>
            <td>
                <a href="contactus_handle.php?delete_id=<?php echo $row['Con_Id']; ?>" onclick="return confirm('Are you sure you want to delete this record?')">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>

