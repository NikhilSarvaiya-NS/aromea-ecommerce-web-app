<?php
// edit-category-process.php
include("../db/connection.php");

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: all-categories.php");
    exit;
}

$cat_id = isset($_POST['cat_id']) ? intval($_POST['cat_id']) : 0;
$cat_name = isset($_POST['cat_name']) ? trim($_POST['cat_name']) : '';
$cat_description = isset($_POST['cat_description']) ? trim($_POST['cat_description']) : '';
$cat_status = isset($_POST['cat_status']) ? intval($_POST['cat_status']) : 0;

if ($cat_id <= 0 || $cat_name === '') {
    header("Location: edit-category.php?id={$cat_id}&error=Invalid+input");
    exit;
}

$stmt = $conn->prepare("UPDATE categories SET cat_name = ?, cat_description = ?, cat_status = ? WHERE cat_id = ?");
$stmt->bind_param("ssii", $cat_name, $cat_description, $cat_status, $cat_id);

if ($stmt->execute()) {
    header("Location: all-categories.php?msg=Category+updated+successfully");
    exit;
} else {
    echo "Error updating category: " . htmlspecialchars($conn->error);
}
?>
