<?php
include("db/connection.php");
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user']['id'];

if(!isset($_GET['order_id'])){
    header("Location: shop.php");
    exit;
}

$orderId = intval($_GET['order_id']);

// Fetch order details
$sqlOrder = "SELECT * FROM orders WHERE id=? AND user_id=?";
$stmtOrder = $conn->prepare($sqlOrder);
$stmtOrder->bind_param("ii", $orderId, $userId);
$stmtOrder->execute();
$order = $stmtOrder->get_result()->fetch_assoc();
if(!$order){
    echo "Order not found!";
    exit;
}

// Fetch order items
$sqlItems = "SELECT oi.quantity, oi.price, p.p_name 
             FROM order_items oi 
             JOIN products p ON oi.product_id = p.p_id 
             WHERE oi.order_id=?";
$stmtItems = $conn->prepare($sqlItems);
$stmtItems->bind_param("i", $orderId);
$stmtItems->execute();
$orderItems = $stmtItems->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $order['id'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1,h2,h3,h4,h5,h6 { margin: 0; }
        .invoice-box { max-width:800px; margin:auto; padding:30px; border:1px solid #eee; box-shadow:0 0 10px rgba(0,0,0,0.15); }
        .invoice-header { text-align:center; margin-bottom:20px; }
        .table { width:100%; border-collapse: collapse; margin-bottom:20px; }
        .table th, .table td { border:1px solid #ddd; padding:8px; text-align:center; }
        .table th { background:#f8f9fa; }
        .totals { text-align:right; }
        .btn-print { margin-top: 20px; display:inline-block; padding:10px 20px; background:#f36f21; color:#fff; text-decoration:none; border-radius:5px; }
        .btn-print:hover { background:#ff7b2e; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <h2>Invoice</h2>
            <p>Order #<?= $order['id'] ?> | <?= date("d M, Y", strtotime($order['created_at'])) ?></p>
        </div>

        <h4>Customer Details:</h4>
        <p><?= htmlspecialchars($order['full_name']) ?><br>
           <?= htmlspecialchars($order['address1']) ?> <?= htmlspecialchars($order['address2']) ?><br>
           <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?><br>
           Phone: <?= htmlspecialchars($order['mobile']) ?></p>

        <h4>Order Details:</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orderItems as $item): 
                    $total = $item['price'] * $item['quantity'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['p_name']) ?></td>
                    <td>₹ <?= number_format($item['price'],2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹ <?= number_format($total,2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals">
            <p>Subtotal: ₹ <?= number_format($order['subtotal'],2) ?></p>
            <p>Discount: ₹ <?= number_format($order['discount'],2) ?></p>
            <h3>Grand Total: ₹ <?= number_format($order['grand_total'],2) ?></h3>
        </div>

        <a href="javascript:window.print()" class="btn-print">Print Invoice</a>
    </div>
</body>
</html>
