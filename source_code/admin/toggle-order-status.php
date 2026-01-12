<?php

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

include("../db/connection.php");
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id = (int)$_POST['id'];
    $status = $_POST['status']; // validate it first
    $allowed = ['pending','completed','cancelled','failed'];
    if(!in_array($status,$allowed)){
        header("Location: orders.php?error=Invalid status");
        exit;
    }
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id);
    $stmt->execute();
    header("Location: orders.php?msg=Status updated");
    exit;
} else {
    header("Location: orders.php");
}
?>
