
<?php
session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

include("../db/connection.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM users WHERE u_id=$id");
    header("Location: all-site-users.php");
    exit;
} else {
    header("Location: all-site-users.php");
    exit;
}
