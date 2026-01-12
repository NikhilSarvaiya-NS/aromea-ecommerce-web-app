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
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>All Sliders</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Sliders</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card">
        <div class="card-header">
          <a href="add-slider.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Slider</a>
        </div>
        <div class="card-body">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title / Subtitle</th>
                <th>Order</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $imgPathPrefix = '../uploads/sliders/';
              $sql = "SELECT * FROM sliders ORDER BY sort_order ASC, id DESC";
              $res = mysqli_query($conn, $sql);

              if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                  $id = (int)$row['id'];
                  $title = htmlspecialchars($row['title']);
                  $subtitle = htmlspecialchars($row['subtitle'] ?? '');
                  $btnUrl = htmlspecialchars($row['button_url']);
                  $order = (int)$row['sort_order'];
                  $status = (int)$row['status'];
                  $created = date("d-m-Y", strtotime($row['created_at']));
                  $imgUrl = $imgPathPrefix . $row['image'];

                  echo "<tr>";
                  echo "<td>{$id}</td>";
                  echo "<td><img src='{$imgUrl}' style='width:100px;height:60px;object-fit:cover;border-radius:4px;'></td>";
                  echo "<td><strong>{$title}</strong><br><small>{$subtitle}</small></td>";
                  echo "<td>{$order}</td>";
                  echo "<td><a href='toggle-slider-status.php?id={$id}&status={$status}' class='" . ($status==1?'badge badge-success':'badge badge-secondary') . "'>" . ($status==1?'Active':'Inactive') . "</a></td>";
                  echo "<td>{$created}</td>";
                  echo "<td>
                          <a href='edit-slider.php?id={$id}' class='btn btn-sm btn-primary'><i class='fas fa-edit'></i></a>
                          <a href='delete-slider.php?id={$id}' onclick='return confirm(\"Delete this slider?\");' class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></a>
                        </td>";
                  echo "</tr>";
                }
              } else {
                echo "<tr><td colspan='9'>No sliders found.</td></tr>";
              }
              ?>
            </tbody>
            <tfoot>
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title / Subtitle</th>
                <th>Order</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

    </div>
  </section>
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
