<?php

session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
    
include("../db/connection.php"); // your database connection

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // delete the order
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);

    // optionally also delete items from order_items
    $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt->execute([$id]);
}

// redirect back to orders list
header("Location: orders.php");
exit;
