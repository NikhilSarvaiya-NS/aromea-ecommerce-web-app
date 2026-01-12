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

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <?php 
//  include("inc/pre_loader.php");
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


<!-- DB Connection -->
  <?php 
    include("../db/connection.php");
  ?>


    <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
     <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Admin</a></li>
              <li class="breadcrumb-item active">All Products</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
     
    <!-- /.content-header -->
        <div class="card">
              <div class="card-header">
                
              </div>
              <!-- /.card-header -->
              <div class="card-body">
               <!-- products-list.php (or inside your admin page) -->
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Season</th>
                            <th>Price</th>
                            <th>Images</th>
                            <th>Volume (ml)</th>
                            <th>Created At</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // CONFIG - change if your categories table/columns differ
                    $categoryTable = 'categories';   // table name that holds categories
                    $catIdCol = 'cat_id';            // PK column in categories
                    $catNameCol = 'cat_name';        // name column in categories
                    $imgPathPrefix = '../uploads/products/'; // where images are stored relative to this file

                    // Query products + category name (LEFT JOIN so products without category still show)
                    $sql = "SELECT p.*, c.cat_name AS category_name
                            FROM products p
                            LEFT JOIN categories c ON p.p_cat_id = c.cat_id
                            ORDER BY p.p_id DESC;
                            ";
                    $res = mysqli_query($conn, $sql);

                    if ($res && mysqli_num_rows($res) > 0) {
                        while ($row = mysqli_fetch_assoc($res)) {
                            // safe values
                            $id = (int)$row['p_id'];
                            $name = htmlspecialchars($row['p_name']);
                            $catName = htmlspecialchars($row['category_name'] ?? '—');
                            $brand = htmlspecialchars($row['p_brand'] ?? '—');
                            $Season = htmlspecialchars($row['season'] ?? 'All');
                            $price = number_format((float)$row['p_price'], 2);
                            $vol = htmlspecialchars($row['p_volume_ml'] ?? '');
                            $ptime = date("d-m-Y", (int)$row['p_time']);
                            $gender = htmlspecialchars($row['p_gender'] ?? '');
                            $status = (int)$row['p_status'];

                            echo "<tr>";
                            echo "<td>{$id}</td>";
                            echo "<td>{$name}<br><small>" . htmlspecialchars(substr(strip_tags($row['p_des'] ?? ''),0,80)) . (strlen($row['p_des'] ?? '')>80 ? '...' : '') . "</small></td>";
                            echo "<td>{$catName}</td>";
                            echo "<td>{$brand}</td>";
                            echo "<td>{$Season}</td>";
                            echo "<td>₹{$price}</td>";

                            // images cell
                            echo "<td>";
                            for ($i=1; $i<=3; $i++) {
                                $imgCol = 'p_img'.$i;
                                if (!empty($row[$imgCol])) {
                                    $imgUrl = $imgPathPrefix . $row[$imgCol];
                                    // basic check: if file missing, still show broken image — you can extend to file_exists
                                    echo "<img src=\"" . htmlspecialchars($imgUrl) . "\" alt=\"img{$i}\" style=\"width:60px;height:60px;object-fit:cover;margin-right:6px;border-radius:4px;border:1px solid #333;\">";
                                }
                            }
                            echo "</td>";

                            echo "<td>{$vol}</td>";
                            
                            echo "<td>{$ptime}</td>";

                            echo "<td>{$gender}</td>";
                            echo "<td>
                                      <a href='toggle-product-status.php?id={$row['p_id']}&status={$status}' class='" . ($status == 1 ? "badge badge-success" : "badge badge-secondary") . "'>
                                          " . ($status == 1 ? "Active" : "Inactive") . "
                                      </a>
                                  </td>";


                            // actions: edit/delete (change URLs to your real pages)
                            echo "<td>
                                    <a href=\"edit-product.php?id={$id}\" class=\"btn btn-sm btn-primary\" title=\"Edit\"><i class=\"fas fa-edit\"></i></a>
                                    &nbsp;
                                    <a href=\"delete-product.php?id={$id}\" onclick=\"return confirm('Are you sure? you want to delete this product?');\" class=\"btn btn-sm btn-danger\" title=\"Delete\"><i class=\"fas fa-trash\"></i></a>
                                </td>";

                            echo "</tr>";
                        }
                    } else {
                        echo '<tr><td colspan="11">No products found.</td></tr>';
                    }
                    ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Season</th>
                            <th>Price</th>
                            <th>Images</th>
                            <th>Volume (ml)</th>
                            <th>Time</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>

              </div>
              <!-- /.card-body -->
            </div>
    <!-- Main content -->
    
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->



  <?php
    include("inc/footer.php");
  ?>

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
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
