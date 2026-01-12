<?php
// all-category.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Categories</title>

  <!-- styles -->
  <?php include("inc/style.php"); 
  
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

  <!-- Navbar -->
  <?php include("inc/navbar.php"); ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php include("inc/sidebar.php"); ?>

  <!-- DB Connection -->
  <?php include("../db/connection.php"); ?>


  <?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width:800px;margin:10px auto;">
            <?= htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="max-width:800px;margin:10px auto;">
            <?= htmlspecialchars($_GET['error']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
 <?php endif; ?>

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
              <li class="breadcrumb-item active">All Banners</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- Content Header (Page header) -->
    
    <!-- /.content-header -->

<div class="card">
  <div class="card-header">
    <h3 class="card-title">All Banners</h3>
  </div>
  <!-- /.card-header -->

  <div class="card-body table-responsive p-0">
    <table id="example1" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Subtitle</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM home_banners ORDER BY id ASC";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) > 0) {
          $i = 1;
          while ($row = mysqli_fetch_assoc($res)) {
            $id       = (int)$row['id'];
            $title    = htmlspecialchars($row['title']);
            $subtitle = htmlspecialchars($row['subtitle']);
            $img      = htmlspecialchars($row['image']);
            ?>
            <tr>
              <td><?= $i; ?></td>
              <td><?= $title; ?></td>
              <td><?= $subtitle; ?></td>
              <td>
                <?php if($img): ?>
                  <img src="../uploads/banners/<?= $img; ?>" width="100" style="object-fit:cover;border:1px solid #333;border-radius:4px;" alt="Banner">
                <?php endif; ?>
              </td>
              <td>
                <a href="edit-banner.php?id=<?= $id; ?>" class="btn btn-sm btn-primary" title="Edit">
                  <i class="fas fa-edit"></i> Edit
                </a>
              </td>
            </tr>
            <?php
            $i++;
          }
        } else {
          echo '<tr><td colspan="5">No banners found.</td></tr>';
        }
        ?>
      </tbody>
      <tfoot>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Subtitle</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </tfoot>
    </table>
  </div>
  <!-- /.card-body -->
</div>
<!-- /.card -->

  </div>
  <!-- /.content-wrapper -->

  <?php include("inc/footer.php"); ?>

  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<?php include("inc/script.php"); ?>

<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
</body>
</html>
