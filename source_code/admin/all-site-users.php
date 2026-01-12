<?php
// all-site-users.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Site Users</title>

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
  <!-- Sidebar -->
  <?php include("inc/sidebar.php"); ?>

  <!-- DB Connection -->
  <?php include("../db/connection.php"); ?>

  <!-- Messages -->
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

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <?php  ?>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Site Users</h3>
      </div>
      <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Username</th>
              <th>Email</th>
              <th>Mobile No.</th>
              <th>Registered At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM users ORDER BY u_id DESC";
            $res = mysqli_query($conn, $sql);

            if ($res && mysqli_num_rows($res) > 0) {
              while ($row = mysqli_fetch_assoc($res)) {
                $id = (int)$row['u_id'];
                $username = htmlspecialchars($row['u_username']);
                $email = htmlspecialchars($row['u_email']);
                $mno = htmlspecialchars($row['u_mno']);
                $time = date("d-m-Y", (int)$row['u_time']);
                
                ?>
                <tr>
                  <td><?= $id; ?></td>
                  <td><?= $username; ?></td>
                  <td><?= $email; ?></td>
                  <td><?= $mno; ?></td>
                  <td><?= $time; ?></td>
                  <td>
                    <a href="delete-user.php?id=<?= $id; ?>"
                       onclick="return confirm('Are you sure you want to delete this user?');"
                       class="btn btn-sm btn-danger" title="Delete">
                       <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php
              }
            } else {
              echo '<tr><td colspan="6">No users found.</td></tr>';
            }
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th>#</th>
              <th>Username</th>
              <th>Email</th>
              <th>Mobile No.</th>
              <th>Registered At</th>
              <th>Actions</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <!-- /.content-wrapper -->

  <?php include("inc/footer.php"); ?>

  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>
<!-- ./wrapper -->

<!-- Scripts -->
<?php include("inc/script.php"); ?>

<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, 
      "lengthChange": false, 
      "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
</body>
</html>
