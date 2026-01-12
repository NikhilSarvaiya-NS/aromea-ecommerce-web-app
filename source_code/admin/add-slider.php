<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Add Slider</title>

  <!-- styles -->
  <?php include("inc/style.php"); 
  
    session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

  ?>
  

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
        display: none;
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
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Admin</a></li>
              <li class="breadcrumb-item active">Add Slider</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <?php  ?>

    <div class="product-form-container">
      <h2 align="center">Add New Slider</h2>
      <form action="add-slider-process.php" method="post" enctype="multipart/form-data">

        <!-- Required Fields -->
        <div class="form-group">
          <label for="slider_title">Slider Title *</label>
          <input type="text" id="slider_title" name="slider_title" required>
        </div>

        <div class="form-group">
          <label for="slider_caption">Slider Caption</label>
          <input type="text" id="slider_caption" name="slider_caption">
        </div>

        <div class="form-group">
          <label>Slider Image *</label>
          <div class="upload-box">
            <input type="file" name="slider_img" accept="image/*" onchange="previewImage(event,'imgPreview')" required>
            <img id="imgPreview" class="image-preview">
          </div>
        </div>


        <!-- Optional Fields (have default values) -->

        <div class="form-group">
          <label for="animation_title">Animation Title</label>
          <select id="animation_title" name="animation_title">
            <option value="fadeIn" selected>fadeIn</option>
            <option value="fadeInUp">fadeInUp</option>
            <option value="fadeInLeft">fadeInLeft</option>
            <option value="fadeInRight">fadeInRight</option>
            <option value="zoomIn">zoomIn</option>
            <option value="zoomInUp">zoomInUp</option>
            <option value="zoomInLeft">zoomInLeft</option>
            <option value="zoomInRight">zoomInRight</option>
            <option value="slideInUp">slideInUp</option>
            <option value="slideInLeft">slideInLeft</option>
            <option value="slideInRight">slideInRight</option>
            <option value="slideInDown">slideInDown</option>
            <option value="bounceIn">bounceIn</option>
            <option value="bounceInUp">bounceInUp</option>
            <option value="bounceInLeft">bounceInLeft</option>
            <option value="bounceInRight">bounceInRight</option>
            <option value="flipInX">flipInX</option>
            <option value="flipInY">flipInY</option>
            <option value="rotateIn">rotateIn</option>
            <option value="rotateInUpRight">rotateInUpRight</option>
            <option value="lightSpeedInRight">lightSpeedInRight</option>
            <option value="rollIn">rollIn</option>
            <option value="jackInTheBox">jackInTheBox</option>


          </select>
        </div>

        <div class="form-group">
          <label for="animation_subtitle">Animation Subtitle</label>
          <select id="animation_subtitle" name="animation_subtitle">
            <option value="fadeIn" selected>fadeIn</option>
            <option value="fadeInUp">fadeInUp</option>
            <option value="fadeInLeft">fadeInLeft</option>
            <option value="fadeInRight">fadeInRight</option>
            <option value="zoomIn">zoomIn</option>
            <option value="zoomInUp">zoomInUp</option>
            <option value="zoomInLeft">zoomInLeft</option>
            <option value="zoomInRight">zoomInRight</option>
            <option value="slideInUp">slideInUp</option>
            <option value="slideInLeft">slideInLeft</option>
            <option value="slideInRight">slideInRight</option>
            <option value="slideInDown">slideInDown</option>
            <option value="bounceIn">bounceIn</option>
            <option value="bounceInUp">bounceInUp</option>
            <option value="bounceInLeft">bounceInLeft</option>
            <option value="bounceInRight">bounceInRight</option>
            <option value="flipInX">flipInX</option>
            <option value="flipInY">flipInY</option>
            <option value="rotateIn">rotateIn</option>
            <option value="rotateInUpRight">rotateInUpRight</option>
            <option value="lightSpeedInRight">lightSpeedInRight</option>
            <option value="rollIn">rollIn</option>
            <option value="jackInTheBox">jackInTheBox</option>
          </select>
        </div>

        <div class="form-group">
          <label for="animation_button">Animation Button</label>
          <select id="animation_button" name="animation_button">
            <option value="fadeIn" selected>fadeIn</option>
            <option value="fadeInUp">fadeInUp</option>
            <option value="fadeInLeft">fadeInLeft</option>
            <option value="fadeInRight">fadeInRight</option>
            <option value="zoomIn">zoomIn</option>
            <option value="zoomInUp">zoomInUp</option>
            <option value="zoomInLeft">zoomInLeft</option>
            <option value="zoomInRight">zoomInRight</option>
            <option value="slideInUp">slideInUp</option>
            <option value="slideInLeft">slideInLeft</option>
            <option value="slideInRight">slideInRight</option>
            <option value="slideInDown">slideInDown</option>
            <option value="bounceIn">bounceIn</option>
            <option value="bounceInUp">bounceInUp</option>
            <option value="bounceInLeft">bounceInLeft</option>
            <option value="bounceInRight">bounceInRight</option>
            <option value="flipInX">flipInX</option>
            <option value="flipInY">flipInY</option>
            <option value="rotateIn">rotateIn</option>
            <option value="rotateInUpRight">rotateInUpRight</option>
            <option value="lightSpeedInRight">lightSpeedInRight</option>
            <option value="rollIn">rollIn</option>
            <option value="jackInTheBox">jackInTheBox</option>
          </select>
        </div>

        <div class="form-group">
          <label for="sort_order">Sort Order</label>
          <input type="number" id="sort_order" name="sort_order" value="0" min="0">
        </div>

        <div class="form-group">
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="1" selected>Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>

        <button type="submit" class="submit-btn">Add Slider</button>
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
</div>
</body>
</html>
