
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Product</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- CSS FILES INCLUDE -->
	<?php

		include('inc/style.php');

		include("db/connection.php");

		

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
	
	<!-- wishlist css -->
	 <style>
		/* Base state */
			.btn-addwish-b2 .icon-heart2 {
				display: none;
			}

			/* Hover: show filled heart if NOT wishlisted */
			.btn-addwish-b2:hover .icon-heart1 {
				display: none;
			}
			.btn-addwish-b2:hover .icon-heart2 {
				display: block;
			}

			/* If product is already wishlisted */
			.btn-addwish-b2.wishlisted .icon-heart1 {
				display: none; /* hide border heart */
			}
			.btn-addwish-b2.wishlisted .icon-heart2 {
				display: block; /* show filled heart */
			}

			/* Hover on wishlisted: show border heart temporarily */
			.btn-addwish-b2.wishlisted:hover .icon-heart1 {
				display: block;
				position: absolute;
			}
			.btn-addwish-b2.wishlisted:hover .icon-heart2 {
				display: none;
			}

	 </style>



    <?php


        $filter = $_GET['filter'] ?? ''; 

        // Map the filter to the database field
        $where_clause = "WHERE p_status = 1"; // default: all products

        if ($filter === 'Male') {
            $where_clause .= " AND p_gender = 'Male'";
        } elseif ($filter === 'Female') {
            $where_clause .= " AND p_gender = 'Female'";
        } elseif ($filter === 'Summer') {
            $where_clause .= " AND season = 'Summer' OR season= 'All' ";
        } elseif ($filter === 'Winter') {
            $where_clause .= " AND season = 'Winter' OR season= 'All' ";
        } elseif ($filter === 'Monsoon') {
            $where_clause .= " AND season = 'Monsoon' OR season= 'All' ";
        }
        ?>




        <!-- Product -->
        <div class="bg0 m-t-23 p-b-140">
            <div class="container">

                <!-- Centered Title -->
                <div style="text-align: center; margin: 60px 0 40px 0;">
                    <h2 style="
                        font-size: 42px;
                        font-weight: 800;
                        color: #111; /* dark professional color */
                        margin: 0;
                        letter-spacing: 1px;
                    ">
                        <?php
                        if ($filter === 'Male') echo "Men Collection";
                        elseif ($filter === 'Female') echo "Women Collection";
                        elseif ($filter === 'Summer') echo "Summer Collection";
                        elseif ($filter === 'Winter') echo "Winter Collection";
                        elseif ($filter === 'Monsoon') echo "Monsoon Collection";
                        else echo "All Products";
                        ?>
                    </h2>
                </div>

                <!-- Existing flex-w row -->
                <div class="flex-w flex-sb-m p-b-40">
                    
                </div>

			<div class="row isotope-grid">

						<?php
								$p_q = "SELECT * FROM products
                                        JOIN categories ON products.p_cat_id = categories.cat_id 
                                        $where_clause";


								$p_res=mysqli_query($conn,$p_q);

								while($p_row=mysqli_fetch_assoc($p_res))
								{
						?>

								
								<?php
									$cat_name=strtolower(str_replace(' ','-',$p_row['cat_name']));
								?>
								<div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item <?php echo $cat_name ?>">
									
								<div class="block2">
									<div class="block2-pic hov-img0">

									
									<img src="uploads/products/<?php echo $p_row['p_img1']; ?>" alt="IMG-PRODUCT" >

										<a href="#" 
											class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1"
											data-id="<?php echo $p_row['p_id']; ?>"
											data-name="<?php echo $p_row['p_name']; ?>"
											data-price="<?php echo $p_row['p_price']; ?>"
											data-brand="<?php echo $p_row['p_brand']; ?>"
											data-season="<?php echo $p_row['season']; ?>"
											data-gender="<?php echo $p_row['p_gender']; ?>"
											data-des="<?php echo $p_row['p_description']; ?>"
											data-vol="<?php echo $p_row['p_volume_ml']; ?>"
											data-img1="<?php echo "uploads/products/".$p_row['p_img1']; ?>"
											data-img2="<?php echo "uploads/products/".$p_row['p_img2']; ?>"
											data-img3="<?php echo "uploads/products/".$p_row['p_img3']; ?>"
											>
											Quick View
											</a>

									</div>

									<div class="block2-txt flex-w flex-t p-t-14">
										<div class="block2-txt-child1 flex-col-l ">
											<a href="product-detail.php?pid=<?php echo $p_row['p_id'];?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
												<?php echo $p_row['p_name']; ?>
											</a>

											<span class="stext-105 cl3">
												$
												<?php echo $p_row['p_price']; ?>
											</span>
											
										</div>
							<div class="block2-txt-child2 flex-r p-t-3">
								<?php
								$product_id = (int)$p_row['p_id'];
								$user_id = $_SESSION['user']['id'] ?? 0;
								$isWishlisted = false;

								if ($user_id) {
									$res = mysqli_query($conn, "SELECT 1 FROM wishlist WHERE user_id=$user_id AND product_id=$product_id LIMIT 1");
									$isWishlisted = mysqli_num_rows($res) > 0;
								}

								$action = $isWishlisted ? 'remove' : 'add';
								?>
								<a href="wishlist_process.php?action=<?= $action ?>&product_id=<?= $product_id ?>" 
								class="btn-addwish-b2 dis-block pos-relative <?= $isWishlisted ? 'wishlisted' : '' ?>"
								data-action="<?= $action ?>"
								data-product-id="<?= $product_id ?>">
									<img class="icon-heart1 dis-block trans-04" src="images/icons/icon-heart-01.png" alt="ICON">
									<img class="icon-heart2 dis-block trans-04" src="images/icons/icon-heart-02.png" alt="ICON">
								</a>
							</div>


									</div>
								</div>
							</div>



						<?php			
								}

						?>
			</div>

			<!-- Load more -->
			<div class="flex-c-m flex-w w-full p-t-45">
				<a href="#" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
					Load More
				</a>
			</div>
		</div>
	</div>
		<!-- Quick view -->
	<?php include('inc/single.php');  ?>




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
			var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");

				$(this).addClass('js-addedwish-b2');
				$(this).off('click');
			});
		});

		$('.js-addwish-detail').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();

			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");

				$(this).addClass('js-addedwish-detail');
				$(this).off('click');
			});
		});

		/*---------------------------------------------*/

		$('.js-addcart-detail').each(function(){
			var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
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



			</script>


</body>
</html>