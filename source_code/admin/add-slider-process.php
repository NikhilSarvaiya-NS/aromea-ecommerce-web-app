<?php
include("../db/connection.php");

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['slider_title']);
    $subtitle = trim($_POST['slider_caption'] ?? '');
    $animation_title = $_POST['animation_title'] ?? 'fadeInDown';
    $animation_subtitle = $_POST['animation_subtitle'] ?? 'fadeInUp';
    $animation_button = $_POST['animation_button'] ?? 'zoomIn';
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = (int)($_POST['status'] ?? 1);

    // Validate required fields
    if (empty($title) || !isset($_FILES['slider_img']) || $_FILES['slider_img']['error'] != 0) {
        header("Location: add-slider.php");
        exit;
    }

    // Handle image upload
    $imgFile = $_FILES['slider_img'];
    $imgName = time() . '_' . basename($imgFile['name']);
    $imgTmp = $imgFile['tmp_name'];
    $uploadDir = '../uploads/sliders/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $targetFile = $uploadDir . $imgName;

    if (move_uploaded_file($imgTmp, $targetFile)) {
        // Insert into DB
        $stmt = $conn->prepare("INSERT INTO sliders 
            (title, subtitle, button_text, button_url, image, animation_title, animation_subtitle, animation_button, sort_order, status)
            VALUES (?, ?, 'Shop Now', 'product.php', ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssii",
            $title,
            $subtitle,
            $imgName,
            $animation_title,
            $animation_subtitle,
            $animation_button,
            $sort_order,
            $status
        );

        if ($stmt->execute()) {
            // Success → go to all-sliders
            header("Location: all-sliders.php");
        } else {
            // DB error → back to add-slider
            header("Location: add-slider.php");
        }

        $stmt->close();
    } else {
        // Image upload failed
        header("Location: add-slider.php");
    }

} else {
    // Invalid request
    header("Location: add-slider.php");
}

$conn->close();
