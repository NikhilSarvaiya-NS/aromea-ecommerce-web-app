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
		<!-- SESSION_WORK -->
	<?php
	session_start();

	$errors = isset($_SESSION['login_errors']) ? $_SESSION['login_errors'] : [];
	$old = isset($_SESSION['login_old']) ? $_SESSION['login_old'] : [];
	
	?>
	<style>
		.error-text {
			display: block;
			position: absolute;
			left: 5px; /* aligns with input text */
			bottom: -16px; /* close to the input */
			color: #ff4d4f;
			font-size: 12px; /* smaller text */
			font-weight: 400;
			letter-spacing: 0.3px;
		}

		.input-error {
			border: 1px solid #ff4d4f !important;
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

	<!-- Title page -->
	<section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url('images/elegant-skin-care-banner-design.jpg');">
		<h2 class="ltext-105 cl0 txt-center">
			Login
		</h2>
	</section>	


	<!-- Content page -->
	<section class="bg0 p-t-104 p-b-116">
	<div class="container">
		<div class="flex-w flex-tr">
			<!-- LEFT: Login Form -->
			<div class="size-210 bor10 p-lr-70 p-t-55 p-b-70 p-lr-15-lg w-full-md">
				<form action="login_process.php" method="post">
					<h4 class="mtext-105 cl2 txt-center p-b-30">
						Login To Your Account
					</h4>

					<!-- Email or Username -->

					<div class="bor8 m-b-20 how-pos4-parent" style="position: relative;">
						<input class="stext-111 cl2 plh3 size-116 p-l-62 p-r-30 <?php echo isset($errors['email_or_username']) ? 'input-error' : ''; ?>" 
							type="text" name="email_or_username" placeholder="Email OR Username" 
							value="<?php echo isset($old['email_or_username']) ? htmlspecialchars($old['email_or_username']) : ''; ?>">

						<img class="how-pos4 pointer-none" src="images/icons/email.png" alt="ICON" style="width: 20px; height: 20px;">

						<?php if(isset($errors['email_or_username'])): ?>
							<span class="error-text">• <?php echo $errors['email_or_username']; ?></span>
						<?php endif; ?>
					</div>

					<!-- Password -->
					
					<div class="bor8 m-b-20 how-pos4-parent" style="position: relative;">
						<input class="stext-111 cl2 plh3 size-116 p-l-62 p-r-30 <?php echo isset($errors['password']) ? 'input-error' : ''; ?>" 
							type="text" name="password" placeholder="Password" >

						<img class="how-pos4 pointer-none" src="images/icons/icon-lock.png" alt="ICON" style="width: 20px; height: 20px;">

						<?php if(isset($errors['password'])): ?>
							<span class="error-text">• <?php echo $errors['password']; ?></span>
						<?php endif; ?>
					</div>

					<!-- Submit -->
					<button class="flex-c-m stext-101 cl0 size-121 bg3 bor1 hov-btn3 p-lr-15 trans-04 pointer">
						Login
					</button>

					<!-- Optional Link -->
					<div class="txt-center p-t-30">
						<span class="stext-115 cl6">Don't have an account?</span>
						<a href="registration.php" class="cl1 stext-115">Register here</a>
					</div>
				</form>
			</div>

			<?php
			unset($errors);
			unset($old);
			unset($_SESSION['login_errors']);
			unset($_SESSION['login_old']);
			?>


			<!-- RIGHT: Login Info -->
			<div class="size-210 bor10 flex-w flex-col-m p-lr-93 p-tb-30 p-lr-15-lg w-full-md">
	
	<!-- Secure Access -->
	<div class="flex-w w-full p-b-42">
		<span class="fs-18 cl5 txt-center size-211">
			<img src="images/icons/encrypte.png" alt="Icon" style="width: 20px; height: 20px;">
		</span>

		<div class="size-212 p-t-2">
			<span class="mtext-110 cl2">
				Secure Login
			</span>

			<p class="stext-115 cl6 size-213 p-t-18">
				Your login credentials are encrypted using industry-standard security protocols for maximum protection.
			</p>
		</div>
	</div>

	<!-- Privacy -->
	<div class="flex-w w-full p-b-42">
		<span class="fs-18 cl5 txt-center size-211">
			<img src="images/icons/privacy.png" alt="Icon" style="width: 20px; height: 20px;">
		</span>

		<div class="size-212 p-t-2">
			<span class="mtext-110 cl2">
				Privacy Commitment
			</span>

			<p class="stext-115 cl6 size-213 p-t-18">
				We never store your password in plain text. Your privacy and data security are our top priorities.
			</p>
		</div>
	</div>

	<!-- Support -->
	<div class="flex-w w-full">
		<span class="fs-18 cl5 txt-center size-211">
			<img src="images/icons/support.png" alt="Icon" style="width: 20px; height: 20px;">
		</span>

		<div class="size-212 p-t-2">
			<span class="mtext-110 cl2">
				Customer Support
			</span>

			<p class="stext-115 cl1 size-213 p-t-18">
				Need Any Help? Please go to contact page... 
			</p>
		</div>
	</div>
</div>

		</div>
	</div>
</section>

	
	
	<!-- Map -->
	<div class="map">
		<div class="size-303" id="google_map" data-map-x="40.691446" data-map-y="-73.886787" data-pin="images/icons/pin.png" data-scrollwhell="0" data-draggable="1" data-zoom="11"></div>
	</div>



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