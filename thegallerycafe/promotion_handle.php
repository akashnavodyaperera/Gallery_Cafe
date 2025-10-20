<?php
// Include database connection
include 'db_connection.php';

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_sql = "DELETE FROM promotion WHERE P_id = $delete_id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "Promotion deleted successfully.";
    } else {
        echo "Error deleting promotion: " . $conn->error;
    }

    // Redirect after deletion to avoid re-execution on page reload
    header("Location: promotion_handle.php");
    exit();
}

// Handle Updating
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['P_id'])) {
    $P_id = intval($_POST['P_id']);
    $P_name = $_POST['P_name'];
    $P_description = $_POST['P_description'];
    $P_price = $_POST['P_price'];
    $P_image = $_POST['P_image'];

    // Update query
    $update_sql = "UPDATE promotion SET 
        P_name = '$P_name',
        P_description = '$P_description',
        P_price = '$P_price',
        P_image = '$P_image'
        WHERE P_id = $P_id";

    if ($conn->query($update_sql) === TRUE) {
        echo "Promotion updated successfully.";
    } else {
        echo "Error updating promotion: " . $conn->error;
    }

    // Redirect after update
    header("Location: promotion_handle.php");
    exit();
}

// Check if we are editing a promotion
$edit_mode = false;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_sql = "SELECT * FROM promotion WHERE P_id = $edit_id";
    $edit_result = $conn->query($edit_sql);

    if ($edit_result->num_rows > 0) {
        $edit_row = $edit_result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $P_name = $_POST['P_name'];
    $P_description = $_POST['P_description'];
    $P_price = $_POST['P_price'];

    // Define the directory where images will be uploaded
    $upload_dir = 'C:/xampp/htdocs/thegallerycafe/images/';

    // Handle file upload
    if (isset($_FILES['P_image']) && $_FILES['P_image']['error'] == 0) {
        $image_name = basename($_FILES['P_image']['name']); // Get the filename
        $image_tmp = $_FILES['P_image']['tmp_name'];
        $image_path = $upload_dir . $image_name;

        // Save the image to the specified folder
        if (move_uploaded_file($image_tmp, $image_path)) {
            // Save only the relative path to the image in the database (to access the image later via HTML)
            $P_image = 'images/' . $image_name;
        } else {
            echo "Failed to upload image.";
            exit();
        }
    } else {    
        echo "Image is required.";
        exit();
    }

    // Prepare and execute the SQL query to insert the promotion data
    $sql = "INSERT INTO promotion (P_image, P_name, P_description, P_price) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssd", $P_image, $P_name, $P_description, $P_price);

    if ($stmt->execute()) {
        echo "<script>alert('Promotion item added successfully');</script>";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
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
            <button class="button" id="addEventBtn">
                <i class="fa fa-plus"></i> Add Promotion
            </button>
            <a class="ord" href="logout.php">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Log Out
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->

    <!-- Display Table of Promotions -->
<table border="1">
    <tr>
        <th>Promotion ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    <?php
    // Fetch all promotions from the database
    $sql = "SELECT * FROM promotion";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>" . $row['P_id'] . "</td>
                <td><img src='" . $row['P_image'] . "' width='100' height='100'></td>
                <td>" . $row['P_name'] . "</td>
                <td>" . $row['P_description'] . "</td>
                <td>" . $row['P_price'] . "</td>
                <td>
                    <a href='promotion_handle.php?edit_id=" . $row['P_id'] . "'>Edit</a> |
                    <a href='promotion_handle.php?delete_id=" . $row['P_id'] . "' onclick='return confirm(\"Are you sure you want to delete this promotion?\")'>Delete</a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No promotions found.</td></tr>";
    }
    ?>
</table>

<!-- Edit Promotion Form (only visible when editing) -->
<?php if ($edit_mode): ?>
    <h3>Edit Promotion</h3>
    <form action="promotion_handle.php" method="post">
        <input type="hidden" name="P_id" value="<?php echo $edit_row['P_id']; ?>">
        Name: <input type="text" name="P_name" value="<?php echo $edit_row['P_name']; ?>"><br>
        Description: <textarea name="P_description"><?php echo $edit_row['P_description']; ?></textarea><br>
        Price: <input type="text" name="P_price" value="<?php echo $edit_row['P_price']; ?>"><br>
        Image URL: <input type="text" name="P_image" value="<?php echo $edit_row['P_image']; ?>"><br>
        <input type="submit" value="Update Promotion">
    </form>
<?php endif; ?>

<?php $conn->close(); ?>


    <div class="popup-container" id="popupContainer">
    <div class="popup">
        <h2>Add Promotion</h2>
        <form id="addPromotionForm" method="POST" enctype="multipart/form-data" action="promotion_handle.php">
            <label for="P_image">Image:</label>
            <input type="file" name="P_image" id="P_image" required>

            <label for="P_name">Item Name:</label>
            <input type="text" name="P_name" id="P_name" required>

            <label for="P_description">Description:</label>
            <textarea name="P_description" id="P_description" required></textarea>

            <label for="P_price">Price:</label>
            <input type="number" step="0.01" name="P_price" id="P_price" required>

            <button type="submit" class="submit-btn">Submit</button>
            <button type="button" class="close-btn" id="closePopupBtn">Close</button>
        </form>
    </div>
</div>

<style>
    .popup-container {
        display: none; /* Initially hidden */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
    }

    .popup {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 300px;
    }

    .popup h2 {
        margin-bottom: 15px;
    }

    .popup label {
        display: block;
        margin-bottom: 5px;
    }

    .popup input,
    .popup textarea {
        width: 100%;
        margin-bottom: 10px;
        padding: 8px;
    }

    .popup .submit-btn {
        background-color: #28a745;
        color: #fff;
        padding: 10px;
        border: none;
        cursor: pointer;
        width: 100%;
    }

    .popup .close-btn {
        background-color: #dc3545;
        color: #fff;
        padding: 10px;
        border: none;
        cursor: pointer;
        width: 100%;
        margin-top: 10px;
    }
</style>


<script>
    // Show the popup
    document.getElementById('addEventBtn').addEventListener('click', function() {
        document.getElementById('popupContainer').style.display = 'flex';
    });

    // Close the popup
    document.getElementById('closePopupBtn').addEventListener('click', function() {
        document.getElementById('popupContainer').style.display = 'none';
    });
</script>


</body>
</html>
