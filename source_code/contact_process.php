<?php
include("db/connection.php"); // DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $email    = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $msg      = mysqli_real_escape_string($conn, $_POST['msg'] ?? '');

    // Simple validation
    if (empty($username) || empty($email) || empty($msg)) {
        header("Location: contact.php?error=Please fill all fields");
        exit;
    }

    // Insert into DB
    $sql = "INSERT INTO contact_messages (username, email, message) VALUES ('$username', '$email', '$msg')";
    if (mysqli_query($conn, $sql)) {
        header("Location: contact.php?msg=Message sent successfully!");
        exit;
    } else {
        header("Location: contact.php?error=Something went wrong, try again.");
        exit;
    }
} else {
    header("Location: contact.php");
    exit;
}
