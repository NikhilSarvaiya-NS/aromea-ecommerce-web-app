<?php
session_start();
include("../db/connection.php");

  
  // Check if admin logged in
    if(!isset($_SESSION['admin']['id'])){
        header("Location: index.php");
        exit;
    }

// Get order ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: admin_orders.php");
    exit;
}

$orderId = (int)$_GET['id'];

// Fetch order + user info
$sqlOrder = "SELECT o.*, u.u_username, u.u_email, u.u_mno 
             FROM orders o
             JOIN users u ON o.user_id = u.u_id
             WHERE o.id = ?";
$stmtOrder = $conn->prepare($sqlOrder);
$stmtOrder->bind_param("i", $orderId);
$stmtOrder->execute();
$resultOrder = $stmtOrder->get_result();
if($resultOrder->num_rows == 0){
    echo "<p class='text-center'>Order not found.</p>";
    exit;
}
$order = $resultOrder->fetch_assoc();

// Fetch order items
$sqlItems = "SELECT oi.*, p.p_name 
             FROM order_items oi
             JOIN products p ON oi.product_id = p.p_id
             WHERE oi.order_id = ?";
$stmtItems = $conn->prepare($sqlItems);
$stmtItems->bind_param("i", $orderId);
$stmtItems->execute();
$resultItems = $stmtItems->get_result();
$orderItems = $resultItems->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | View Order #<?= $orderId ?></title>

  <!-- styles -->
  <?php include("inc/style.php"); ?>
  <style>
      .invoice-box {
          max-width: 900px;
          margin: 30px auto;
          padding: 30px;
          border: 1px solid #eee;
          box-shadow: 0 0 10px rgba(0,0,0,.15);
          font-size: 16px;
          line-height: 24px;
          font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
          color: #555;
      }
      .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse;}
      .invoice-box table td { padding: 5px; vertical-align: top; }
      .invoice-box table tr.heading td { background: #f36f21; color: white; font-weight: bold; }
      .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
      .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
      .text-center { text-align: center; }
      .badge-status { padding: 5px 10px; border-radius: 5px; color: white; font-weight: 500; }
      .badge-pending { background: #ffc107; }
      .badge-completed { background: #28a745; }
      .badge-cancelled { background: #6c757d; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <?php include("inc/navbar.php"); ?>
  <!-- Sidebar -->
  <?php include("inc/sidebar.php"); ?>

  <div class="content-wrapper">
    
    <?php  ?>

    <div class="invoice-box">
      <h2 class="text-center">Order #<?= $orderId ?></h2>
      <p class="text-center">
          Status: 
          <?php 
            $statusClass = ($order['status']=='pending'?'badge-pending':($order['status']=='completed'?'badge-completed':'badge-cancelled'));
            echo "<span class='badge-status {$statusClass}'>".ucfirst($order['status'])."</span>"; 
          ?>
      </p>

      <table>
        <tr class="heading">
            <td>Customer Details</td>
            <td>Order Info</td>
        </tr>
        <tr>
            <td>
                <?= htmlspecialchars($order['full_name']) ?><br>
                <?= htmlspecialchars($order['email']) ?><br>
                <?= htmlspecialchars($order['mobile']) ?><br>
                <?= htmlspecialchars($order['address1']) ?><br>
                <?= htmlspecialchars($order['address2']) ?><br>
                <?= htmlspecialchars($order['city']).", ".htmlspecialchars($order['state'])." - ".htmlspecialchars($order['pincode']) ?><br>
                <?= !empty($order['alt_phone']) ? "Alt: ".htmlspecialchars($order['alt_phone']) : "" ?>
            </td>
            <td>
                Payment: <?= strtoupper(htmlspecialchars($order['payment_method'])) ?><br>
                Order Date: <?= date("d-m-Y H:i", strtotime($order['created_at'])) ?><br>
                Notes: <?= htmlspecialchars($order['notes']) ?>
            </td>
        </tr>
      </table>

      <h4 style="margin-top:20px;">Order Items</h4>
      <table>
        <tr class="heading">
            <td>Product</td>
            <td>Qty</td>
            <td>Price</td>
            <td>Total</td>
        </tr>
        <?php foreach($orderItems as $item): 
            $total = $item['price'] * $item['quantity'];
        ?>
        <tr class="item">
            <td><?= htmlspecialchars($item['p_name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>₹ <?= number_format($item['price'],2) ?></td>
            <td>₹ <?= number_format($total,2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td></td>
            <td></td>
            <td>Subtotal:</td>
            <td>₹ <?= number_format($order['subtotal'],2) ?></td>
        </tr>
        <tr class="total">
            <td></td>
            <td></td>
            <td>Discount:</td>
            <td>₹ <?= number_format($order['discount'],2) ?></td>
        </tr>
        <tr class="total">
            <td></td>
            <td></td>
            <td>Grand Total:</td>
            <td>₹ <?= number_format($order['grand_total'],2) ?></td>
        </tr>
      </table>

      <div style="margin-top:30px;text-align:center;">
          <a href="orders.php" class="btn btn-sm btn-secondary">Back to Orders</a>
          <button onclick="window.print()" class="btn btn-sm btn-primary">Print Invoice</button>
      </div>

    </div>
  </div>

  <?php include("inc/footer.php"); ?>
</div>

<?php include("inc/script.php"); ?>
</body>
</html>
