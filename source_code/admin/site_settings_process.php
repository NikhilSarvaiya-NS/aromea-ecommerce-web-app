<?php
include("../db/connection.php");


  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

// make sure form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // collect data
    $id        = intval($_POST['id']);
    $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    $facebook  = mysqli_real_escape_string($conn, $_POST['facebook']);
    $instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
    $twitter   = mysqli_real_escape_string($conn, $_POST['twitter']);

    // handle logo upload if any
    $logo_name = "";
    if (!empty($_FILES['logo']['name'])) {
        $uploadDir = "../uploads/logo/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName  = time() . "_" . basename($_FILES['logo']['name']);
        $target    = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
            $logo_name = $fileName;

            // optional: delete old logo
            $oldRes = mysqli_query($conn, "SELECT logo FROM site_settings WHERE id=$id");
            if ($oldRow = mysqli_fetch_assoc($oldRes)) {
                if (!empty($oldRow['logo']) && file_exists($uploadDir . $oldRow['logo'])) {
                    unlink($uploadDir . $oldRow['logo']);
                }
            }
        }
    }

    // build query
    if ($logo_name !== "") {
        // with new logo
        $sql = "UPDATE site_settings SET 
                    site_name='$site_name',
                    email='$email',
                    phone='$phone',
                    address='$address',
                    facebook='$facebook',
                    instagram='$instagram',
                    twitter='$twitter',
                    logo='$logo_name'
                WHERE id=$id";
    } else {
        // no new logo
        $sql = "UPDATE site_settings SET 
                    site_name='$site_name',
                    email='$email',
                    phone='$phone',
                    address='$address',
                    facebook='$facebook',
                    instagram='$instagram',
                    twitter='$twitter'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        // redirect back with success message
        header("Location: site_settings.php?msg=success");
        exit();
    } else {
        header("Location: site_settings.php");
    }
} else {
    header("Location: site_settings.php");
    exit();
}
?>
