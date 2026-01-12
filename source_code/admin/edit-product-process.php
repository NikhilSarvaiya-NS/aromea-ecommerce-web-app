<?php
session_start();
include("../db/connection.php");

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }


// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}

// Get product ID
if (!isset($_POST['id']) || empty($_POST['id'])) {
    die("Product ID is required");
}

$id = intval($_POST['id']);

// Sanitize input
$p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
$p_price = floatval($_POST['p_price']);
$p_cat_id = intval($_POST['p_cat_id']);
$p_brand = mysqli_real_escape_string($conn, $_POST['p_brand']);
$season = mysqli_real_escape_string($conn, $_POST['p_season']);
$p_gender = mysqli_real_escape_string($conn, $_POST['p_gender']);
$p_volume_ml = intval($_POST['p_volume_ml']);
$p_description = mysqli_real_escape_string($conn, $_POST['p_description']);
$p_long_description = mysqli_real_escape_string($conn, $_POST['p_long_description']);
$p_fragrance_family = mysqli_real_escape_string($conn, $_POST['p_fragrance_family']);
$p_top_notes = mysqli_real_escape_string($conn, $_POST['p_top_notes']);
$p_middle_notes = mysqli_real_escape_string($conn, $_POST['p_middle_notes']);
$p_base_notes = mysqli_real_escape_string($conn, $_POST['p_base_notes']);
$p_longevity = mysqli_real_escape_string($conn, $_POST['p_longevity']);
$p_sillage = mysqli_real_escape_string($conn, $_POST['p_sillage']);

// Fetch current images to keep if not updated
$query = "SELECT p_img1, p_img2, p_img3 FROM products WHERE p_id = $id";
$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Product not found");
}
$currentImages = mysqli_fetch_assoc($result);

// Handle image uploads
$uploadDir = "../uploads/products/";
$images = ['p_img1','p_img2','p_img3'];

foreach($images as $img){
    if(isset($_FILES[$img]) && $_FILES[$img]['error'] === 0){
        $ext = pathinfo($_FILES[$img]['name'], PATHINFO_EXTENSION);
        $newFileName = $img . "_" . time() . "." . $ext;
        move_uploaded_file($_FILES[$img]['tmp_name'], $uploadDir . $newFileName);
        $$img = $newFileName; // dynamic variable to hold new file name
    } else {
        $$img = $currentImages[$img]; // keep old image
    }
}

// Update query
$updateQuery = "UPDATE products SET 
    p_name='$p_name',
    p_price='$p_price',
    p_cat_id='$p_cat_id',
    p_brand='$p_brand',
    season='$season',
    p_gender='$p_gender',
    p_volume_ml='$p_volume_ml',
    p_description='$p_description',
    p_long_description='$p_long_description',
    p_fragrance_family='$p_fragrance_family',
    p_top_notes='$p_top_notes',
    p_middle_notes='$p_middle_notes',
    p_base_notes='$p_base_notes',
    p_longevity='$p_longevity',
    p_sillage='$p_sillage',
    p_img1='$p_img1',
    p_img2='$p_img2',
    p_img3='$p_img3'
    WHERE p_id=$id";

if(mysqli_query($conn, $updateQuery)){
    $_SESSION['success'] = "Product updated successfully!";
    header("Location: all-products.php");
    exit;
} else {
    die("Error updating product: " . mysqli_error($conn));
}
?>
