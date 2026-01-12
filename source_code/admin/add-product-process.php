<?php

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

include("../db/connection.php"); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Basic Info
    $p_name = trim($_POST['p_name']);
    $p_price = floatval($_POST['p_price']);
    $p_cat_id = intval($_POST['p_cat_id']);
    $p_brand = trim($_POST['p_brand']);
    $season = trim($_POST['p_season']);
    $p_gender = trim($_POST['p_gender']);
    $p_volume_ml = intval($_POST['p_volume_ml']);

    // Descriptions
    $p_description = trim($_POST['p_description']);
    $p_long_description = trim($_POST['p_long_description']);

    // Additional Info 
    $p_fragrance_family = trim($_POST['p_fragrance_family']);
    $p_top_notes = trim($_POST['p_top_notes']);
    $p_middle_notes = trim($_POST['p_middle_notes']);
    $p_base_notes = trim($_POST['p_base_notes']);
    $p_longevity = trim($_POST['p_longevity']);
    $p_sillage = trim($_POST['p_sillage']);


$upload_dir = '../uploads/products/';
$p_img1 = $p_img2 = $p_img3 = null;

// Function to resize and save image
function resizeAndSave($file, $path, $width = 669, $height = 669) {
    list($origWidth, $origHeight, $type) = getimagesize($file);
    
    // Create new blank image
    $dst = imagecreatetruecolor($width, $height);

    // Load original image
    switch ($type) {
        case IMAGETYPE_JPEG: $src = imagecreatefromjpeg($file); break;
        case IMAGETYPE_PNG: $src = imagecreatefrompng($file); break;
        case IMAGETYPE_GIF: $src = imagecreatefromgif($file); break;
        default: return false;
    }

    // Resize and crop to fit exactly
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);

    // Save to path
    switch ($type) {
        case IMAGETYPE_JPEG: imagejpeg($dst, $path, 90); break;
        case IMAGETYPE_PNG: imagepng($dst, $path); break;
        case IMAGETYPE_GIF: imagegif($dst, $path); break;
    }

    imagedestroy($dst);
    imagedestroy($src);
    return true;
}

// Main Image (Required)
if (!empty($_FILES['p_img1']['name'])) {
    $p_img1 = time() . '_1_' . basename($_FILES['p_img1']['name']);
    resizeAndSave($_FILES['p_img1']['tmp_name'], $upload_dir . $p_img1);
}

// Second Image (Optional)
if (!empty($_FILES['p_img2']['name'])) {
    $p_img2 = time() . '_2_' . basename($_FILES['p_img2']['name']);
    resizeAndSave($_FILES['p_img2']['tmp_name'], $upload_dir . $p_img2);
}

// Third Image (Optional)
if (!empty($_FILES['p_img3']['name'])) {
    $p_img3 = time() . '_3_' . basename($_FILES['p_img3']['name']);
    resizeAndSave($_FILES['p_img3']['tmp_name'], $upload_dir . $p_img3);
}


    // Insert Query

    $time = time();

    $sql = "INSERT INTO products 
        (p_name, p_price, p_cat_id, p_brand , season , p_gender, p_volume_ml, 
        p_description, p_long_description, 
        p_fragrance_family, p_top_notes, p_middle_notes, p_base_notes, p_longevity, p_sillage, 
        p_img1, p_img2, p_img3, p_time) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, $time)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sdisssssssssssssss", 
        $p_name, $p_price, $p_cat_id, $p_brand,$season, $p_gender, $p_volume_ml,
        $p_description, $p_long_description, 
        $p_fragrance_family, $p_top_notes, $p_middle_notes, $p_base_notes, $p_longevity, $p_sillage,
        $p_img1, $p_img2, $p_img3
    );

    if ($stmt->execute()) {
              echo "<script>alert('Product added successfully!'); window.location='all-products.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    
}
?>
