

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Shoping Cart</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
include_once("db/connection.php");
session_start();
if (!isset($_SESSION['user']['id'])) {
			header("Location: login.php");
			exit();
		}			

?>
	<!-- CSS FILES INCLUDE -->
	<?php

		include('inc/style.php');

	?>
	<style>
		
		.product-img-wrapper {
    position: relative;
    width: 60px; /* adjust size */
}

.product-img-wrapper img {
    width: 100%;
    display: block;
}

.product-img-wrapper .cross {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0,0,0,0.5);
    color: #fff;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    text-align: center;
    line-height: 24px;
    font-size: 16px;
    opacity: 0;
    transition: opacity 0.3s;
    cursor: pointer;
}

.product-img-wrapper:hover .cross {
    opacity: 1;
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


	<!-- breadcrumb -->
	<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
				Home
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<span class="stext-109 cl4">
				Shoping Cart
			</span>
		</div>
	</div>

	<?php
		include("db/connection.php");


		$user_id = $_SESSION['user']['id'];

	
		$query = "
			SELECT cart.id AS cart_id, cart.quantity, products.p_name, products.p_price, products.p_img1
			FROM cart
			JOIN products ON cart.product_id = products.p_id
			WHERE cart.user_id = ?
		";
		$stmt = $conn->prepare($query);
		$stmt->bind_param("i", $user_id);
		$stmt->execute();
		$result = $stmt->get_result();
	?>



	<!-- Shoping Cart -->
	 <?php if ($result->num_rows > 0): ?>
	<form action="checkout.php" method="post" class="bg0 p-t-75 p-b-85">
		<div class="container">
			<div class="row">
				<div class="col-lg-10 col-xl-7 m-lr-auto m-b-50">
					<div class="m-l-25 m-r--38 m-lr-0-xl">
						<div class="wrap-table-shopping-cart">
							<table class="table-shopping-cart">
								<tr class="table_head">
									<th class="column-1" style="text-align:center; vertical-align:middle;">Product</th>
									<th class="column-2" style="text-align:center; vertical-align:middle; text-indent: -25px;">Name</th>
									<th class="column-3" style="text-align:center; vertical-align:middle; text-indent: -30px;">Price</th>
									<th class="column-4" style="text-align:center; vertical-align:middle;">Quantity</th>
									<th class="column-5" style="text-align:center; vertical-align:middle; text-indent: 60px;">Total</th>
								</tr>


								<?php 
								$subtotal = 0;

								while($row = $result->fetch_assoc()):
									$cart_id = $row['cart_id'];
									$p_name = $row['p_name'];
									$p_price = $row['p_price'];
									$p_img = $row['p_img1'];
									$quantity = $row['quantity'];
									$total = $p_price * $quantity;
									$subtotal += $total;
								?>
								<tr class="table_row">
									<td class="column-1">
										<div class="product-img-wrapper">
											<a href="remove_cart.php?cart_id=<?= $cart_id ?>" class="remove-link">
												<img src="uploads/products/<?= $p_img ?>" alt="IMG">
												<span class="cross">×</span>
											</a>
										</div>
									</td>
									<td class="column-2" style="text-align:center; vertical-align:middle; text-indent: -25px;"><?= $p_name ?></td>
									<td class="column-3">$ <?= number_format($p_price, 2) ?></td>
									<td class="column-4">
										<div class="wrap-num-product flex-w m-l-auto m-r-0">
											<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m" >
												<i class="fs-16 zmdi zmdi-minus"></i>
											</div>

											<input class="mtext-104 cl3 txt-center num-product" 
												type="number" 
												name="num-product<?= $cart_id ?>" 
												value="<?= $quantity ?>" 
												data-cartid="<?= $cart_id ?>" 
												data-price="<?= $p_price ?>">

											<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-plus"></i>
											</div>
										</div>
									</td>
									<td class="column-5 total-price" id="total-<?= $cart_id ?>">
										$ <?= number_format($total, 2) ?>
									</td>
								</tr>
								<?php endwhile; ?>


								
							</table>
						</div>
						<div class="flex justify-center bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">
							<div class="flex">
								<a href="product.php" class="flex-c-m stext-101 cl2 size-118 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-5">
									Shop More
								</a>
							</div>
						</div>


					</div>
				</div>

				<div class="col-sm-10 col-lg-7 col-xl-5 m-lr-auto m-b-50">
					<div class="bor10 p-lr-40 p-t-30 p-b-40 m-l-63 m-r-40 m-lr-0-xl p-lr-15-sm">
						<h4 class="mtext-109 cl2 p-b-30">
							Cart Totals
						</h4>

						<div class="flex-w flex-t bor12 p-b-13">
							<div class="size-208">
								<span class="stext-110 cl2">
									Subtotal:
								</span>
							</div>

							<div class="size-209">
								<span class="mtext-110 cl2" id="subtotal">
									$<?= number_format($subtotal, 2) ?>
								</span>
							</div>
						</div>
						<div class="flex-w flex-t bor12 p-t-15 p-b-30">
							<div class="size-208 w-full-ssm">
								<span class="stext-110 cl2">
									Discount:
								</span>
							</div>

							<div class="size-209 p-r-18 p-r-0-sm w-full-ssm">
								<p class="stext-111 cl6 p-t-2">
									
									<?php echo"₹199.00 off on your order due to Festival season." ?>
								</p>
								
								<div class="p-t-15">
								
		
								</div>
							</div>
						</div>

						<div class="flex-w flex-t p-t-27 p-b-33">
							<div class="size-208">
								<span class="mtext-101 cl2">
									Total:
								</span>
							</div>

							<div class="size-209 p-t-1">
								<span class="mtext-110 cl2" id="grand-total">
									$<?= number_format($subtotal, 2) ?>
								</span>
							</div>
						</div>


						<button type="submit" class="flex-c-m stext-101 cl0 size-116 bg3 bor14 hov-btn3 p-lr-15 trans-04 pointer">
							Proceed to Checkout
						</button>
					</div>
				</div>
			</div>
		</div>
	</form>
	<?php else: ?>
		<!-- Empty Cart Message -->
		<div class="bg0 p-t-75 p-b-85">
			<div class="container text-center">
				<h2 class="mtext-109 cl2 p-b-20">Your Cart is Empty</h2>
				<p class="stext-113 cl6 p-b-30">Looks like you haven't added any items yet. Explore our collection and find your perfect fragrance!</p>
				<a href="product.php" class="flex-c-m stext-101 cl2 size-118 bg8 bor13 hov-btn3 p-lr-25 trans-04 pointer m-auto">
					Shop Now
				</a>
			</div>
		</div>
	<?php endif; ?>
		



	<!-- Footer -->
	<?php include('inc/footer.php');  ?>

	<!-- Back to top -->
	<?php include('inc/back-to-top.php');  ?>


	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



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
	<script src="js/main.js"></script>

<script>
(function() {
  function formatMoney(n){ return "$ " + Number(n).toFixed(2); }

  function recalcAndSync($input) {
    var qty = parseInt($input.val(), 10);
    if (isNaN(qty) || qty < 1) { qty = 1; $input.val(qty); }

    var cartId = $input.data("cartid");
    var price  = parseFloat($input.data("price")) || 0;

    // update row total immediately
    var rowTotal = price * qty;
    $("#total-" + cartId).text(formatMoney(rowTotal));

    // sync to server and update subtotal/grand total
    $.ajax({
      url: "update_cart.php",
      method: "POST",
      dataType: "json",
      data: { cart_id: cartId, quantity: qty },
      success: function(res) {
        if (res && typeof res.subtotal !== "undefined") {
          $("#subtotal").text(formatMoney(res.subtotal));
          $("#grand-total").text(formatMoney(res.grand_total || res.subtotal));
        }
      }
    });
  }

  // 1) When user types/changes manually
  $(document).on("input change", ".num-product", function() {
    recalcAndSync($(this));
  });

  // 2) When + / - buttons are clicked (template also changes the value),
  //    we read the updated value right after their handler runs.
  $(document).on("click", ".btn-num-product-up, .btn-num-product-down", function() {
    var $input = $(this).siblings(".num-product");
    setTimeout(function(){ recalcAndSync($input); }, 0);
  });
})();





</script>


</body>
</html>