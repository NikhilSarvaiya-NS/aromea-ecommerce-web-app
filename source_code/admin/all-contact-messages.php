<?php
// aa-contact-messages.php
include("../db/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aromea | Contact Messages</title>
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

  <?php include("inc/navbar.php"); ?>
  <?php include("inc/sidebar.php"); ?>

  <?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width:800px;margin:10px auto;">
      <?= htmlspecialchars($_GET['msg']); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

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
              <li class="breadcrumb-item active">contact Messages</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <?php  ?>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Contact Messages</h3>
      </div>

      <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Submitted At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM contact_messages ORDER BY id DESC";
            $res = mysqli_query($conn, $sql);

            if ($res && mysqli_num_rows($res) > 0) {
              while ($row = mysqli_fetch_assoc($res)) {
                $id     = (int)$row['id'];
                $name   = htmlspecialchars($row['username']);
                $email  = htmlspecialchars($row['email']);
                $msg    = htmlspecialchars(substr(strip_tags($row['message']), 0, 100));
                $msg    .= strlen($row['message']) > 100 ? '...' : '';
                $time   = date("d-m-Y H:i", strtotime($row['created_at']));
                ?>
                <tr>
                  <td><?= $id; ?></td>
                  <td><?= $name; ?></td>
                  <td><?= $email; ?></td>
                  <td><?= $msg; ?></td>
                  <td><?= $time; ?></td>
                  <td>
                    <a href="delete-contact-messages.php?id=<?= $id; ?>"
                       onclick="return confirm('Are you sure you want to delete this message?');"
                       class="btn btn-sm btn-danger" title="Delete">
                       <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php
              }
            } else {
              echo '<tr><td colspan="6">No messages found.</td></tr>';
            }
            ?>
          </tbody>
          <tfoot>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Submitted At</th>
              <th>Actions</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <?php include("inc/footer.php"); ?>
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<?php include("inc/script.php"); ?>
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
