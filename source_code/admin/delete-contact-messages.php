<?php

session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
// delete-contact-msg.php
include("../db/connection.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Delete the message
    $sql = "DELETE FROM contact_messages WHERE id = $id LIMIT 1";
    if (mysqli_query($conn, $sql)) {
    
        header("Location: all-contact-messages.php?msg=Message deleted successfully.");
        exit;
    } else {
    
        header("Location: all-contact-messages.php?error=Error deleting message: " . mysqli_error($conn));
        exit;
    }
} else {
    
    header("Location: all-contact-messages.php?error=Invalid request!");
    exit;
}
?>
