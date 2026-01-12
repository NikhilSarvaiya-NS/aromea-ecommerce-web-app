<?php

session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
// edit-banner.php
include("../db/connection.php");

if (!isset($_GET['id'])) {
    header("Location: all-banners.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM home_banners WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$banner = $res->fetch_assoc();

if (!$banner) {
    die("Banner not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Banner</title>
  <?php include("inc/style.php"); ?>
  <style>
    .banner-form-container {
        max-width: 700px;
        margin: 20px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .form-group {
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }
    input[type="text"], textarea, input[type="file"] {
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .submit-btn {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 15px;
        width: 100%;
    }
    .submit-btn:hover { background: #0056b3; }
    .upload-box {
        width: 100%;
        height: 180px;
        border: 2px dashed #ccc;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        background-color: #f9f9f9;
        transition: border-color 0.3s;
    }
    .upload-box:hover { border-color: #666; }
    .image-preview {
        max-width: 100%;
        max-height: 100%;
        display: block;
        border-radius: 8px;
        object-fit: cover;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include("inc/pre_loader.php"); ?>
  <?php include("inc/navbar.php"); ?>
  <?php include("inc/sidebar.php"); ?>

  <div class="content-wrapper">
    <?php  ?>

    <div class="banner-form-container">
        <h2 align="center">Edit Banner</h2>
        <br>
        <form action="edit-banner-process.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int)$banner['id'] ?>">

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required value="<?= htmlspecialchars($banner['title']) ?>">
            </div>

            <div class="form-group">
                <label for="subtitle">Subtitle *</label>
                <input type="text" id="subtitle" name="subtitle" required value="<?= htmlspecialchars($banner['subtitle']) ?>">
            </div>

            <div class="form-group">
                <label>Banner Image *</label>
                <div class="upload-box">
                    <input type="file" name="image" accept="image/*" onchange="previewImage(event, 'imgPreview')">
                    <img id="imgPreview" src="../uploads/banners/<?= $banner['image'] ?>" class="image-preview">
                </div>
            </div>

            <button type="submit" class="submit-btn">Update Banner</button>
        </form>
    </div>
  </div>

  <?php include("inc/footer.php"); ?>
  <?php include("inc/script.php"); ?>
</div>

<script>
function previewImage(event, previewId) {
    const reader = new FileReader();
    reader.onload = function() {
        const imgElement = document.getElementById(previewId);
        imgElement.src = reader.result;
        imgElement.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
</html>
