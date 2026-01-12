<footer class="bg3 p-t-75 p-b-32">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-lg-3 p-b-50">
					<h4 class="stext-301 cl0 p-b-30">
						Categories
					</h4>

					<ul>
						<li class="p-b-10">
							<a href="filtered-products.php?filter=Male" class="stext-107 cl7 hov-cl1 trans-04">
								Men
							</a>
						</li>

						<li class="p-b-10">
							<a href="filtered-products.php?filter=Female" class="stext-107 cl7 hov-cl1 trans-04">
								Women
							</a>
						</li>

						<li class="p-b-10">
							<a href="filtered-products.php?filter=Summer" class="stext-107 cl7 hov-cl1 trans-04">
								Summer
							</a>
						</li>

						<li class="p-b-10">
							<a href="filtered-products.php?filter=Winter" class="stext-107 cl7 hov-cl1 trans-04">
								Winter
							</a>
						</li>
					</ul>
				</div>

				<div class="col-sm-6 col-lg-3 p-b-50">
					<h4 class="stext-301 cl0 p-b-30">
						Help
					</h4>

					<ul>
						<li class="p-b-10">
							<a href="contact-us.php" class="stext-107 cl7 hov-cl1 trans-04">
								Contact Us
							</a>
						</li>

						<li class="p-b-10">
							<a href="about-us.php" class="stext-107 cl7 hov-cl1 trans-04">
								About Us
							</a>
						</li>

						<!-- <li class="p-b-10">
							<a href="shipping-info.php" class="stext-107 cl7 hov-cl1 trans-04">
								Shipping Info
							</a>
						</li>

						<li class="p-b-10">
							<a href="returns-info.php" class="stext-107 cl7 hov-cl1 trans-04">
								Returns Info
							</a>
						</li> -->
					</ul>
				</div>


				<?php
				include("db/connection.php");
				$settings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM site_settings WHERE id=1"));
				?>

				<div class="col-sm-6 col-lg-3 p-b-50">
				<h4 class="stext-301 cl0 p-b-30">
					GET IN TOUCH
				</h4>

				<p class="stext-107 cl7 size-201">
					Any questions? Let us know at <?php echo htmlspecialchars($settings['address']); ?> or call us on <?php echo htmlspecialchars($settings['phone']); ?>
				</p>

				<div class="p-t-27">
					<?php if(!empty($settings['facebook'])): ?>
					<a href="<?php echo $settings['facebook']; ?>" class="fs-18 cl7 hov-cl1 trans-04 m-r-16">
						<i class="fa fa-facebook"></i>
					</a>
					<?php endif; ?>

					<?php if(!empty($settings['instagram'])): ?>
					<a href="<?php echo $settings['instagram']; ?>" class="fs-18 cl7 hov-cl1 trans-04 m-r-16">
						<i class="fa fa-instagram"></i>
					</a>
					<?php endif; ?>

					<?php if(!empty($settings['twitter'])): ?>
					<a href="<?php echo $settings['twitter']; ?>" class="fs-18 cl7 hov-cl1 trans-04 m-r-16">
						<i class="fa fa-twitter"></i>
					</a>
					<?php endif; ?>
				</div>
				</div>


				<div class="col-sm-6 col-lg-3 p-b-50">
					<h4 class="stext-301 cl0 p-b-30">
						Newsletter
					</h4>

					<form action="subscribe.php" method="post">
						<div class="wrap-input1 w-full p-b-4">
							<input class="input1 bg-none plh1 stext-107 cl7" type="email" name="email" placeholder="email@example.com" required>
							<div class="focus-input1 trans-04"></div>
						</div>

						<div class="p-t-18">
							<button class="flex-c-m stext-101 cl0 size-103 bg1 bor1 hov-btn2 p-lr-15 trans-04">
							Subscribe
							</button>
						</div>
						</form>

				</div>
			</div>

			<div class="p-t-40">
				<div class="flex-c-m flex-w p-b-18">
					<a href="#" class="m-all-1">
						<img src="images/icons/icon-pay-01.png" alt="ICON-PAY">
					</a>

					<a href="#" class="m-all-1">
						<img src="images/icons/icon-pay-02.png" alt="ICON-PAY">
					</a>

					<a href="#" class="m-all-1">
						<img src="images/icons/icon-pay-03.png" alt="ICON-PAY">
					</a>

					<a href="#" class="m-all-1">
						<img src="images/icons/icon-pay-04.png" alt="ICON-PAY">
					</a>

					<a href="#" class="m-all-1">
						<img src="images/icons/icon-pay-05.png" alt="ICON-PAY">
					</a>
				</div>

				<p class="stext-107 cl6 txt-center">
					
					Copyright &copy;<script>document.write(new Date().getFullYear());</script> 
					Aromea | All rights reserved | Crafted with <i class="fa fa-heart-o" aria-hidden="true"></i> by <span style="font-weight:600;">Team Of Aromea</span>


				</p>
			</div>
		</div>
	</footer>
