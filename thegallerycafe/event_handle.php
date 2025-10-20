<?php
// Include your database connection file
include 'db_connection.php';

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_sql = "DELETE FROM events WHERE E_id = $delete_id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "Event deleted successfully.";
    } else {
        echo "Error deleting event: " . $conn->error;
    }

    // Redirect after deletion to avoid re-execution on page reload
    header("Location: event_handle.php");
    exit();
}

// Handle Updating
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['E_id'])) {
    $E_id = intval($_POST['E_id']);
    $E_title = $_POST['E_title'];
    $E_description = $_POST['E_description'];
    $E_image = $_POST['E_image'];

    // Update query
    $update_sql = "UPDATE events SET 
        E_title = '$E_title',
        E_description = '$E_description',
        E_image = '$E_image'
        WHERE E_id = $E_id";

    if ($conn->query($update_sql) === TRUE) {
        echo "Event updated successfully.";
    } else {
        echo "Error updating event: " . $conn->error;
    }

    // Redirect after update
    header("Location: event_handle.php");
    exit();
}

// Check if we are editing an event
$edit_mode = false;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_sql = "SELECT * FROM events WHERE E_id = $edit_id";
    $edit_result = $conn->query($edit_sql);

    if ($edit_result->num_rows > 0) {
        $edit_row = $edit_result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if image file is uploaded
    if (isset($_FILES["eventImage"]) && $_FILES["eventImage"]["error"] == 0) {
        // Set the target directory for the uploaded file
        $target_dir = "C:/xampp/htdocs/thegallerycafe/images/";
        
        // Create a unique file name based on the current timestamp
        $file_name = time() . "_" . basename($_FILES["eventImage"]["name"]);
        $target_file = $target_dir . $file_name;
        
        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["eventImage"]["tmp_name"], $target_file)) {
            // File successfully uploaded
            $event_image = $file_name;  // Store only the file name in the database
        } else {
            // File upload error
            echo "Sorry, there was an error uploading the file.";
            exit;
        }
    } else {
        // Handle error if no image is uploaded
        echo "Please upload an event image.";
        exit;
    }

    // Get the event title and description from the form
    $event_title = mysqli_real_escape_string($conn, $_POST['eventTitle']);
    $event_description = mysqli_real_escape_string($conn, $_POST['eventDescription']);

    // Insert the form data into the `events` table
    $sql = "INSERT INTO events (E_image, E_title, E_description) VALUES ('$event_image', '$event_title', '$event_description')";

    if (mysqli_query($conn, $sql)) {
        // Redirect or show a success message after successful insertion
        echo "<script>alert('Event added successfully!'); window.location.href = 'event_handle.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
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
                <i class="fa fa-plus"></i> Add Event
            </button>
            <a class="ord" href="logout.php">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Log Out
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->


<!-- Display Table of Events -->
<table border="1">
    <tr>
        <th>Event ID</th>
        <th>Image</th>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    <?php
    // Fetch all events from the database
    $sql = "SELECT * FROM events";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>" . $row['E_id'] . "</td>
                <td><img src='" . $row['E_image'] . "' width='100' height='100'></td>
                <td>" . $row['E_title'] . "</td>
                <td>" . $row['E_description'] . "</td>
                <td>
                    <a href='event_handle.php?edit_id=" . $row['E_id'] . "'>Edit</a> |
                    <a href='event_handle.php?delete_id=" . $row['E_id'] . "' onclick='return confirm(\"Are you sure you want to delete this event?\")'>Delete</a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No events found.</td></tr>";
    }
    ?>
</table>

<!-- Edit Event Form (only visible when editing) -->
<?php if ($edit_mode): ?>
    <h3>Edit Event</h3>
    <form action="event_handle.php" method="post">
        <input type="hidden" name="E_id" value="<?php echo $edit_row['E_id']; ?>">
        Title: <input type="text" name="E_title" value="<?php echo $edit_row['E_title']; ?>"><br>
        Description: <textarea name="E_description"><?php echo $edit_row['E_description']; ?></textarea><br>
        Image URL: <input type="text" name="E_image" value="<?php echo $edit_row['E_image']; ?>"><br>
        <input type="submit" value="Update Event">
    </form>
<?php endif; ?>

<?php $conn->close(); ?>
    
    <!-- Pop-up Form Start -->
    <div id="addEventModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Add New Event</h2>
            <form id="eventForm" action="event_handle.php" method="POST" enctype="multipart/form-data">
    <label for="eventImage">Event Image:</label>
    <input type="file" name="eventImage" id="eventImage" required><br><br>
    
    <label for="eventTitle">Event Title:</label>
    <input type="text" name="eventTitle" id="eventTitle" required><br><br>
    
    <label for="eventDescription">Event Description:</label>
    <textarea name="eventDescription" id="eventDescription" rows="4" required></textarea><br><br>
    
    <button type="submit" class="button">Submit</button>
</form>
        </div>
    </div>
    <!-- Pop-up Form End -->

    <script>
        // Open Modal
        var modal = document.getElementById("addEventModal");
        var btn = document.getElementById("addEventBtn");
        var span = document.getElementsByClassName("close")[0];

        // Open the modal when Add Event button is clicked
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // Close the modal when the 'X' button is clicked
        span.onclick = function() {
            modal.style.display = "none";
        }

        // Close the modal if user clicks outside the modal
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>
