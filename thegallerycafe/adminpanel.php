<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/adminpanel.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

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


    <section class="button-container">
        <a href="customer_handle.php" class="button-section">Customer Handling</a>
        <a href="staff_handle.php" class="button-section">Staff Handling</a>
        <a href="menu_handle.php" class="button-section">Item Handling</a>
        <a href="preorder_show.php" class="button-section">Pre Orders Handling</a>
        <a href="order_show.php" class="button-section">Orders Handling</a>
        <a href="reservation_handle.php" class="button-section">Reservation Handling</a>
        <a href="carpark_handle.php" class="button-section">Car Parking</a>
        <a href="event_handle.php" class="button-section">Event Handling</a>
        <a href="promotion_handle.php" class="button-section">Promotion Handling</a>
        <a href="contactus_handle.php" class="button-section">Contact Us Handling</a>
    </section>

</body>
</html>