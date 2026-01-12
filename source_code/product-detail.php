<?php

	include("db/connection.php");
		
		$pid=$_GET['pid'];


		$q="SELECT * FROM products,categories WHERE p_cat_id=cat_id AND p_id=".$pid;

		$res=mysqli_query($conn,$q);

		$row=mysqli_fetch_assoc($res);

		extract($row);
?>



<!DOCTYPE html>
<html lang="en">
<head>
	<title>Product Detail</title>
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

	<!-- breadcrumb -->
	<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
				Home
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<a href="product.php" class="stext-109 cl8 hov-cl1 trans-04">
				<?php
					echo $cat_name;
				?>
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<span class="stext-109 cl4">
				<?php
					echo $p_name;
				?>
			</span>
		</div>
	</div>
		

	<!-- Product Detail -->
	<section class="sec-product-detail bg0 p-t-65 p-b-60">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-lg-7 p-b-30">
					<div class="p-l-25 p-r-30 p-lr-0-lg">
						<div class="wrap-slick3 flex-sb flex-w">
							<div class="wrap-slick3-dots"></div>
							<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

							<div class="slick3 gallery-lb">
								<div class="item-slick3" data-thumb="uploads/products/<?php echo $p_img1?>">
									<div class="wrap-pic-w pos-relative">
										<img src="uploads/products/<?php echo $p_img1?>" alt="IMG-PRODUCT">

										<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" href="uploads/products/<?php echo $p_img1?>">
											<i class="fa fa-expand"></i>
										</a>
									</div>
								</div>
						<?php if (!empty($p_img2)) { ?>
							<div class="item-slick3" data-thumb="uploads/products/<?php echo $p_img2; ?>">
								<div class="wrap-pic-w pos-relative">
									<img src="uploads/products/<?php echo $p_img2; ?>" alt="IMG-PRODUCT">

									<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" 
									href="uploads/products/<?php echo $p_img2; ?>">
										<i class="fa fa-expand"></i>
									</a>
								</div>
							</div>
							<?php } ?>

							<?php if (!empty($p_img3)) { ?>
							<div class="item-slick3" data-thumb="uploads/products/<?php echo $p_img3; ?>">
								<div class="wrap-pic-w pos-relative">
									<img src="uploads/products/<?php echo $p_img3; ?>" alt="IMG-PRODUCT">

									<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" 
									href="uploads/products/<?php echo $p_img3; ?>">
										<i class="fa fa-expand"></i>
									</a>
								</div>
							</div>
							<?php } ?>

							</div>
						</div>
					</div>
				</div>
					
				<div class="col-md-6 col-lg-5 p-b-30">
					<div class="p-r-50 p-t-5 p-lr-0-lg">
						<h4 class="mtext-105 cl2 js-name-detail p-b-14">
							<?php
									echo $p_name;
							?>

						</h4>

						<span class="mtext-106 cl2">
							<?php
									echo $p_price;
							?> ₹
						</span>

						<p class="stext-102 cl3 p-t-23">
							<?php
									echo $p_description;
							?>
						</p>
						
			
						<div class="p-t-33">
							<div class="flex-w flex-r-m p-b-10">
								<div class="size-203 flex-c-m respon6">
									Brand :
								</div>
								<div class="size-204 respon6-next">
									<span class="stext-105 cl6">
										<?php echo $p_brand; ?> 
									</span>
								</div>
							</div>
							<div class="flex-w flex-r-m p-b-10">
								<div class="size-203 flex-c-m respon6">
									Season :
								</div>
								<div class="size-204 respon6-next">
									<span class="stext-105 cl6">
										<?php echo $season; ?> 
									</span>
								</div>
							</div>
							<div class="flex-w flex-r-m p-b-10">
								<div class="size-203 flex-c-m respon6">
									Quantity :
								</div>
								<div class="size-204 respon6-next">
									<span class="stext-105 cl6">
										<?php echo $p_volume_ml; ?> ml
									</span>
								</div>
							</div>
							<div class="flex-w flex-r-m p-b-10">
								<div class="size-203 flex-c-m respon6">
									Gender :
								</div>
								<div class="size-204 respon6-next">
									<span class="stext-105 cl6">
										<?php echo $p_gender; ?>
									</span>
								</div>
							</div>
							
							



							<form action="add_cart.php" method="POST">
								<input type="hidden" name="pid" value="<?php echo $p_id; ?>">

								<div class="flex-w flex-r-m p-b-10">
									<div class="size-204 flex-w flex-m respon6-next">
										<div class="wrap-num-product flex-w m-r-20 m-tb-10">
											<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m" onclick="decrease()">
												<i class="fs-16 zmdi zmdi-minus"></i>
											</div>

											<input class="mtext-104 cl3 txt-center num-product" type="number" name="quantity" value="1" min="1">

											<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m" onclick="increase()">
												<i class="fs-16 zmdi zmdi-plus"></i>
											</div>
										</div>
										
										<button type="submit" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail">
											Add to cart
										</button>
										
									</div>
								</div>
							</form>
	
						</div>

<!-- 						                                                                                                                              
						<div class="flex-w flex-m p-l-100 p-t-40 respon7">
							<div class="flex-m bor9 p-r-10 m-r-11">
								<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 js-addwish-detail tooltip100" data-tooltip="Add to Wishlist">
									<i class="zmdi zmdi-favorite"></i>
								</a>
							</div>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Facebook">
								<i class="fa fa-facebook"></i>
							</a>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Twitter">
								<i class="fa fa-twitter"></i>
							</a>

							<a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100" data-tooltip="Google Plus">
								<i class="fa fa-google-plus"></i>
							</a>
						</div>
					</div> -->
				</div>
			</div>
			<!-- Centered Tab Section -->
			<div class="d-flex justify-content-center align-items-center w-100" style="min-height: 80vh;">
				<div class="bor10 m-t-50 p-t-43 p-b-40" style="max-width: 900px; width: 100%; text-align: center;">
					<!-- Tab01 -->
					<div class="tab01">
						<!-- Nav tabs -->
						<ul class="nav nav-tabs justify-content-center" role="tablist">
							<li class="nav-item p-b-10">
								<a class="nav-link active" data-toggle="tab" href="#description" role="tab">Description</a>
							</li>
							<li class="nav-item p-b-10">
								<a class="nav-link" data-toggle="tab" href="#information" role="tab">Additional information</a>
							</li>
							<li class="nav-item p-b-10">
								<a class="nav-link" data-toggle="tab" href="#reviews" role="tab">Reviews</a>
							</li>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content p-t-43">
							<!-- Description -->
							<div class="tab-pane fade show active" id="description" role="tabpanel">
								<div class="how-pos2 p-lr-15-md">
									<p class="stext-102 cl6">
										<?php echo !empty($p_long_description) ? $p_long_description : '-'; ?>
									</p>
								</div>
							</div>

							<!-- Additional Information -->
							<div class="tab-pane fade" id="information" role="tabpanel">
								<div class="row justify-content-center">
									<div class="col-sm-10 col-md-8 col-lg-6">
										<ul class="p-lr-28 p-lr-15-sm text-left">
											<li class="flex-w flex-t p-b-7">
												<div class="stext-102 cl3 size-205">Fragrance Family:</div>
												<div class="stext-102 cl6 size-206">
													<?php echo !empty($p_fragrance_family) ? $p_fragrance_family : '-'; ?>
												</div>
											</li>
											<li class="flex-w flex-t p-b-7">
												<div class="stext-102 cl3 size-205">Top Notes:</div>
												<div class="stext-102 cl6 size-206">
													<?php echo !empty($p_top_notes) ? $p_top_notes : '-'; ?>
												</div>
											</li>
											<li class="flex-w flex-t p-b-7">
												<div class="stext-102 cl3 size-205">Middle Notes:</div>
												<div class="stext-102 cl6 size-206">
													<?php echo !empty($p_middle_notes) ? $p_middle_notes : '-'; ?>
												</div>
											</li>
											<li class="flex-w flex-t p-b-7">
												<div class="stext-102 cl3 size-205">Base Notes:</div>
												<div class="stext-102 cl6 size-206">
													<?php echo !empty($p_base_notes) ? $p_base_notes : '-'; ?>
												</div>
											</li>
											<li class="flex-w flex-t p-b-7">
												<div class="stext-102 cl3 size-205">Longevity:</div>
												<div class="stext-102 cl6 size-206">
													<?php echo !empty($p_longevity) ? $p_longevity : '-'; ?>
												</div>
											</li>
											<li class="flex-w flex-t p-b-7">
												<div class="stext-102 cl3 size-205">Sillage:</div>
												<div class="stext-102 cl6 size-206">
													<?php echo !empty($p_sillage) ? $p_sillage : '-'; ?>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>

							<!-- Reviews -->
							<div class="tab-pane fade" id="reviews" role="tabpanel">
								<div class="row justify-content-center">
									<div class="col-sm-10 col-md-8 col-lg-6">
										<div class="p-b-30 m-lr-15-sm text-left">
											<?php
											$reviews = $conn->query("SELECT * FROM reviews WHERE product_id = $p_id ORDER BY created_at DESC LIMIT 3");
											if ($reviews->num_rows > 0) {
												while ($r = $reviews->fetch_assoc()) {
													$rating = intval($r['rating']);
											?>
													<div class="flex-w flex-t p-b-68">
														<div class="size-207">
															<div class="flex-w flex-sb-m p-b-17">
																<span class="mtext-107 cl2 p-r-20"><?php echo $r['name']; ?></span>
																<span class="fs-18 cl11">
																	<?php
																	for ($i = 1; $i <= 5; $i++) {
																		echo $i <= $rating
																			? '<i class="zmdi zmdi-star"></i>'
																			: '<i class="zmdi zmdi-star-outline"></i>';
																	}
																	?>
																</span>
															</div>
															<p class="stext-102 cl6"><?php echo $r['review']; ?></p>
														</div>
													</div>
											<?php
												}
											} else {
												echo '
												<div class="flex-c-m p-t-40 p-b-40 bg8 bor13 text-center">
													<p class="stext-102 cl6">No reviews yet — be the first to share your thoughts 💬</p>
												</div>';
											}
											?>

											<hr>

											<!-- Add Review Form -->
											<form class="w-full" method="POST" action="add_review.php">
												<input type="hidden" name="product_id" value="<?php echo $p_id; ?>">

												<h5 class="mtext-108 cl2 p-b-7">Add a review</h5>
												<p class="stext-102 cl6">Your email address will not be published. Required fields are marked *</p>

												<div class="flex-w flex-m p-t-50 p-b-23">
													<span class="stext-102 cl3 m-r-16">Your Rating</span>
													<span class="wrap-rating fs-18 cl11 pointer" id="rating-stars">
														<i class="item-rating zmdi zmdi-star-outline" data-value="1"></i>
														<i class="item-rating zmdi zmdi-star-outline" data-value="2"></i>
														<i class="item-rating zmdi zmdi-star-outline" data-value="3"></i>
														<i class="item-rating zmdi zmdi-star-outline" data-value="4"></i>
														<i class="item-rating zmdi zmdi-star-outline" data-value="5"></i>
														<input class="dis-none" type="number" name="rating" id="rating" value="0" required>
													</span>
												</div>

												<div class="row p-b-25">
													<div class="col-12 p-b-5">
														<label class="stext-102 cl3" for="review">Your review *</label>
														<textarea class="size-110 bor8 stext-102 cl2 p-lr-20 p-tb-10" id="review" name="review" required></textarea>
													</div>

													<div class="col-sm-6 p-b-5">
														<label class="stext-102 cl3" for="name">Name *</label>
														<input class="size-111 bor8 stext-102 cl2 p-lr-20" id="name" type="text" name="name" required>
													</div>

													<div class="col-sm-6 p-b-5">
														<label class="stext-102 cl3" for="email">Email *</label>
														<input class="size-111 bor8 stext-102 cl2 p-lr-20" id="email" type="email" name="email" required>
													</div>
												</div>

												<button type="submit" class="flex-c-m stext-101 cl0 size-112 bg7 bor11 hov-btn3 p-lr-15 trans-04 m-b-10">
													Submit
												</button>
											</form>

										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>

		</div>

		<div class="bg6 flex-c-m flex-w size-302 m-t-73 p-tb-15">
			<span class="stext-107 cl6 p-lr-25">
				For [Gender] : <?php echo $p_gender; ?>
			</span>

			<span class="stext-107 cl6 p-lr-25">
				<?php
				if($season=="All")
				{
					echo "Best For : All Seasons"; 
				}
				else
				{
					echo "Best For : $season Season";

				}
				?>
				
			</span>
			<span class="stext-107 cl6 p-lr-25">
				Category : <?php echo $cat_name; ?>
			</span>
			
		</div>
	</section>

	<?php

	// Related Product
	$current_product_id = $p_id; 

	$sql_related = "SELECT * FROM products 
					WHERE p_cat_id = '$p_cat_id' AND p_id != '$current_product_id' AND p_status=1
					ORDER BY RAND() 
					LIMIT 8"; // Show max 8 related products

	$res_related = mysqli_query($conn, $sql_related);
	if ($res_related && mysqli_num_rows($res_related) > 0):
	?>

	<section class="sec-relate-product bg0 p-t-45 p-b-105">
		<div class="container">
			<div class="p-b-45">
				<h3 class="ltext-106 cl5 txt-center">
					Related Products
				</h3>
			</div>

			<div class="wrap-slick2">
				<div class="slick2">

				<?php while($row_rel = mysqli_fetch_assoc($res_related)):
					extract($row_rel);
				?>
					<div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
						<div class="block2">
							<div class="block2-pic hov-img0">
								<img src="uploads/products/<?= $p_img1 ?>" alt="<?= $p_img1 ?>">

								<a href="#" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1"
								data-id="<?= $p_id ?>"
								data-name="<?= $p_name ?>"
								data-gender="<?= $p_gender ?>"
								data-season="<?= $season ?>"
								data-price="<?= $p_price ?>"
								data-brand="<?= $p_brand ?>"
								data-vol="<?= $p_volume_ml ?>"
								data-des="<?= $p_description ?>"
								data-img1="uploads/products/<?= $p_img1 ?>"
								data-img2="uploads/products/<?= $p_img2 ?>"
								data-img3="uploads/products/<?= $p_img3 ?>"
								>
									Quick View
								</a>
							</div>

							<div class="block2-txt flex-w flex-t p-t-14">
								<div class="block2-txt-child1 flex-col-l ">
									<a href="product-detail.php?pid=<?= $p_id ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
										<?= $p_name ?>
									</a>

									<span class="stext-105 cl3">
										$<?= $p_price ?>
									</span>
								</div>

								<div class="block2-txt-child2 flex-r p-t-3">
									<a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
										<img class="icon-heart1 dis-block trans-04" src="images/icons/icon-heart-01.png" alt="ICON">
										<img class="icon-heart2 dis-block trans-04 ab-t-l" src="images/icons/icon-heart-02.png" alt="ICON">
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php endwhile; ?>

				</div>
			</div>
		</div>
	</section>
		<?php endif; // hide section if no related products ?>
		

	<!-- Footer -->
	<?php include('inc/footer.php');  ?>

	<!-- Back to top -->
	<?php include('inc/back-to-top.php');  ?>

	<!-- Modal1 --><?php include('inc/single.php');  ?>


	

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
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/slick/slick.min.js"></script>
	<script src="js/slick-custom.js"></script>
<!--===============================================================================================-->
	<script src="vendor/parallax100/parallax100.js"></script>
	<script>
        $('.parallax100').parallax100();
	</script>
<!--===============================================================================================-->
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
	<script>
		$('.gallery-lb').each(function() { // the containers for all your galleries
			$(this).magnificPopup({
		        delegate: 'a', // the selector for gallery item
		        type: 'image',
		        gallery: {
		        	enabled:true
		        },
		        mainClass: 'mfp-fade'
		    });
		});
	</script>
<!--===============================================================================================-->
	<script src="vendor/isotope/isotope.pkgd.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/sweetalert/sweetalert.min.js"></script>
	<script>
		$('.js-addwish-b2, .js-addwish-detail').on('click', function(e){
			e.preventDefault();
		});

		$('.js-addwish-b2').each(function(){
			var nameProduct = $(this).parent().parent().find('.js-name-b2').php();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");

				$(this).addClass('js-addedwish-b2');
				$(this).off('click');
			});
		});

		$('.js-addwish-detail').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').php();

			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");

				$(this).addClass('js-addedwish-detail');
				$(this).off('click');
			});
		});

		/*---------------------------------------------*/

		$('.js-addcart-detail').each(function(){
			var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').php();
			$(this).on('click', function(){
				swal(nameProduct, "is added to cart !", "success");
			});
		});
	
	</script>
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
		document.querySelectorAll('.js-show-modal1').forEach(button => {
			button.addEventListener('click', function (e) {
				e.preventDefault();

				// Get data from clicked button
				const id = this.getAttribute('data-id');
				const brand = this.getAttribute('data-brand');
				const season = this.getAttribute('data-season');
				const gender = this.getAttribute('data-gender');
				const name = this.getAttribute('data-name');
				const price = this.getAttribute('data-price');
				const des = this.getAttribute('data-des');
				const img1 = this.getAttribute('data-img1');
				const img2 = this.getAttribute('data-img2');
				const img3 = this.getAttribute('data-img3');
				const vol = this.getAttribute('data-vol');

			

				

				

				// Dynamically set the View Details link
				document.getElementById('modal-product-viewdetails').href = 'product-detail.php?pid=' + id;

				// Update modal elements

				document.getElementById('modal-product-name').textContent = name;
				document.getElementById('modal-product-brand').textContent = brand;
				document.getElementById('modal-product-gender').textContent = gender;
				document.getElementById('modal-product-price').textContent = price;
				document.getElementById('modal-product-des').textContent = des;
				document.getElementById('modal-product-vol').textContent = vol;
				document.getElementById('modal-product-img1').src = img1;
				document.getElementById('modal-expand1').href = img1;

				document.getElementById('modal-product-img2').src = img2;
				document.getElementById('modal-expand2').href = img2;

				document.getElementById('modal-product-img3').src = img3;
				document.getElementById('modal-expand3').href = img3;

				

				
			});
			});
	</script>
	<script>
const stars = document.querySelectorAll('#rating-stars .item-rating');
const ratingInput = document.getElementById('rating');

stars.forEach(star => {
    star.addEventListener('click', () => {
        const value = parseInt(star.getAttribute('data-value'));
        ratingInput.value = value;

        // highlight stars
        stars.forEach((s, i) => {
            s.classList.remove('zmdi-star', 'cl11');
            s.classList.add('zmdi-star-outline');
            if (i < value) {
                s.classList.remove('zmdi-star-outline');
                s.classList.add('zmdi-star', 'cl11');
            }
        });
    });
});
</script>

</body>
</html>