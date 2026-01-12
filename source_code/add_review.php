<?php
include("db/connection.php"); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get all form data safely
    $product_id = intval($_POST['product_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $rating = intval($_POST['rating']);
    $review = trim($_POST['review']);

    // Basic validation
    if (empty($name) || empty($email) || empty($review) || $rating < 1 || $rating > 5) {
        echo "<script>alert('Please fill all required fields and select a valid rating.'); history.back();</script>";
        exit();
    }

    // Insert into DB (Prepared Statement)
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, name, email, rating, review, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("issis", $product_id, $name, $email, $rating, $review);

    if ($stmt->execute()) {
        echo "<script>alert('Thank you for your review!'); history.back();</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again later.'); history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>
