<?php
// edit-category.php
include("../db/connection.php");

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }


if (!isset($_GET['id'])) {
    header("Location: all-category.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM categories WHERE cat_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$category = $res->fetch_assoc();
if (!$category) {
    header("Location: all-category.php?msg=Category+not+found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Category</title>
  <?php include("inc/style.php"); ?>
  <style>
    .category-form-container {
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
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php include("inc/pre_loader.php"); ?>
  <?php include("inc/navbar.php"); ?>
  <?php include("inc/sidebar.php"); ?>

  <div class="content-wrapper">
    <?php  ?>

    <div class="category-form-container">
        <h2 align="center">Edit Category</h2>
        <br>
        <form action="edit-category-process.php" method="post">
            <input type="hidden" name="cat_id" value="<?= (int)$category['cat_id'] ?>">

            <div class="form-group">
                <label for="cat_name">Category Name *</label>
                <input type="text" id="cat_name" name="cat_name" required
                       value="<?= htmlspecialchars($category['cat_name']) ?>">
            </div>

            <div class="form-group">
                <label for="cat_description">Description</label>
                <textarea id="cat_description" name="cat_description" rows="4"><?= htmlspecialchars($category['cat_description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="cat_status">Status *</label>
                <select id="cat_status" name="cat_status" required>
                    <option value="1" <?= $category['cat_status'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $category['cat_status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Update Category</button>
        </form>
    </div>
  </div>

  <?php include("inc/footer.php"); ?>
  <?php include("inc/script.php"); ?>
</div>
</body>
</html>
