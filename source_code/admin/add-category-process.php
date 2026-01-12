<?php

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
    

include("../db/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat_name = trim($_POST['cat_name']);
    $cat_description = trim($_POST['cat_description']);
    $cat_status = intval($_POST['cat_status']);
    $cat_time = date('Y-m-d H:i:s'); // or time()

    $stmt = $conn->prepare("INSERT INTO categories (cat_name, cat_description, cat_status, cat_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $cat_name, $cat_description, $cat_status, $cat_time);

    if ($stmt->execute()) {
        header("Location: all-categories.php?msg=Category added successfully");
        exit();
    } else {
        echo "Error adding category: " . $conn->error;
    }
} else {
    header("Location: add-categories.php");
    exit();
}
?>
