<?php
session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

include("../db/connection.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // secure conversion to integer

    // Count total sliders
    $countRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sliders");
    $countRow = mysqli_fetch_assoc($countRes);
    
    if ($countRow['total'] <= 1) {
        // Prevent deletion if only one slider left
        header("Location: all-sliders.php"); // silently redirect
        exit();
    }

    // Fetch slider to delete its image
    $stmt = $conn->prepare("SELECT image FROM sliders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $slider = $result->fetch_assoc();

    if ($slider) {
        // Delete image from folder
        if (!empty($slider['image']) && file_exists("../uploads/sliders/".$slider['image'])) {
            unlink("../uploads/sliders/".$slider['image']);
        }

        // Delete slider from DB
        $stmt = $conn->prepare("DELETE FROM sliders WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Redirect silently back to all-sliders page
header("Location: all-sliders.php");
exit();
?>
