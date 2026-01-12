<?php


  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
include("../db/connection.php");

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id     = intval($_GET['id']);
    $status = intval($_GET['status']);

    // Toggle status: if 1 then 0 else 1
    $newStatus = ($status == 1) ? 0 : 1;

    // Update in categories table
    $stmt = $conn->prepare("UPDATE categories SET cat_status = ? WHERE cat_id = ?");
    $stmt->bind_param("ii", $newStatus, $id);

    if ($stmt->execute()) {
        header("Location: all-categories.php"); // redirect back to your category list page
        exit();
    } else {
        echo "Error updating status.";
    }
} else {
    echo "Invalid request.";
}
?>
