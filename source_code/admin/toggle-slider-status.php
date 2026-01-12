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

    // Toggle status: 1 -> 0, 0 -> 1
    $newStatus = ($status == 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE sliders SET status = ? WHERE id = ?");
    $stmt->bind_param("ii", $newStatus, $id);

    if ($stmt->execute()) {
        header("Location: all-sliders.php");
        exit();
    } else {
        // Redirect silently on failure
        header("Location: all-sliders.php");
        exit();
    }
} else {
    header("Location: all-sliders.php");
    exit();
}
?>
