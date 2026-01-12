<?php
include("../db/connection.php");

session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // secure conversion to integer

    // Check if category exists (optional)
    $stmt = $conn->prepare("SELECT cat_id FROM categories WHERE cat_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();

    if ($category) {
        // Delete category from DB
        $stmt = $conn->prepare("DELETE FROM categories WHERE cat_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: all-categories.php?msg=Category Deleted Successfully");
            exit();
        } else {
            echo "Error deleting category!";
        }
    } else {
        echo "Category not found!";
    }
} else {
    echo "Invalid request!";
}
?>
