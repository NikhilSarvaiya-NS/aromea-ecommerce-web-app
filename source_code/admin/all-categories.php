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
    <!-- Content Header (Page header) -->
    <?php  ?>
    <!-- /.content-header -->

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Categories</h3>
        <a href="add-categories.php" class="btn btn-sm btn-success float-right">
          <i class="fas fa-plus"></i> Add Category
        </a>
      </div>
      <!-- /.card-header -->

      <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Description</th>
              <th>Created At</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM categories ORDER BY cat_id DESC";
            $res = mysqli_query($conn, $sql);

            if ($res && mysqli_num_rows($res) > 0) {
              while ($row = mysqli_fetch_assoc($res)) {
                $id   = (int)$row['cat_id'];
                $name = htmlspecialchars($row['cat_name']);
                $desc = htmlspecialchars(substr(strip_tags($row['cat_description']), 0, 80));
                $desc .= strlen($row['cat_description']) > 80 ? '...' : '';
                $time = date("d-m-Y", strtotime($row['cat_time']));
                $status = (int)$row['cat_status'];
                ?>
                <tr>
                  <td><?= $id; ?></td>
                  <td><?= $name; ?></td>
                  <td><?= $desc; ?></td>
                  <td><?= $time; ?></td>
                  <td>
                    <a href="toggle-category-status.php?id=<?= $id; ?>&status=<?= $status; ?>"
                       class="<?= $status == 1 ? 'badge badge-success' : 'badge badge-secondary'; ?>">
                       <?= $status == 1 ? 'Active' : 'Inactive'; ?>
                    </a>
                  </td>
                  <td>
                    <a href="edit-category.php?id=<?= $id; ?>" class="btn btn-sm btn-primary" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    &nbsp;
                    <a href="delete-category.php?id=<?= $id; ?>"
                       onclick="return confirm('Are you sure you want to delete this category?');"
                       class="btn btn-sm btn-danger" title="Delete">
                       <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php
              }
            } else {
              echo '<tr><td colspan="6">No categories found.</td></tr>';
            }
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Description</th>
              <th>Created At</th>
              <th>Status</th>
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
