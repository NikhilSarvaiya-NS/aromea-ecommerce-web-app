<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to home page or login page
header("Location: index.php"); // Change to your home page if needed
exit();
?>
