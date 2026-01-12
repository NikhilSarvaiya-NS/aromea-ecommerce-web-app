<?php

session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
    
// edit-banner-process.php
include("../db/connection.php");

// Check POST data
if (!isset($_POST['id'], $_POST['title'])) {
    header("Location: all-banners.php?error=Invalid request");
    exit;
}

$id = intval($_POST['id']);
$title = trim($_POST['title']);
$subtitle = trim($_POST['subtitle']);

// Get existing banner data
$stmt = $conn->prepare("SELECT image FROM home_banners WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$banner = $res->fetch_assoc();

if (!$banner) {
    header("Location: all-banners.php?error=Banner not found");
    exit;
}

$image_name = $banner['image']; // existing image

// Handle file upload if new image is provided
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $upload_dir = "../uploads/banners/";
    $file_tmp  = $_FILES['image']['tmp_name'];
    $file_name = time() . "_" . basename($_FILES['image']['name']);
    $file_path = $upload_dir . $file_name;

    // Check file type
    $allowed_types = ['jpg','jpeg','png','gif','webp'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_types)) {
        header("Location: edit-banner.php?id=$id&error=Invalid image type");
        exit;
    }

    // Move uploaded file
    if (move_uploaded_file($file_tmp, $file_path)) {
        // Delete old image
        if (!empty($image_name) && file_exists($upload_dir . $image_name)) {
            unlink($upload_dir . $image_name);
        }
        $image_name = $file_name;
    } else {
        header("Location: edit-banner.php?id=$id&error=Failed to upload image");
        exit;
    }
}

// Update banner in database
$update_stmt = $conn->prepare("UPDATE home_banners SET title = ?, subtitle = ?, image = ? WHERE id = ?");
$update_stmt->bind_param("sssi", $title, $subtitle, $image_name, $id);

if ($update_stmt->execute()) {
    header("Location: all-banners.php");
} else {
    header("Location: edit-banner.php");
}
?>
