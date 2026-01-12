<!DOCTYPE html>
<html lang="en">
<head>
	<title>About</title>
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

	<!-- Title page -->
	<section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url('images/elegant-skin-care-banner-design (4).jpg');">
		<h2 class="ltext-105 cl0 txt-center">
			About
		</h2>
	</section>	


	<!-- Content page -->
	<section class="bg0 p-t-75 p-b-120">
		<div class="container">
			<div class="row p-b-148">
				<div class="col-md-7 col-lg-8">
					<div class="p-t-7 p-r-85 p-r-15-lg p-r-0-md">
						<h3 class="mtext-111 cl2 p-b-16">
							Our Story
						</h3>

						<p class="stext-113 cl6 p-b-26">
							Aromea began with a simple dream — to create perfumes that touch the heart and define individuality. From the very first spark of inspiration, we wanted to craft fragrances that blend art, science, and emotion into a single experience. Every note, every drop, and every detail of our perfumes tells a story — of elegance, purity, and timeless beauty. What started as a small idea soon grew into a mission to make luxury accessible without losing authenticity.
						</p>

						<p class="stext-113 cl6 p-b-26">
							Each fragrance at Aromea is born from imagination and crafted with care. We draw inspiration from nature, culture, and memories to create perfumes that connect deeply with your senses. Our expert perfumers carefully balance top, heart, and base notes to ensure that every scent evolves gracefully, leaving a lasting impression. From floral freshness to warm, woody undertones — every fragrance captures a unique personality and emotion.
						</p>

						<p class="stext-113 cl6 p-b-26">
							Behind every bottle lies our passion for quality and creativity. We believe a perfume is not just something you wear; it becomes a part of who you are. Aromea is for those who appreciate beauty in simplicity and elegance in every moment. Our journey continues with one goal — to create fragrances that remind you of special moments, make you feel confident, and help you express your true self with every spritz.
						</p>
					</div>
				</div>

				<div class="col-11 col-md-5 col-lg-4 m-lr-auto">
					<div class="how-bor1 ">
						<div class="hov-img0">
							<img src="images/william-bout-TY4QMCrS6P4-unsplash.jpg" alt="IMG">
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="order-md-2 col-md-7 col-lg-8 p-b-30">
					<div class="p-t-7 p-l-85 p-l-15-lg p-l-0-md">
						<h3 class="mtext-111 cl2 p-b-16">
							Our Philosophy
						</h3>

						<p class="stext-113 cl6 p-b-26">
							At Aromea, perfume is more than just a fragrance — it is a language of emotions. Our philosophy is built on the belief that every scent has the power to tell a story, lift your spirit, and define your mood. That’s why we focus on creating perfumes that blend luxury, comfort, and individuality. Each fragrance is a piece of art, designed not only to smell divine but also to connect with your inner world.
						</p>

						
							<p class="stext-113 cl6 p-b-26">
								We use only high-quality, cruelty-free ingredients sourced responsibly from trusted suppliers. Every product is crafted with care using modern blending techniques and strict quality standards to ensure purity and long-lasting performance. From packaging to formulation, every element of Aromea reflects our dedication to excellence and sustainability. We believe that true luxury should never harm nature — it should celebrate it.
							</p>

							<span class="stext-113 cl6 p-b-26">
								Our vision is to bring the magic of fine perfumery to everyone. We want Aromea to be remembered not just for its fragrances, but for the feeling it creates — the feeling of elegance, confidence, and grace. With every perfume we make, we aim to inspire you to embrace your individuality, cherish your memories, and express yourself through the power of scent. Because at Aromea, fragrance is not just an accessory — it’s an experience that defines your story.
							</span>
						
					</div>
				</div>

				<div class="order-md-1 col-11 col-md-5 col-lg-4 m-lr-auto p-b-30">
					<div class="how-bor2">
						<div class="hov-img0">
							<img src="images/yixian-zhao-q7iZCOXGOWY-unsplash.jpg" alt="IMG">
						</div>
					</div>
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
	<script src="js/main.js"></script>
	
</body>
</html>