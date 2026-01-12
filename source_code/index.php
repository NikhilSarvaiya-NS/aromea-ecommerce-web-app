<!DOCTYPE html>
<html lang="en">
<head>
	<title>Home</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">


	<!-- CSS FILES INCLUDE -->
	<?php

		include('inc/style.php');

	?>

</head>
<body class="animsition">
	
	<!-- Header -->
	<header>
		<!-- Header desktop -->
		<?php include('inc/header.php');  ?>
		<!-- Header Mobile -->
		<?php include('inc/mobile-header.php');  ?>
		<!-- Modal Search -->
		<?php include('inc/search.php');  ?>
	<!-- Cart -->
	<?php include('inc/cart.php');  ?>
		

	<!-- Slider -->
<section class="section-slide">
    <div class="wrap-slick1">
        <div class="slick1">
            <?php
            include_once("db/connection.php"); // Make sure path is correct

            // Fetch active sliders ordered by sort_order
            $sql = "SELECT * FROM sliders WHERE status = 1 ORDER BY sort_order ASC, created_at DESC";
            $res = mysqli_query($conn, $sql);

            if ($res && mysqli_num_rows($res) > 0) {
                while ($slide = mysqli_fetch_assoc($res)) {
                    $bgImage = "uploads/sliders/" . $slide['image'];
                    $title = htmlspecialchars($slide['title']);
                    $subtitle = htmlspecialchars($slide['subtitle']);
                    $btnText = htmlspecialchars($slide['button_text']);
                    $btnUrl = htmlspecialchars($slide['button_url'] ?? "product.php"); // fallback to product.php
                    $animTitle = htmlspecialchars($slide['animation_title'] ?? "fadeInDown");
                    $animSubtitle = htmlspecialchars($slide['animation_subtitle'] ?? "fadeInUp");
                    $animButton = htmlspecialchars($slide['animation_button'] ?? "zoomIn");
                    ?>
                    <div class="item-slick1" style="background-image: url('<?php echo $bgImage; ?>');">
                        <div class="container h-full">
                            <div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
                                <?php if(!empty($subtitle)) { ?>
                                <div class="layer-slick1 animated visible-false" data-appear="<?php echo $animTitle; ?>" data-delay="0">
                                    <span class="ltext-101 cl2 respon2">
                                        <?php echo $subtitle; ?>
                                    </span>
                                </div>
                                <?php } ?>

                                <?php if(!empty($title)) { ?>
                                <div class="layer-slick1 animated visible-false" data-appear="<?php echo $animSubtitle; ?>" data-delay="800">
                                    <h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1">
                                        <?php echo $title; ?>
                                    </h2>
                                </div>
                                <?php } ?>

                                <div class="layer-slick1 animated visible-false" data-appear="<?php echo $animButton; ?>" data-delay="1600">
                                    <a href="<?php echo $btnUrl; ?>" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04">
                                        <?php echo $btnText; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<h2>No sliders found.</h2>";
            }
            ?>
        </div>
    </div>
</section>
<?php
// Fetch banners from database
$banner1 = $conn->query("SELECT * FROM home_banners WHERE id = 1")->fetch_assoc();
$banner2 = $conn->query("SELECT * FROM home_banners WHERE id = 2")->fetch_assoc();
$banner3 = $conn->query("SELECT * FROM home_banners WHERE id = 3")->fetch_assoc();
$banner4 = $conn->query("SELECT * FROM home_banners WHERE id = 4")->fetch_assoc();
$banner5 = $conn->query("SELECT * FROM home_banners WHERE id = 5")->fetch_assoc();
?>

<!-- Banner -->
<div class="sec-banner bg0 p-t-80 p-b-50">
    <div class="container">
        <div class="row">

            <!-- First Row: 2 Big Boxes -->
            <div class="col-md-6 col-xl-6 p-b-30 m-lr-auto">
                <div class="block1 wrap-pic-w">
                    <img src="uploads/banners/<?php echo $banner1['image']; ?>" alt="IMG-BANNER">
                    <!-- Filter by Gender or Season -->
                    <a href="filtered-products.php?filter=Male" class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                        <div class="block1-txt-child1 flex-col-l">
                            <span class="block1-name ltext-102 trans-04 p-b-8"><?php echo $banner1['title']; ?></span>
                            <span class="block1-info stext-102 trans-04"><?php echo $banner1['subtitle']; ?></span>
                        </div>
                        <div class="block1-txt-child2 p-b-4 trans-05">
                            <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-xl-6 p-b-30 m-lr-auto">
                <div class="block1 wrap-pic-w">
                    <img src="uploads/banners/<?php echo $banner2['image']; ?>" alt="IMG-BANNER">
                    <a href="filtered-products.php?filter=Female" class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                        <div class="block1-txt-child1 flex-col-l">
                            <span class="block1-name ltext-102 trans-04 p-b-8"><?php echo $banner2['title']; ?></span>
                            <span class="block1-info stext-102 trans-04"><?php echo $banner2['subtitle']; ?></span>
                        </div>
                        <div class="block1-txt-child2 p-b-4 trans-05">
                            <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Second Row: 3 Smaller Boxes -->
            <div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
                <div class="block1 wrap-pic-w">
                    <img src="uploads/banners/<?php echo $banner3['image']; ?>" alt="IMG-BANNER">
                    <a href="filtered-products.php?filter=Summer" class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                        <div class="block1-txt-child1 flex-col-l">
                            <span class="block1-name ltext-102 trans-04 p-b-8"><?php echo $banner3['title']; ?></span>
                            <span class="block1-info stext-102 trans-04"><?php echo $banner3['subtitle']; ?></span>
                        </div>
                        <div class="block1-txt-child2 p-b-4 trans-05">
                            <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
                <div class="block1 wrap-pic-w">
                    <img src="uploads/banners/<?php echo $banner4['image']; ?>" alt="IMG-BANNER">
                    <a href="filtered-products.php?filter=Winter" class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                        <div class="block1-txt-child1 flex-col-l">
                            <span class="block1-name ltext-102 trans-04 p-b-8"><?php echo $banner4['title']; ?></span>
                            <span class="block1-info stext-102 trans-04"><?php echo $banner4['subtitle']; ?></span>
                        </div>
                        <div class="block1-txt-child2 p-b-4 trans-05">
                            <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
                <div class="block1 wrap-pic-w">
                    <img src="uploads/banners/<?php echo $banner5['image']; ?>" alt="IMG-BANNER">
                    <a href="filtered-products.php?filter=Monsoon" class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                        <div class="block1-txt-child1 flex-col-l">
                            <span class="block1-name ltext-102 trans-04 p-b-8"><?php echo $banner5['title']; ?></span>
                            <span class="block1-info stext-102 trans-04"><?php echo $banner5['subtitle']; ?></span>
                        </div>
                        <div class="block1-txt-child2 p-b-4 trans-05">
                            <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Perfume Marketplace Intro Block -->
<section class="bg0 p-t-30 p-b-50">
    <div class="container">
        <div class="row">
            <!-- Text Section -->
            <div class="order-md-2 col-md-7 col-lg-8 p-b-30">
                <div class="p-t-7 p-l-85 p-l-15-lg p-l-0-md">
                    <h3 class="mtext-111 cl2 p-b-16">
                        Explore Perfumes from Every Brand
                    </h3>

                    <p class="stext-113 cl6 p-b-26">
                        Aromea brings you a wide collection of perfumes from leading international and Indian brands — all in one place.  
                        From timeless classics to the latest launches, we make it simple for you to discover, compare, and shop the fragrance that perfectly matches your style and mood.  
                        <br><br>
                        Whether you’re searching for a luxury gift, an everyday signature scent, or exploring something completely new, Aromea is your trusted destination. With every refresh of our collection, you’ll find new inspirations, bestsellers, and exclusive deals waiting for you.  
                        <br><br>
                        Because choosing a perfume should be more than a purchase — it should be an experience of discovery.
                    </p>

                    <div class="bor16 p-l-29 p-b-9 m-t-22">
                        <p class="stext-114 cl6 p-r-40 p-b-11">
                            “Perfume is the invisible accessory that completes your personality.”
                        </p>
                        <span class="stext-111 cl8">
                            – Aromea
                        </span>
                    </div>
                </div>
            </div>

            <!-- Image Section -->
            <div class="order-md-1 col-11 col-md-5 col-lg-4 m-lr-auto p-b-30">
                <div class="how-bor2">
                    <div class="hov-img0">
                        <img src="images/about-01.jpg" alt="Perfume Brands Collection">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



	<!-- New Arrival Products -->
	<section class="bg0 p-t-15 p-b-50">
		<div class="container">
			<div class="p-b-10">
				<h3 class="ltext-103 cl5 txt-center" >
					New Arrivals
				</h3>
			</div>

			<div class="p-b-52">
			

			<!-- SEARCH & FILTER PRODUCT -->


			</div>

			<div class="row isotope-grid">

				<?php
				// New arrivals
				$p_q = "SELECT 
						p.*,
						c.cat_name
						FROM products p
						JOIN categories c ON p.p_cat_id = c.cat_id
						WHERE p.p_status = 1
						ORDER BY p.p_time DESC
						LIMIT 8
						";


				$p_res = mysqli_query($conn, $p_q) or die(mysqli_error($conn));
				
						if (!$p_res) {
							echo "<pre>SQL ERROR: ".mysqli_error($conn)."</pre>";
						}

				while($p_row = mysqli_fetch_assoc($p_res)):

					
				?>

					<div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item ">
						<div class="block2">
							<div class="block2-pic hov-img0">
								<img src="uploads/products/<?php echo $p_row['p_img1']; ?>" alt="IMG-PRODUCT">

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
								<div class="block2-txt-child1 flex-col-l">
									<a href="product-detail.php?pid=<?php echo $p_row['p_id']; ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
										<?php echo $p_row['p_name']; ?>
									</a>

									<span class="stext-105 cl3">
										₹<?php echo $p_row['p_price']; ?>
									</span>
								</div>

								<div class="block2-txt-child2 flex-r p-t-3">
									
								</div>
							</div>
						</div>
					</div>

				<?php endwhile; ?>

			</div>


			<!-- Load more -->
			<!-- <div class="flex-c-m flex-w w-full p-t-45">
				<a href="#" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
					Load More
				</a>
			</div> -->
		</div>
	</section>

		<!-- Perfume Shopping Experience Block -->
<section class="bg0 p-t-15 p-b-50">
    <div class="container">
        <div class="row p-b-60">
            <!-- Text Content -->
            <div class="col-md-7 col-lg-8">
                <div class="p-t-7 p-r-85 p-r-15-lg p-r-0-md">
                    <h3 class="mtext-111 cl2 p-b-16">
                        Discover Your Perfect Scent
                    </h3>

                    <p class="stext-113 cl6 p-b-26">
                        At Aromea, we believe perfume is more than just fragrance — it’s a reflection of personality and mood. 
                        That’s why we bring together an extensive range of brands, from world-famous luxury houses to affordable everyday favorites, so you can explore and find the one that speaks to you.
                    </p>

                    <p class="stext-113 cl6 p-b-26">
                        Every time you visit, you’ll discover something new — whether it’s the latest launches, timeless classics, or hidden gems you might have overlooked. 
                        Our goal is to make your fragrance journey effortless, enjoyable, and always exciting.
                    </p>

                    <p class="stext-113 cl6 p-b-26">
                        Have a question or need a recommendation? Our team is here to help you find the fragrance that truly feels like you.
                    </p>
                </div>
            </div>

            <!-- Image Content -->
            <div class="col-11 col-md-5 col-lg-4 m-lr-auto">
                <div class="how-bor1">
                    <div class="hov-img0">
                        <img src="images/about-02.jpg" alt="Perfume Showcase">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

	<!-- Best Seller Products -->
	<section class="bg0 p-t-15 p-b-80">
		<div class="container">
			<div class="p-b-10">
				<h3 class="ltext-103 cl5 txt-center" >
					Best Sellers
				</h3>
			</div>

			<div class="p-b-52">
			

			<!-- SEARCH & FILTER PRODUCT -->


			</div>

			<div class="row isotope-grid">

				<?php
				// Best Sellers Query
				$p_q = "SELECT 
						p.*,
						c.cat_name,
						COALESCE(t.total_sold,0) AS total_sold
						FROM products p
						JOIN categories c ON p.p_cat_id = c.cat_id
						LEFT JOIN (
							SELECT product_id, SUM(quantity) AS total_sold
							FROM order_items
							GROUP BY product_id
						) t ON p.p_id = t.product_id
						WHERE p.p_status = 1
						ORDER BY total_sold DESC
						LIMIT 8
						";

				$p_res = mysqli_query($conn, $p_q) or die(mysqli_error($conn));
				
						if (!$p_res) {
							echo "<pre>SQL ERROR: ".mysqli_error($conn)."</pre>";
						}

				while($p_row = mysqli_fetch_assoc($p_res)):

					
				?>

					<div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item ">
						<div class="block2">
							<div class="block2-pic hov-img0">
								<img src="uploads/products/<?php echo $p_row['p_img1']; ?>" alt="IMG-PRODUCT">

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
								<div class="block2-txt-child1 flex-col-l">
									<a href="product-detail.php?pid=<?php echo $p_row['p_id']; ?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
										<?php echo $p_row['p_name']; ?>
									</a>

									<span class="stext-105 cl3">
										₹<?php echo $p_row['p_price']; ?>
									</span>
								</div>

								<div class="block2-txt-child2 flex-r p-t-3">
									
								</div>
							</div>
						</div>
					</div>

				<?php endwhile; ?>

			</div>


			<!-- Load more -->
			<!-- <div class="flex-c-m flex-w w-full p-t-45">
				<a href="#" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
					Load More
				</a>
			</div> -->
		</div>
	</section>




	<!-- Quick-View -->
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
		$('.js-addwish-b2').on('click', function(e){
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

				
				const newThumbs = [img1,img2,img3];


				const thumbnailDivs = document.querySelectorAll('.slick3 .item-slick3');

				thumbnailDivs.forEach((div, index) => {
					if (newThumbs[index] && newThumbs[index].trim() != '') {
					div.setAttribute('data-thumb', newThumbs[index]);
					} else {
					div.style.display = 'none';
					}
				});

				
			});
			});
	</script>

</body>
</html>