<?php
// Database connection
include('db_connection.php');

// Add Item
if (isset($_POST['add_item'])) {
    $category = $_POST['category'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    $target_dir = "C:/xampp/htdocs/thegallerycafe/images/";
    $target_file = $target_dir . basename($image);

    // Move the uploaded image to the directory
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO item (Item_Name, Item_Category, Item_Description, Item_Price, Item_Image) 
                VALUES ('$name', '$category', '$description', '$price', '$image')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Menu item added successfully');</script>";
        } else {
            echo "<script>alert('Error adding item: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Error uploading image');</script>";
    }
}

// Edit Item
if (isset($_POST['edit_item'])) {
    $itemId = $_POST['edit_id'];
    $category = $_POST['edit_category'];
    $name = $_POST['edit_name'];
    $description = $_POST['edit_description'];
    $price = $_POST['edit_price'];

    // Check if a new image is uploaded
    $image = $_FILES['edit_image']['name'];
    if ($image) {
        $target_file = $target_dir . basename($image);
        move_uploaded_file($_FILES['edit_image']['tmp_name'], $target_file);
        $sql = "UPDATE item SET Item_Category='$category', Item_Name='$name', Item_Description='$description', Item_Price='$price', Item_Image='$image' WHERE Item_Id='$itemId'";
    } else {
        $sql = "UPDATE item SET Item_Category='$category', Item_Name='$name', Item_Description='$description', Item_Price='$price' WHERE Item_Id='$itemId'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Menu item updated successfully');</script>";
    } else {
        echo "<script>alert('Error updating item: " . mysqli_error($conn) . "');</script>";
    }
}

// Delete Item
if (isset($_POST['delete_item'])) {
    $itemId = $_POST['delete_id'];
    $sql = "DELETE FROM item WHERE Item_Id='$itemId'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Menu item deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting item: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch all items
$sql = "SELECT * FROM item";
$result = mysqli_query($conn, $sql);
$items = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style/adminpanel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        /* Add your custom CSS styles here */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }

    </style>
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
            <a class="ord" href="#" id="add-item-btn">
                <button class="button">
                    <i class="fa fa-user" aria-hidden="true"></i> Add Item   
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

    <!-- Add Item Modal -->
    <div id="addItemModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <form action="menu_handle.php" method="post" enctype="multipart/form-data">
                <label>Category</label>
                <select name="category" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="MainCourses">Main Courses</option>
                    <option value="SideDishes">Side Dishes</option>
                    <option value="Soup">Soup</option>
                    <option value="Desserts">Desserts</option>
                    <option value="Beverages">Beverages</option>
                </select>

                <label>Name</label>
                <input type="text" name="name" required>

                <label>Description</label>
                <textarea name="description" required></textarea>

                <label>Price</label>
                <input type="text" name="price" required>

                <label>Image</label>
                <input type="file" name="image" required>

                <button type="submit" name="add_item">Add Menu Item</button>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div id="editItemModal" class="modal">
        <div class="modal-content">
            <span class="close-edit">&times;</span>
            <form action="menu_handle.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" id="edit_id">
                <label>Category</label>
                <select name="edit_category" id="edit_category" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="MainCourses">Main Courses</option>
                    <option value="SideDishes">Side Dishes</option>
                    <option value="Soup">Soup</option>
                    <option value="Desserts">Desserts</option>
                    <option value="Beverages">Beverages</option>
                </select>

                <label>Name</label>
                <input type="text" name="edit_name" id="edit_name" required>

                <label>Description</label>
                <textarea name="edit_description" id="edit_description" required></textarea>

                <label>Price</label>
                <input type="text" name="edit_price" id="edit_price" required>

                <label>Image</label>
                <input type="file" name="edit_image">

                <button type="submit" name="edit_item">Update Menu Item</button>
            </form>
        </div>
    </div>

    <!-- Item Table -->
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['Item_Category']); ?></td>
                <td><?php echo htmlspecialchars($item['Item_Name']); ?></td>
                <td><?php echo htmlspecialchars($item['Item_Description']); ?></td>
                <td><?php echo htmlspecialchars($item['Item_Price']); ?></td>
                <td><img src="images/<?php echo htmlspecialchars($item['Item_Image']); ?>" alt="Item Image" style="width:50px;height:50px;"></td>
                <td>
                    <button class="edit-btn" data-id="<?php echo $item['Item_Id']; ?>">Edit</button>
                    <form style="display:inline;" method="post" action="menu_handle.php">
                        <input type="hidden" name="delete_id" value="<?php echo $item['Item_Id']; ?>">
                        <button type="submit" name="delete_item" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        // Get modal elements
        var addItemModal = document.getElementById("addItemModal");
        var editItemModal = document.getElementById("editItemModal");
        var closeAdd = document.getElementsByClassName("close")[0];
        var closeEdit = document.getElementsByClassName("close-edit")[0];

        // Show add item modal
        document.getElementById("add-item-btn").onclick = function() {
            addItemModal.style.display = "block";
        }

        // Close modals
        closeAdd.onclick = function() {
            addItemModal.style.display = "none";
        }
        closeEdit.onclick = function() {
            editItemModal.style.display = "none";
        }

        // Edit item button click
        document.querySelectorAll(".edit-btn").forEach(button => {
            button.onclick = function() {
                var row = button.closest("tr");
                document.getElementById("edit_id").value = button.getAttribute("data-id");
                document.getElementById("edit_category").value = row.cells[0].innerText;
                document.getElementById("edit_name").value = row.cells[1].innerText;
                document.getElementById("edit_description").value = row.cells[2].innerText;
                document.getElementById("edit_price").value = row.cells[3].innerText;
                editItemModal.style.display = "block";
            }
        });

        // Close modal on outside click
        window.onclick = function(event) {
            if (event.target === addItemModal) {
                addItemModal.style.display = "none";
            }
            if (event.target === editItemModal) {
                editItemModal.style.display = "none";
            }
        }
    </script>
</body>
</html>
