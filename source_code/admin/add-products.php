<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Dashboard</title>

  <!-- styles -->
  <?php 
  include("inc/style.php");  
  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

  ?>
    <style>
    .product-form-container {
        max-width: 1000px;
        margin: 20px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .form-row {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    .form-group {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .error-text {
        color: red;
        font-size: 13px;
        margin-top: 5px;
    }
    .image-preview {
        margin-top: 10px;
        display: block;
        border: 1px solid #ccc;
        border-radius: 8px;
        object-fit: cover;
    }
    .large-preview {
        width: 100%;
        max-height: 250px;
    }
    .small-preview {
        width: 100%;
        max-height: 150px;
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
    .submit-btn:hover {
        background: #0056b3;
    }
    .images-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .image-row {
        display: flex;
        gap: 20px;
    }

    .image-card {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .image-card.large {
        width: 100%;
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

    .image-preview.small {
        max-height: 140px;
    }

    </style>

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <?php 
   include("inc/pre_loader.php");
  ?>

  <!-- Navbar -->
  <?php 
    include("inc/navbar.php");
  ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php 
    include("inc/sidebar.php");
  ?>



    <!-- Content Wrapper. Contains page content -->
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
              <li class="breadcrumb-item active">Add Products</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
      <div class="product-form-container">
        <h2 align="center">Add New Product</h2>
        <br>
        <form action="add-product-process.php" method="post" enctype="multipart/form-data">

            <!-- Row: Product Name & Price -->
            <h3 align="center">Basic Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="p_name">Product Name *</label>
                    <input type="text" id="p_name" name="p_name" required>
                </div>
                <div class="form-group">
                    <label for="p_price">Price (₹) *</label>
                    <input type="number" id="p_price" name="p_price" step="0.01" min="0" required>
                </div>
            </div>

            <!-- Row: Category & Brand -->
            <div class="form-row">
                <div class="form-group">
                    <label for="p_cat_id">Category *</label>
                    <select id="p_cat_id" name="p_cat_id" required>
                       
                        <?php
                        $query = "SELECT cat_id, cat_name FROM categories ORDER BY cat_name ASC";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <option value="<?php echo $row['cat_id']; ?>">
                                <?php echo htmlspecialchars($row['cat_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="p_brand">Brand</label>
                    <input type="text" id="p_brand" name="p_brand">
                </div>
            </div>

            <!-- Row: Gender & Volume -->
            <div class="form-row">
                <div class="form-group">
                    <label for="p_gender">Gender</label>
                    <select id="p_gender" name="p_gender">
                        <option value="Male" selected>Male</option>
                        <option value="Female">Female</option>
                        <option value="Unisex">Unisex</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="p_volume_ml">Volume (ml)</label>
                    <input type="number" id="p_volume_ml" name="p_volume_ml" min="0">
                </div>
            </div>

            <!-- Descriptions -->
                 <div class="form-group">
                    <label for="p_season">Season *</label>
                    <select id="p_season" name="p_season" required>
                        <option value="All" selected>All</option>
                        <option value="Summer">Summer</option>
                        <option value="Winter">Winter</option>
                        <option value="Monsoon">Monsoon</option>
                    </select>
                </div>
            <div class="form-group">
                <label for="p_description">Short Description *</label>
                <textarea id="p_description" name="p_description" required></textarea>
            </div>
            <div class="form-group">
                <label for="p_long_description">Long Description *</label>
                <textarea id="p_long_description" name="p_long_description" rows="4" required></textarea>
            </div>

            <!-- Additional Info -->
            <h3 align="center">Additional Info (Optional)</h3>
            <br>
            <div class="form-row">
                <div class="form-group"><label>Fragrance Family</label><input type="text" name="p_fragrance_family"></div>
                <div class="form-group"><label>Top Notes</label><input type="text" name="p_top_notes"></div>
                <div class="form-group"><label>Middle Notes</label><input type="text" name="p_middle_notes"></div>
                <div class="form-group"><label>Base Notes</label><input type="text" name="p_base_notes"></div>
                <div class="form-group"><label>Longevity</label><input type="text" name="p_longevity"></div>
                <div class="form-group"><label>Sillage</label><input type="text" name="p_sillage"></div>
            </div>

            <!-- Images -->
            <h3 align="center">Product Images</h3>
            <br>
            <div class="images-section">
                <!-- Main Image -->
                <div class="image-card large">
                    <label>Main Image *</label>
                    <div class="upload-box">
                        <input type="file" name="p_img1" accept="image/*" onchange="previewImage(event, 'imgPreview1')" required>
                        <img id="imgPreview1" class="image-preview">
                    </div>
                </div>

                <!-- Side Images -->
                <div class="image-row">
                    <div class="image-card">
                        <label>Second Image</label>
                        <div class="upload-box">
                            <input type="file" name="p_img2" accept="image/*" onchange="previewImage(event, 'imgPreview2')">
                            <img id="imgPreview2" class="image-preview small">
                        </div>
                    </div>
                    <div class="image-card">
                        <label>Third Image</label>
                        <div class="upload-box">
                            <input type="file" name="p_img3" accept="image/*" onchange="previewImage(event, 'imgPreview3')">
                            <img id="imgPreview3" class="image-preview small">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="submit-btn">Add Product</button>
        </form>
    </div>



    
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->



  <?php
    include("inc/footer.php");
  ?>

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

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<?php 
  include("inc/script.php");
?>
</body>
</html>
