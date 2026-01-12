
<?php
session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

include("../db/connection.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM newsletter_subscribers WHERE id=$id");
    header("Location: all-subscribers.php?msg=Subscriber deleted successfully");
    exit;
} else {
    header("Location: all-subscribers.php?error=Invalid request");
    exit;
}
