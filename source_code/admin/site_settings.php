<?php
include("../db/connection.php"); // DB connection


  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }
    
// fetch current settings (assume only one row in a table `site_settings`)
$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM site_settings LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Site Settings</title>

  <?php include("inc/style.php");  ?>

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
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }
    .submit-btn {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 15px;
        width: 100%;
    }
    .submit-btn:hover { background: #0056b3; }
    .upload-box {
        width: 100%;
        height: 150px;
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
    .upload-box:hover { border-color: #666; }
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

    <?php
        include_once('../db/connection.php'); // your DB connection
        // get the single row
        $query = "SELECT * FROM site_settings WHERE id=1";
        $result = mysqli_query($conn, $query);
        $settings = mysqli_fetch_assoc($result);
    ?>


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
              <li class="breadcrumb-item active">Site Settings</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <?php  ?>

    <div class="product-form-container">
        
  <?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width:800px;margin:10px auto;">
            <?= htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

      <h2 align="center">Site Settings</h2>
      <form action="site_settings_process.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?php echo $settings['id'] ?? 1; ?>">

  <div class="form-group">
    <label for="site_name">Site Name *</label>
    <input type="text" id="site_name" name="site_name" 
           value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
  </div>

  <div class="form-group">
    <label for="email">Email *</label>
    <input type="email" id="email" name="email" 
           value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>" required>
  </div>

  <div class="form-group">
    <label for="phone">Phone *</label>
    <input type="text" id="phone" name="phone" 
           value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>" required>
  </div>

  <div class="form-group">
    <label for="address">Address *</label>
    <textarea id="address" name="address" required><?php echo htmlspecialchars($settings['address'] ?? ''); ?></textarea>
  </div>

  <div class="form-group">
    <label for="logo">Logo</label>
    <div class="upload-box">
      <input type="file" name="logo" accept="image/*" onchange="previewImage(event, 'logoPreview')">
      <?php if (!empty($settings['logo'])): ?>
        <img id="logoPreview" class="image-preview" src="../uploads/logo/<?php echo $settings['logo']; ?>" style="height:200px;width:400px;">
      <?php else: ?>
        <img id="logoPreview" class="image-preview" style="display:none;">
      <?php endif; ?>
    </div>
  </div>

  <div class="form-group">
    <label for="facebook">Facebook URL</label>
    <input type="text" id="facebook" name="facebook" 
           value="<?php echo htmlspecialchars($settings['facebook'] ?? ''); ?>">
  </div>

  <div class="form-group">
    <label for="instagram">Instagram URL</label>
    <input type="text" id="instagram" name="instagram" 
           value="<?php echo htmlspecialchars($settings['instagram'] ?? ''); ?>">
  </div>

  <div class="form-group">
    <label for="twitter">Twitter URL</label>
    <input type="text" id="twitter" name="twitter" 
           value="<?php echo htmlspecialchars($settings['twitter'] ?? ''); ?>">
  </div>

  <button type="submit" class="submit-btn">Save Settings</button>
</form>

    </div>
  </div>

  <?php include("inc/footer.php"); ?>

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

  <?php include("inc/script.php"); ?>
</div>
</body>
</html>
