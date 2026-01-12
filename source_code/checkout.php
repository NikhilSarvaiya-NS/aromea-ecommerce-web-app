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
    <style>
.payment-card {
    transition: all 0.3s ease;
    min-width: 180px;
    flex: 1 1 30%;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    background-color: #fff;
    cursor: pointer;
}

.payment-card:hover {
    border-color: #f36f21; /* hover accent color */
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.payment-card input:checked + * {
    border-color: #f36f21; /* change border on select */
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.payment-card input:checked ~ h5,
.payment-card input:checked ~ p {
    color: #222; /* dark/professional text when selected */
}

.cursor-pointer {
    cursor: pointer;
}

</style>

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

// Fetch cart items from DB
$sql = "SELECT c.id as cart_id, p.p_name, p.p_price, p.p_img1, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.p_id
        WHERE c.user_id = ? ORDER BY c.added_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$cartItems = $result->fetch_all(MYSQLI_ASSOC);

if(empty($cartItems)){
      echo "<script>
        alert('Your cart is empty! Please add some items before checkout.');
        window.location.href = 'index.php';
    </script>";
    exit;
}


$subtotal = 0;
$discount = 199;
?>

<section class="bg0 p-t-104 p-b-116">
    <div class="container">
        <div class="container mb-5">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-2" style="color:#333;">Checkout</h1>
                <p class="lead text-muted">Complete your order by providing delivery details and choosing a payment method.</p>
                <hr class="mx-auto" style="width:80px; border-top:3px solid #f36f21; margin-top:1rem;">
            </div>
        </div>

        <form action="checkout_process.php" method="post">
            <div class="row gap-4">
                <!-- Left Column: Delivery Details -->
                <div class="col-lg-6 col-md-12">
                    <div class="bor10 p-4 bg-white shadow-sm">
                        <h4 class="mtext-105 cl2 txt-center mb-4">Delivery Details</h4>
                        <div class="mb-3">
                            <label class="stext-111">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Mobile <span class="text-danger">*</span></label>
                            <input type="tel" name="mobile" class="form-control" value="<?= htmlspecialchars($user['mno']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Address Line 1 <span class="text-danger">*</span></label>
                            <input type="text" name="address1" class="form-control" placeholder="Street Address" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Address Line 2 / Landmark</label>
                            <input type="text" name="address2" class="form-control" placeholder="Optional">
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Pincode <span class="text-danger">*</span></label>
                            <input type="text" name="pincode" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Alternate Phone</label>
                            <input type="tel" name="alt_phone" class="form-control" placeholder="Optional">
                        </div>
                        <div class="mb-3">
                            <label class="stext-111">Delivery Instructions</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Optional"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary + Payment -->
                <div class="col-lg-6 col-md-12 d-flex flex-column gap-4">

                    <!-- Order Summary -->
                    <div class="bor10 p-4 bg-white shadow-sm flex-fill mb-4">
                        <h4 class="mtext-105 cl2 txt-center mb-4">Order Summary</h4>
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width:70px;">Product</th>
                                        <th>Name</th>
                                        <th style="white-space:nowrap;">Price</th>
                                        <th>Qty</th>
                                        <th style="white-space:nowrap;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($cartItems as $item):
                                        $total = $item['p_price'] * $item['quantity'];
                                        $subtotal += $total;
                                    ?>
                                    <tr>
                                        <td><img src="uploads/products/<?= htmlspecialchars($item['p_img1']) ?>" alt="IMG" style="width:50px;height:50px;"></td>
                                        <td><?= htmlspecialchars($item['p_name']) ?></td>
                                        <td>₹ <?= number_format($item['p_price'],2) ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td>₹ <?= number_format($total,2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between mt-3">
                            <span class="stext-110">Subtotal:</span>
                            <span class="mtext-110">₹ <?= number_format($subtotal,2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="stext-110">Discount:</span>
                            <span class="mtext-110">₹ <?= number_format($discount,2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-2">
                            <span class="stext-110">Grand Total:</span>
                            <span class="mtext-110">₹ <?= number_format($subtotal - $discount,2) ?></span>
                        </div>
                        <!-- View Cart Button (inside Order Summary box) -->
                        <div class="mt-4">
                            <a href="cart.php" class="w-100 flex-c-m stext-101 cl0 size-121 bg3 bor1 hov-btn3 trans-04 pointer text-center text-decoration-none">
                                View Cart
                            </a>
                        </div>

                    </div>
                    


<!-- Payment Method -->
<div class="bor10 p-4 bg-white shadow-sm flex-fill">
    <h4 class="mtext-105 cl2 txt-center mb-2">Payment Method</h4>
    <p class="stext-111 txt-center mb-4">Choose your preferred payment method. You can pay online securely or opt for cash on delivery.</p>

    <div class="d-flex flex-wrap justify-content-between gap-3">

        <!-- COD -->
        <label class="payment-card border rounded p-4 text-center flex-fill cursor-pointer">
            <input type="radio" name="payment_method" value="cod" class="d-none" checked>
            <img src="images/icons/cod.png" alt="COD" style="width:50px; height:50px;" class="mb-2">
            <h5 class="stext-111 mb-1">Cash on Delivery</h5>
            <p class="stext-111 small">Pay with cash when your order is delivered to your doorstep.</p>
        </label>

        <!-- Card -->
        <label class="payment-card border rounded p-4 text-center flex-fill cursor-pointer">
            <input type="radio" name="payment_method" value="card" class="d-none">
            <img src="images/icons/bank.png" alt="Card" style="width:50px; height:50px;" class="mb-2">
            <h5 class="stext-111 mb-1">Credit / Debit Card</h5>
            <p class="stext-111 small">Pay securely using your Visa, MasterCard, or Rupay card.</p>
        </label>

        <!-- UPI / Net Banking -->
        <label class="payment-card border rounded p-4 text-center flex-fill cursor-pointer">
            <input type="radio" name="payment_method" value="upi" class="d-none">
            <img src="images/icons/netbanking.png" alt="UPI" style="width:50px; height:50px;" class="mb-2">
            <h5 class="stext-111 mb-1">UPI / Net Banking</h5>
            <p class="stext-111 small">Pay quickly using UPI apps or internet banking from your bank account.</p>
        </label>
    </div>
</div>



                </div>

                <!-- Full-width Place Order -->
                <div class="col-12 mt-4">
                    <button type="submit" class="w-100 flex-c-m stext-101 cl0 size-121 bg3 bor1 hov-btn3 trans-04 pointer">
                        Place Order
                    </button>
                </div>

            </div>
        </form>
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