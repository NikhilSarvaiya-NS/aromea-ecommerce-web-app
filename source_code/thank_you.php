<!DOCTYPE html>
<html lang="en">
<head>
	<title>Contact</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- CSS FILES INCLUDE -->
	<?php

		include('inc/style.php');

	?>
	
</head>
<body class="animsition">
	
	<!-- Header -->
	<header class="header-v4">
		<!-- Header desktop -->
		<?php include('inc/header.php');  ?>
		<!-- Header Mobile -->
		<?php include('inc/mobile-header.php');  ?>
		<!-- Modal Search -->
		<?php include('inc/search.php');  ?>
	<!-- Cart -->
	<?php include('inc/cart.php');  ?>

    <?php

include("db/connection.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$userId = $user['id'];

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
$resultOrder = $stmtOrder->get_result();
$order = $resultOrder->fetch_assoc();

if(!$order){
    echo "<p class='text-center'>Order not found!</p>";
    exit;
}

// Fetch order items
$sqlItems = "SELECT oi.quantity, oi.price, p.p_name, p.p_img1
             FROM order_items oi
             JOIN products p ON oi.product_id = p.p_id
             WHERE oi.order_id=?";
$stmtItems = $conn->prepare($sqlItems);
$stmtItems->bind_param("i", $orderId);
$stmtItems->execute();
$resultItems = $stmtItems->get_result();
$orderItems = $resultItems->fetch_all(MYSQLI_ASSOC);
?>

<style>
/* Page Styles */
body {
    background: #f8f9fa;
}

.thank-container {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
}

.thank-header {
    text-align: center;
    background-color: #2463bcff;
    color: #fff;
    padding: 50px 20px;
    border-radius: 12px 12px 0 0;
}

.thank-header h1 {
    font-size: 42px;
    margin-bottom: 10px;
}

.thank-header p {
    font-size: 18px;
    margin-bottom: 0;
}

.card-custom {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    padding: 25px;
    margin-bottom: 30px;
}

.card-custom h4 {
    margin-bottom: 20px;
    color: #333;
}

.table th, .table td {
    vertical-align: middle;
    border-top: none;
}

.table thead {
    background-color: #f8f9fa;
}

.btn-custom {
    display: inline-block;
    padding: 14px 0;
    border-radius: 8px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-primary {
    background: #2463bcff;
    color: #fff;
    margin-bottom: 15px;
}

.btn-primary:hover {
    background: #1d56a5ff;
}

.btn-secondary {
    background: #333;
    color: #fff;
}

.btn-secondary:hover {
    background: #555;
}
</style>

<section>
    <div class="thank-container">

        <!-- Header -->
        <div class="thank-header mb-4">
            <div style="font-size: 60px; margin-bottom:15px;">✔</div>
            <h1>Thank You!</h1>
            <p>Your order has been successfully placed.</p>
        </div>

        <!-- Main Card -->
        <div class="card-custom">

            <!-- Order Summary -->
            <h4>Order #<?= $order['id'] ?></h4>
            <p><strong>Placed on:</strong> <?= date("d M, Y H:i", strtotime($order['created_at'])) ?></p>
            <p><strong>Payment Method:</strong> <?= strtoupper($order['payment_method']) ?></p>

            <div class="table-responsive mt-3 mb-3">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th style="width:70px;">Product</th>
                            <th>Name</th>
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
                            <td><img src="uploads/products/<?= htmlspecialchars($item['p_img1']) ?>" alt="IMG" style="width:50px;height:50px;"></td>
                            <td><?= htmlspecialchars($item['p_name']) ?></td>
                            <td>₹ <?= number_format($item['price'],2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>₹ <?= number_format($total,2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-2 mb-2">
                <span>Subtotal:</span>
                <span>₹ <?= number_format($order['subtotal'],2) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Discount:</span>
                <span>₹ <?= number_format($order['discount'],2) ?></span>
            </div>
            <div class="d-flex justify-content-between fw-bold mb-4">
                <span>Grand Total:</span>
                <span>₹ <?= number_format($order['grand_total'],2) ?></span>
            </div>

            <!-- Delivery Address -->
            <h4>Delivery Address</h4>
            <p><?= htmlspecialchars($order['full_name']) ?></p>
            <p><?= htmlspecialchars($order['address1']) ?> <?= htmlspecialchars($order['address2']) ?></p>
            <p><?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?></p>
            <p>Phone: <?= htmlspecialchars($order['mobile']) ?> <?php if($order['alt_phone']) echo ' / '.htmlspecialchars($order['alt_phone']); ?></p>
            <?php if($order['notes']): ?>
                <p>Notes: <?= htmlspecialchars($order['notes']) ?></p>
            <?php endif; ?>

            <!-- Buttons -->
            <div class="mt-4">
                <a href="product.php" class="btn-custom btn-primary">Continue Shopping</a>
                <a href="invoice.php?order_id=<?= $order['id'] ?>" class="btn-custom btn-secondary">Download Invoice</a>
            </div>

        </div>
    </div>
</section>



	<!-- Footer -->
	<?php include('inc/footer.php');  ?>

	<!-- Back to top -->
	<?php include('inc/back-to-top.php');  ?>

<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<script>
		$(".js-select2").each(function(){
			$(this).select2({
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>
<!--===============================================================================================-->
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script>
		$('.js-pscroll').each(function(){
			$(this).css('position','relative');
			$(this).css('overflow','hidden');
			var ps = new PerfectScrollbar(this, {
				wheelSpeed: 1,
				scrollingThreshold: 1000,
				wheelPropagation: false,
			});

			$(window).on('resize', function(){
				ps.update();
			})
		});
	</script>
<!--===============================================================================================-->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAKFWBqlKAGCeS1rMVoaNlwyayu0e0YRes"></script>
	<script src="js/map-custom.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>