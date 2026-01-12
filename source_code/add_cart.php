<?php
session_start();
include("db/connection.php"); 

// Check if user is logged in
if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit();
}


$user_id = $_SESSION['user']['id'];

// Get product ID and quantity from request
if (isset($_POST['pid']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['pid']);
    $quantity = intval($_POST['quantity']);

    // Check if product already exists in user's cart
    $check_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check_cart->bind_param("ii", $user_id, $product_id);
    $check_cart->execute();
    $result = $check_cart->get_result();

    if ($result->num_rows > 0) {
        // Product exists → Update quantity
        $update_cart = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $update_cart->bind_param("iii", $quantity, $user_id, $product_id);
        $update_cart->execute();
    } else {
        // Product doesn't exist → Insert new
        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert_cart->bind_param("iii", $user_id, $product_id, $quantity);
        $insert_cart->execute();
    }

    // Redirect to cart page
    header("Location: cart.php");
    exit();
} else {
    header("Location: cart.php");
}
?>
