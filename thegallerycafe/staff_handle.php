<?php
// Include database connection file
include 'db_connection.php';

// Handle form submission for registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM staff WHERE S_Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists'); window.location.href='staff_handle.php';</script>";
        $stmt->close();
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT * FROM staff WHERE S_Username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Username already exists'); window.location.href='staff_handle.php';</script>";
        } else {
            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO staff (S_Name, S_Email, S_Phoneno, S_Position, S_Username, S_Password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $fullname, $email, $phone, $position, $username, $hashed_password);

            // Execute the statement
            if ($stmt->execute()) {
                echo "<script>alert('Registration successful'); window.location.href='staff_handle.php';</script>";
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }

            // Close the statement
            $stmt->close();
        }
    }

    // Close the connection
    $conn->close();
}

// Handle form submission for updating staff
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("UPDATE staff SET S_Name = ?, S_Email = ?, S_Phoneno = ?, S_Position = ?, S_Username = ?, S_Password = ? WHERE S_Id = ?");
    $stmt->bind_param("ssssssi", $fullname, $email, $phone, $position, $username, $hashed_password, $id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Update successful'); window.location.href='staff_handle.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    // Close the statement
    $stmt->close();

    // Close the connection
    $conn->close();
}

// Handle staff deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Prepare and bind
    $stmt = $conn->prepare("DELETE FROM staff WHERE S_Id = ?");
    $stmt->bind_param("i", $id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Staff record deleted'); window.location.href='staff_handle.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    // Close the statement
    $stmt->close();

    // Close the connection
    $conn->close();
}

// Fetch staff records for display
$result = $conn->query("SELECT * FROM staff");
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
            <a class="ord" href="#" id="register-btn">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Register Staff    
                </button>
            </a>

            <a class="ord" href="logout.php">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Log Out
                </button>
            </a>
        </div>
    </header>
    <!-- Header End -->

    <!-- The Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Employee Registration</h2>
            <form action="staff_handle.php" method="POST">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="position">Position</label>
                    <input type="text" id="position" name="position" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="register" class="add-employee-btn">Add Employee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Staff Table -->
    <h2>Staff Management</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Position</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['S_Id']); ?></td>
                    <td><?php echo htmlspecialchars($row['S_Name']); ?></td>
                    <td><?php echo htmlspecialchars($row['S_Email']); ?></td>
                    <td><?php echo htmlspecialchars($row['S_Phoneno']); ?></td>
                    <td><?php echo htmlspecialchars($row['S_Position']); ?></td>
                    <td><?php echo htmlspecialchars($row['S_Username']); ?></td>
                    <td>
                        <a href="staff_handle.php?edit=<?php echo htmlspecialchars($row['S_Id']); ?>">Edit</a>
                        <a href="staff_handle.php?delete=<?php echo htmlspecialchars($row['S_Id']); ?>" onclick="return confirm('Are you sure you want to delete this staff member?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php
    // Handle staff update form display
    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $stmt = $conn->prepare("SELECT * FROM staff WHERE S_Id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
    ?>
        <!-- Update Staff Modal -->
        <div id="updateModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Update Employee</h2>
                <form action="staff_handle.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($staff['S_Id']); ?>">
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($staff['S_Name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($staff['S_Email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($staff['S_Phoneno']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="position">Position</label>
                        <input type="text" id="position" name="position" value="<?php echo htmlspecialchars($staff['S_Position']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($staff['S_Username']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password">
                        <small>Leave blank to keep current password</small>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="update" class="update-employee-btn">Update Employee</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            // Get the update modal
            var updateModal = document.getElementById("updateModal");

            // Get the <span> element that closes the modal
            var closeSpan = updateModal.getElementsByClassName("close")[0];

            // When the user clicks on <span> (x), close the modal
            closeSpan.onclick = function() {
                updateModal.style.display = "none";
            }

            // When the user clicks anywhere outside of the modal, close it
            window.onclick = function(event) {
                if (event.target == updateModal) {
                    updateModal.style.display = "none";
                }
            }

            // Display update modal if 'edit' query param is present
            <?php if (isset($_GET['edit'])): ?>
                updateModal.style.display = "block";
            <?php endif; ?>
        </script>
    <?php
    }
    ?>

    <script>
        // Get the modal
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var btn = document.getElementById("register-btn");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks the button, open the modal 
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>
