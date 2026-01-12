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

    // Fetch product to delete images
    $stmt = $conn->prepare("SELECT p_img1, p_img2, p_img3 FROM products WHERE p_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        // Delete images from folder
        if (!empty($product['p_img1']) && file_exists("../uploads/products/".$product['p_img1'])) {
            unlink("../uploads/products/".$product['p_img1']);
        }
        if (!empty($product['p_img2']) && file_exists("../uploads/products/".$product['p_img2'])) {
            unlink("../uploads/products/".$product['p_img2']);
        }
        if (!empty($product['p_img3']) && file_exists("../uploads/products/".$product['p_img3'])) {
            unlink("../uploads/products/".$product['p_img3']);
        }

        // Delete product from DB
        $stmt = $conn->prepare("DELETE FROM products WHERE p_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: all-products.php?msg=Product Deleted Successfully");
            exit();
        } else {
            echo "Error deleting product!";
        }
    } else {
        echo "Product not found!";
    }
} else {
    echo "Invalid request!";
}
?>
