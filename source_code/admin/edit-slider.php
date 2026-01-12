
<?php
include("../db/connection.php");

  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }


// Get slider ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: all-sliders.php");
    exit;
}

$slider_id = (int)$_GET['id'];

// Fetch slider data
$sql = "SELECT * FROM sliders WHERE id = $slider_id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: all-sliders.php");
    exit;
}

$slider = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Edit Slider</title>

  <!-- styles -->
  <?php include("inc/style.php"); ?>
  <style>
    .product-form-container {
        max-width: 800px;
        margin: 20px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .form-group {
        display: flex;
        flex-direction: column;
        margin-bottom: 15px;
    }
    .submit-btn {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
    }
    .submit-btn:hover {
        background: #0056b3;
    }
    .upload-box {
        width: 100%;
        height: 180px;
        border: 2px dashed #ccc;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        background-color: #f9f9f9;
        transition: border-color 0.3s;
    }
    .upload-box:hover {
        border-color: #666;
    }
    .image-preview {
        max-width: 100%;
        max-height: 100%;
        display: block;
        border-radius: 8px;
        object-fit: cover;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <?php include("inc/pre_loader.php"); ?>
  <?php include("inc/navbar.php"); ?>
  <?php include("inc/sidebar.php"); ?>

  <div class="content-wrapper">
    <?php  ?>

    <div class="product-form-container">
      <h2 align="center">Edit Slider</h2>
      <form action="edit-slider-process.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="slider_id" value="<?php echo $slider['id']; ?>">

        <!-- Required Fields -->
        <div class="form-group">
          <label for="slider_title">Slider Title *</label>
          <input type="text" id="slider_title" name="slider_title" required value="<?php echo htmlspecialchars($slider['title']); ?>">
        </div>

        <div class="form-group">
          <label for="slider_caption">Slider Caption</label>
          <input type="text" id="slider_caption" name="slider_caption" value="<?php echo htmlspecialchars($slider['subtitle']); ?>">
        </div>

        <div class="form-group">
          <label>Slider Image <?php echo !empty($slider['image']) ? '(keep existing if not changing)' : '*'; ?></label>
          <div class="upload-box">
            <input type="file" name="slider_img" accept="image/*" onchange="previewImage(event,'imgPreview')">
            <img id="imgPreview" class="image-preview" src="<?php echo !empty($slider['image']) ? '../uploads/sliders/'.$slider['image'] : ''; ?>">
          </div>
        </div>

        <!-- Optional Fields -->
        <div class="form-group">
          <label for="animation_title">Animation Title</label>
          <select id="animation_title" name="animation_title">
            <option value="fadeIn" <?php if($slider['animation_title']=='fadeIn') echo 'selected'; ?>>fadeIn</option>
            <option value="fadeInUp" <?php if($slider['animation_title']=='fadeInUp') echo 'selected'; ?>>fadeInUp</option>
            <option value="fadeInLeft" <?php if($slider['animation_title']=='fadeInLeft') echo 'selected'; ?>>fadeInLeft</option>
            <option value="fadeInRight" <?php if($slider['animation_title']=='fadeInRight') echo 'selected'; ?>>fadeInRight</option>

            <option value="zoomIn" <?php if($slider['animation_title']=='zoomIn') echo 'selected'; ?>>zoomIn</option>
            <option value="zoomInUp" <?php if($slider['animation_title']=='zoomInUp') echo 'selected'; ?>>zoomInUp</option>
            <option value="zoomInLeft" <?php if($slider['animation_title']=='zoomInLeft') echo 'selected'; ?>>zoomInLeft</option>
            <option value="zoomInRight" <?php if($slider['animation_title']=='zoomInRight') echo 'selected'; ?>>zoomInRight</option>

            <option value="slideInUp" <?php if($slider['animation_title']=='slideInUp') echo 'selected'; ?>>slideInUp</option>
            <option value="slideInLeft" <?php if($slider['animation_title']=='slideInLeft') echo 'selected'; ?>>slideInLeft</option>
            <option value="slideInRight" <?php if($slider['animation_title']=='slideInRight') echo 'selected'; ?>>slideInRight</option>
            <option value="slideInDown" <?php if($slider['animation_title']=='slideInDown') echo 'selected'; ?>>slideInDown</option>

            <option value="bounceIn" <?php if($slider['animation_title']=='bounceIn') echo 'selected'; ?>>bounceIn</option>
            <option value="bounceInUp" <?php if($slider['animation_title']=='bounceInUp') echo 'selected'; ?>>bounceInUp</option>
            <option value="bounceInLeft" <?php if($slider['animation_title']=='bounceInLeft') echo 'selected'; ?>>bounceInLeft</option>
            <option value="bounceInRight" <?php if($slider['animation_title']=='bounceInRight') echo 'selected'; ?>>bounceInRight</option>

            <option value="flipInX" <?php if($slider['animation_title']=='flipInX') echo 'selected'; ?>>flipInX</option>
            <option value="flipInY" <?php if($slider['animation_title']=='flipInY') echo 'selected'; ?>>flipInY</option>

            <option value="rotateIn" <?php if($slider['animation_title']=='rotateIn') echo 'selected'; ?>>rotateIn</option>
            <option value="rotateInUpRight" <?php if($slider['animation_title']=='rotateInUpRight') echo 'selected'; ?>>rotateInUpRight</option>

            <option value="lightSpeedInRight" <?php if($slider['animation_title']=='lightSpeedInRight') echo 'selected'; ?>>lightSpeedInRight</option>
            <option value="rollIn" <?php if($slider['animation_title']=='rollIn') echo 'selected'; ?>>rollIn</option>
            <option value="jackInTheBox" <?php if($slider['animation_title']=='jackInTheBox') echo 'selected'; ?>>jackInTheBox</option>
          </select>
        </div>

        <div class="form-group">
          <label for="animation_subtitle">Animation Subtitle</label>
          <select id="animation_subtitle" name="animation_subtitle">
            <option value="fadeIn" <?php if($slider['animation_subtitle']=='fadeIn') echo 'selected'; ?>>fadeIn</option>
            <option value="fadeInUp" <?php if($slider['animation_subtitle']=='fadeInUp') echo 'selected'; ?>>fadeInUp</option>
            <option value="fadeInLeft" <?php if($slider['animation_subtitle']=='fadeInLeft') echo 'selected'; ?>>fadeInLeft</option>
            <option value="fadeInRight" <?php if($slider['animation_subtitle']=='fadeInRight') echo 'selected'; ?>>fadeInRight</option>

            <option value="zoomIn" <?php if($slider['animation_subtitle']=='zoomIn') echo 'selected'; ?>>zoomIn</option>
            <option value="zoomInUp" <?php if($slider['animation_subtitle']=='zoomInUp') echo 'selected'; ?>>zoomInUp</option>
            <option value="zoomInLeft" <?php if($slider['animation_subtitle']=='zoomInLeft') echo 'selected'; ?>>zoomInLeft</option>
            <option value="zoomInRight" <?php if($slider['animation_subtitle']=='zoomInRight') echo 'selected'; ?>>zoomInRight</option>

            <option value="slideInUp" <?php if($slider['animation_subtitle']=='slideInUp') echo 'selected'; ?>>slideInUp</option>
            <option value="slideInLeft" <?php if($slider['animation_subtitle']=='slideInLeft') echo 'selected'; ?>>slideInLeft</option>
            <option value="slideInRight" <?php if($slider['animation_subtitle']=='slideInRight') echo 'selected'; ?>>slideInRight</option>
            <option value="slideInDown" <?php if($slider['animation_subtitle']=='slideInDown') echo 'selected'; ?>>slideInDown</option>

            <option value="bounceIn" <?php if($slider['animation_subtitle']=='bounceIn') echo 'selected'; ?>>bounceIn</option>
            <option value="bounceInUp" <?php if($slider['animation_subtitle']=='bounceInUp') echo 'selected'; ?>>bounceInUp</option>
            <option value="bounceInLeft" <?php if($slider['animation_subtitle']=='bounceInLeft') echo 'selected'; ?>>bounceInLeft</option>
            <option value="bounceInRight" <?php if($slider['animation_subtitle']=='bounceInRight') echo 'selected'; ?>>bounceInRight</option>

            <option value="flipInX" <?php if($slider['animation_subtitle']=='flipInX') echo 'selected'; ?>>flipInX</option>
            <option value="flipInY" <?php if($slider['animation_subtitle']=='flipInY') echo 'selected'; ?>>flipInY</option>

            <option value="rotateIn" <?php if($slider['animation_subtitle']=='rotateIn') echo 'selected'; ?>>rotateIn</option>
            <option value="rotateInUpRight" <?php if($slider['animation_subtitle']=='rotateInUpRight') echo 'selected'; ?>>rotateInUpRight</option>

            <option value="lightSpeedInRight" <?php if($slider['animation_subtitle']=='lightSpeedInRight') echo 'selected'; ?>>lightSpeedInRight</option>
            <option value="rollIn" <?php if($slider['animation_subtitle']=='rollIn') echo 'selected'; ?>>rollIn</option>
            <option value="jackInTheBox" <?php if($slider['animation_subtitle']=='jackInTheBox') echo 'selected'; ?>>jackInTheBox</option>

          </select>
        </div>

        <div class="form-group">
          <label for="animation_button">Animation Button</label>
          <select id="animation_button" name="animation_button">
            <option value="fadeIn" <?php if($slider['animation_button']=='fadeIn') echo 'selected'; ?>>fadeIn</option>
            <option value="fadeInUp" <?php if($slider['animation_button']=='fadeInUp') echo 'selected'; ?>>fadeInUp</option>
            <option value="fadeInLeft" <?php if($slider['animation_button']=='fadeInLeft') echo 'selected'; ?>>fadeInLeft</option>
            <option value="fadeInRight" <?php if($slider['animation_button']=='fadeInRight') echo 'selected'; ?>>fadeInRight</option>

            <option value="zoomIn" <?php if($slider['animation_button']=='zoomIn') echo 'selected'; ?>>zoomIn</option>
            <option value="zoomInUp" <?php if($slider['animation_button']=='zoomInUp') echo 'selected'; ?>>zoomInUp</option>
            <option value="zoomInLeft" <?php if($slider['animation_button']=='zoomInLeft') echo 'selected'; ?>>zoomInLeft</option>
            <option value="zoomInRight" <?php if($slider['animation_button']=='zoomInRight') echo 'selected'; ?>>zoomInRight</option>

            <option value="slideInUp" <?php if($slider['animation_button']=='slideInUp') echo 'selected'; ?>>slideInUp</option>
            <option value="slideInLeft" <?php if($slider['animation_button']=='slideInLeft') echo 'selected'; ?>>slideInLeft</option>
            <option value="slideInRight" <?php if($slider['animation_button']=='slideInRight') echo 'selected'; ?>>slideInRight</option>
            <option value="slideInDown" <?php if($slider['animation_button']=='slideInDown') echo 'selected'; ?>>slideInDown</option>

            <option value="bounceIn" <?php if($slider['animation_button']=='bounceIn') echo 'selected'; ?>>bounceIn</option>
            <option value="bounceInUp" <?php if($slider['animation_button']=='bounceInUp') echo 'selected'; ?>>bounceInUp</option>
            <option value="bounceInLeft" <?php if($slider['animation_button']=='bounceInLeft') echo 'selected'; ?>>bounceInLeft</option>
            <option value="bounceInRight" <?php if($slider['animation_button']=='bounceInRight') echo 'selected'; ?>>bounceInRight</option>

            <option value="flipInX" <?php if($slider['animation_button']=='flipInX') echo 'selected'; ?>>flipInX</option>
            <option value="flipInY" <?php if($slider['animation_button']=='flipInY') echo 'selected'; ?>>flipInY</option>

            <option value="rotateIn" <?php if($slider['animation_button']=='rotateIn') echo 'selected'; ?>>rotateIn</option>
            <option value="rotateInUpRight" <?php if($slider['animation_button']=='rotateInUpRight') echo 'selected'; ?>>rotateInUpRight</option>

            <option value="lightSpeedInRight" <?php if($slider['animation_button']=='lightSpeedInRight') echo 'selected'; ?>>lightSpeedInRight</option>
            <option value="rollIn" <?php if($slider['animation_button']=='rollIn') echo 'selected'; ?>>rollIn</option>
            <option value="jackInTheBox" <?php if($slider['animation_button']=='jackInTheBox') echo 'selected'; ?>>jackInTheBox</option>
          </select>
        </div>

        <div class="form-group">
          <label for="sort_order">Sort Order</label>
          <input type="number" id="sort_order" name="sort_order" value="<?php echo $slider['sort_order']; ?>" min="0">
        </div>

        <div class="form-group">
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="1" <?php if($slider['status']==1) echo 'selected'; ?>>Active</option>
            <option value="0" <?php if($slider['status']==0) echo 'selected'; ?>>Inactive</option>
          </select>
        </div>

        <button type="submit" class="submit-btn">Update Slider</button>
      </form>
    </div>
  </div>

<script>
function previewImage(event, previewId) {
  const reader = new FileReader();
  reader.onload = function() {
    const imgElement = document.getElementById(previewId);
    imgElement.src = reader.result;
    imgElement.style.display = 'block';
  }
  reader.readAsDataURL(event.target.files[0]);
}
</script>

<?php include("inc/footer.php"); ?>
<?php include("inc/script.php"); ?>
</body>
</html>
