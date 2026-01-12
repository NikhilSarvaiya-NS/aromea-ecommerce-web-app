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
        display: block;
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
//    include("inc/pre_loader.php");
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
    <!-- Content Header (Page header) -->
     <?php 
        
     ?>
    <!-- /.content-header -->

    <!-- Main content -->

    <?php

        if (!isset($_GET['id']) || empty($_GET['id'])) {
            die("Invalid Product ID");
        }

        $id = intval($_GET['id']);
        $query = "SELECT * FROM products WHERE p_id = $id";
        $result = mysqli_query($conn, $query);

        if (!$result || mysqli_num_rows($result) == 0) {
            die("Product not found");
        }

        $product = mysqli_fetch_assoc($result);
        ?>

        <div class="product-form-container">
            <h2 align="center">Edit Product</h2>
            <br>
            <form action="edit-product-process.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $product['p_id']; ?>">

                <!-- Row: Product Name & Price -->
                <h3 align="center">Basic Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="p_name">Product Name *</label>
                        <input type="text" id="p_name" name="p_name" value="<?php echo htmlspecialchars($product['p_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="p_price">Price (₹) *</label>
                        <input type="number" id="p_price" name="p_price" step="0.01" min="0" value="<?php echo $product['p_price']; ?>" required>
                    </div>
                </div>

                <!-- Row: Category & Brand -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="p_cat_id">Category *</label>
                        <select id="p_cat_id" name="p_cat_id" required>
                            <option value="">-- Select Category --</option>
                            <?php
                            $cat_query = "SELECT cat_id, cat_name FROM categories ORDER BY cat_name ASC";
                            $cat_result = mysqli_query($conn, $cat_query);
                            while ($row = mysqli_fetch_assoc($cat_result)): ?>
                                <option value="<?php echo $row['cat_id']; ?>" <?php echo ($product['p_cat_id'] == $row['cat_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row['cat_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="p_brand">Brand</label>
                        <input type="text" id="p_brand" name="p_brand" value="<?php echo htmlspecialchars($product['p_brand']); ?>">
                    </div>
                </div>

                <!-- Row: Gender & Volume -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="p_gender">Gender</label>
                        <select id="p_gender" name="p_gender">
                                
                            <option value="Male" <?php echo ($product['p_gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($product['p_gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Unisex" <?php echo ($product['p_gender'] == 'Unisex') ? 'selected' : ''; ?>>Unisex</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="p_volume_ml">Volume (ml)</label>
                        <input type="number" id="p_volume_ml" name="p_volume_ml" min="0" value="<?php echo $product['p_volume_ml']; ?>">
                    </div>
                </div>

                <!-- Descriptions -->
                 <div class="form-group">
                    <label for="p_season">Season *</label>
                    <select id="p_season" name="p_season" required>
                        <option value="All" <?php echo ($product['season'] == 'All') ? 'selected' : ''; ?>>All</option>
                        <option value="Summer" <?php echo ($product['season'] == 'Summer') ? 'selected' : ''; ?>>Summer</option>
                        <option value="Winter" <?php echo ($product['season'] == 'Winter') ? 'selected' : ''; ?>>Winter</option>
                        <option value="Monsoon" <?php echo ($product['season'] == 'Monsoon') ? 'selected' : ''; ?>>Monsoon</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="p_description">Short Description *</label>
                    <textarea id="p_description" name="p_description" required><?php echo htmlspecialchars($product['p_description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="p_long_description">Long Description *</label>
                    <textarea id="p_long_description" name="p_long_description" rows="4" required><?php echo htmlspecialchars($product['p_long_description']); ?></textarea>
                </div>

                <!-- Additional Info -->
                <h3 align="center">Additional Info (Optional)</h3>
                <br>
                <div class="form-row">
                    <div class="form-group"><label>Fragrance Family</label><input type="text" name="p_fragrance_family" value="<?php echo htmlspecialchars($product['p_fragrance_family']); ?>"></div>
                    <div class="form-group"><label>Top Notes</label><input type="text" name="p_top_notes" value="<?php echo htmlspecialchars($product['p_top_notes']); ?>"></div>
                    <div class="form-group"><label>Middle Notes</label><input type="text" name="p_middle_notes" value="<?php echo htmlspecialchars($product['p_middle_notes']); ?>"></div>
                    <div class="form-group"><label>Base Notes</label><input type="text" name="p_base_notes" value="<?php echo htmlspecialchars($product['p_base_notes']); ?>"></div>
                    <div class="form-group"><label>Longevity</label><input type="text" name="p_longevity" value="<?php echo htmlspecialchars($product['p_longevity']); ?>"></div>
                    <div class="form-group"><label>Sillage</label><input type="text" name="p_sillage" value="<?php echo htmlspecialchars($product['p_sillage']); ?>"></div>
                </div>

                <!-- Images -->
                <h3 align="center">Product Images</h3>
                <br>
                <div class="images-section">
                    <!-- Main Image -->
                    <div class="image-card large">
                        <label>Main Image *</label>
                        <div class="upload-box">
                            <input type="file" name="p_img1" accept="image/*" onchange="previewImage(event, 'imgPreview1')">
                            <img id="imgPreview1" src="../uploads/products/<?php echo $product['p_img1']; ?>" class="image-preview">
                        </div>
                    </div>

                    <!-- Side Images -->
                    <div class="image-row">
                        <div class="image-card">
                            <label>Second Image</label>
                            <div class="upload-box">
                                <input type="file" name="p_img2" accept="image/*" onchange="previewImage(event, 'imgPreview2')">
                                <img id="imgPreview2" src="../uploads/products/<?php echo $product['p_img2']; ?>" class="image-preview small">
                            </div>
                        </div>
                        <div class="image-card">
                            <label>Third Image</label>
                            <div class="upload-box">
                                <input type="file" name="p_img3" accept="image/*" onchange="previewImage(event, 'imgPreview3')">
                                <img id="imgPreview3" src="../uploads/products/<?php echo $product['p_img3']; ?>" class="image-preview small">
                            </div>
                        </div>
                    </div>
                </div>

                

                <!-- Submit -->
                <button type="submit" class="submit-btn">Update Product</button>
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
