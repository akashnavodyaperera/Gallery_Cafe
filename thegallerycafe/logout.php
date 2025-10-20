<?php
session_start();
// Destroy the session and redirect to login page
session_destroy();

// Redirect to login page
header("Location: loginregister.php");
exit();
?>
