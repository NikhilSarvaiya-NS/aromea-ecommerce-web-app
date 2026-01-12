<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Add Category</title>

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
    .category-form-container {
        max-width: 700px;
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
    .submit-btn:hover {
        background: #0056b3;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <?php include("inc/navbar.php"); ?>
  <!-- Sidebar -->
  <?php include("inc/sidebar.php"); ?>

  <!-- Content Wrapper -->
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
              <li class="breadcrumb-item active">Add Categories</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- Header -->

    <!-- Main content -->
    <div class="category-form-container">
        <h2 align="center">Add New Category</h2>
        <br>
        <form action="add-category-process.php" method="post">
            <div class="form-group">
                <label for="cat_name">Category Name *</label>
                <input type="text" id="cat_name" name="cat_name" required>
            </div>

            <div class="form-group">
                <label for="cat_description">Description</label>
                <textarea id="cat_description" name="cat_description" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="cat_status">Status *</label>
                <select id="cat_status" name="cat_status" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Add Category</button>
        </form>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include("inc/footer.php"); ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<?php include("inc/script.php"); ?>
</body>
</html>
