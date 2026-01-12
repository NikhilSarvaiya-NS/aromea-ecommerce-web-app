<?php
include("db/connection.php");

if (!empty($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM newsletter_subscribers WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        // Already subscribed
        echo "<script>alert('This email is already subscribed.'); window.history.back();</script>";
        exit;
    }

    // Insert new subscriber
    $insert = mysqli_query($conn, "INSERT INTO newsletter_subscribers (email) VALUES('$email')");
    if ($insert) {
        echo "<script>alert('Thank you for subscribing!'); window.history.back();</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.'); window.history.back();</script>";
    }
}
?>
