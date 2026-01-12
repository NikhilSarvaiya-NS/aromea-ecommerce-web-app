<?php

include("../db/connection.php");


  session_start();
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }



// Optional: filter by status
$statusFilter = "";
if(isset($_GET['status'])){
    $status = $_GET['status'];
    if(in_array($status, ['pending','completed','failed','cancelled'])){
        $statusFilter = "WHERE o.status = '". $status ."'";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Orders</title>

  <!-- styles -->
  <?php include("inc/style.php"); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <?php include("inc/navbar.php"); ?>
  <!-- /.navbar -->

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
              <li class="breadcrumb-item active">Orders</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    
  <?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width:800px;margin:10px auto;">
            <?= htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Orders</h3>
      </div>
      <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Order ID</th>
              <th>User</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
          // Query orders + user info
          $sql = "SELECT o.*, u.u_username, u.u_email 
                  FROM orders o
                  JOIN users u ON o.user_id = u.u_id
                  $statusFilter
                  ORDER BY o.id DESC";
          $res = mysqli_query($conn, $sql);

          if($res && mysqli_num_rows($res) > 0){
              $i = 1;
              while($row = mysqli_fetch_assoc($res)){
                  $orderId = (int)$row['id'];
                  $username = htmlspecialchars($row['u_username']);
                  $email = htmlspecialchars($row['u_email']);
                  $grandTotal = number_format((float)$row['grand_total'],2);
                  $payment = htmlspecialchars(strtoupper($row['payment_method']));
                  $status = htmlspecialchars($row['status']);
                  $createdAt = date("d-m-Y H:i", strtotime($row['created_at']));

                  echo "<tr>";
                  echo "<td>$i</td>";
                  echo "<td>#{$orderId}</td>";
                  echo "<td>$username<br><small>$email</small></td>";
                  echo "<td>₹$grandTotal</td>";
                  echo "<td>$payment</td>";
                    $status = $row['status'];
                    $badgeClass = ($status=='pending' ? 'warning' : ($status=='completed' ? 'success' : ($status=='cancelled' ? 'secondary' : 'danger')));

                    echo '<td>
                        <span class="badge badge-'.$badgeClass.'">'.ucfirst($status).'</span>
                        <form action="toggle-order-status.php" method="post" class="mt-1 d-flex">
                            <input type="hidden" name="id" value="'.$row['id'].'">
                            <select name="status" class="form-control form-control-sm mr-2">
                                <option value="pending"   '.($status=='pending'?'selected':'').'>Pending</option>
                                <option value="completed" '.($status=='completed'?'selected':'').'>Completed</option>
                                <option value="cancelled" '.($status=='cancelled'?'selected':'').'>Cancelled</option>
                                <option value="failed"    '.($status=='failed'?'selected':'').'>Failed</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </td>';


                  echo "<td>$createdAt</td>";
                  echo "<td>
                          <a href='view-order.php?id={$orderId}' class='btn btn-sm btn-info' title='View'>
                              <i class='fas fa-eye'></i>
                          </a>
                          &nbsp;
                          <a href='delete-order.php?id={$orderId}' onclick='return confirm(\"Are you sure you want to delete this order?\");' class='btn btn-sm btn-danger' title='Delete'>
                              <i class='fas fa-trash'></i>
                          </a>
                        </td>";
                  echo "</tr>";

                  $i++;
              }
          } else {
              echo '<tr><td colspan="8">No orders found.</td></tr>';
          }
          ?>
          </tbody>
          <tfoot>
            <tr>
              <th>#</th>
              <th>Order ID</th>
              <th>User</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <?php include("inc/footer.php"); ?>
</div>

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
