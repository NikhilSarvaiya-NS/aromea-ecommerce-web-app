<?php
session_start();
include ("db/connection.php"); // your DB connection file

if (isset($_GET['cart_id'])) {
    $cart_id = intval($_GET['cart_id']); // Security: convert to integer

    // Delete the item from the cart table
    $deleteQuery = "DELETE FROM cart WHERE id = $cart_id";
    if ($conn->query($deleteQuery)) {
        // Success - Redirect back to the cart page
        header("Location: cart.php");
        exit();
    } else {
        echo "Error removing item: " . $conn->error;
    }
} else {
    // No cart_id found
    header("Location: cart.php");
    exit();
}
