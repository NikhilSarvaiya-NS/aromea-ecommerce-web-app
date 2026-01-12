<?php
include("../db/connection.php");


  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = intval($_GET['status']);


    $newStatus = ($status == 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE products SET p_status = ? WHERE p_id = ?");
    $stmt->bind_param("ii", $newStatus, $id);

    if ($stmt->execute()) {
        header("Location: all-products.php"); 
        exit();
    } else {
        echo "Error updating status.";
    }
}
?>
