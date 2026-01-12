<?php
include("../db/connection.php");

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }


// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['slider_id'])) {

    $slider_id = (int)$_POST['slider_id'];
    $title = mysqli_real_escape_string($conn, $_POST['slider_title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['slider_caption'] ?? '');
    $animation_title = $_POST['animation_title'] ?? 'fadeInDown';
    $animation_subtitle = $_POST['animation_subtitle'] ?? 'fadeInUp';
    $animation_button = $_POST['animation_button'] ?? 'zoomIn';
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

    // Get current slider data
    $sql = "SELECT image FROM sliders WHERE id = $slider_id LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if (!$res || mysqli_num_rows($res) == 0) {
        header("Location: all-sliders.php");
        exit;
    }
    $slider = mysqli_fetch_assoc($res);
    $current_image = $slider['image'];

    // Handle new image upload if exists
    if (!empty($_FILES['slider_img']['name'])) {
        $img_name = time() . '_' . basename($_FILES['slider_img']['name']);
        $img_tmp = $_FILES['slider_img']['tmp_name'];
        $img_path = "../uploads/sliders/" . $img_name;

        if (move_uploaded_file($img_tmp, $img_path)) {
            // Delete old image
            if (!empty($current_image) && file_exists("../uploads/sliders/".$current_image)) {
                unlink("../uploads/sliders/".$current_image);
            }
            $current_image = $img_name;
        }
    }

    // Update query
    $update_sql = "UPDATE sliders SET
        title = '$title',
        subtitle = '$subtitle',
        image = '$current_image',
        animation_title = '$animation_title',
        animation_subtitle = '$animation_subtitle',
        animation_button = '$animation_button',
        sort_order = $sort_order,
        status = $status
        WHERE id = $slider_id
        LIMIT 1";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: all-sliders.php");
        exit;
    } else {
        header("Location: edit-slider.php?id=$slider_id");
        exit;
    }
} else {
    header("Location: all-sliders.php");
    exit;
}
?>
