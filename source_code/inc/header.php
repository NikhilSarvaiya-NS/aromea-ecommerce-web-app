<?php
$currentPage = basename($_SERVER['PHP_SELF']);


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$cartCount = 0;

if (isset($_SESSION['user']['id'])) {
    $userId = $_SESSION['user']['id'];

    // Database connection
    include ("db/connection.php"); // your DB connection file

    // Count cart items for current user
    $query = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = $userId";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $cartCount = $row['total_items'] ?? 0;
    }

	
}

?>



<div class="container-menu-desktop">
	<!-- Topbar -->
			<div class="top-bar">
				<div class="content-topbar flex-sb-m h-full container">
					<div class="left-top-bar">
						Grab 199 Off On Any Order In This Festival
					</div>

					<div class="right-top-bar flex-w h-full">
						<a href="contact.php" class="flex-c-m trans-04 p-lr-25">
							Help & FAQs
						</a>

						<?php if (isset($_SESSION['user'])): ?>
							<a href="#" class="flex-c-m trans-04 p-lr-25">
								<?php echo "Hi,";?>
								<?php echo htmlspecialchars($_SESSION['user']['username']); ?>
								
							</a>
							<a href="logout.php" class="flex-c-m trans-04 p-lr-25">
								Logout
							</a>
						<?php else: ?>
							<a href="registration.php" class="flex-c-m trans-04 p-lr-25">
								My Account
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>			<div class="wrap-menu-desktop <?= ($currentPage == 'index.php') ? '' : 'how-shadow1' ?>">
				<nav class="limiter-menu-desktop container">
					
					<?php
					
					include_once("db/connection.php");		

					$q = "SELECT * FROM site_settings LIMIT 1";
					$res = mysqli_query($conn, $q);

					if ($res && mysqli_num_rows($res) > 0) {
						$settings = mysqli_fetch_assoc($res);
						$logo = $settings['logo'];
					} 
					?>

					<!-- Logo desktop -->
					<a href="index.php" class="logo">
						<img src="uploads/logo/<?php echo htmlspecialchars($logo); ?>" alt="IMG-LOGO">
					</a>


					<!-- Menu desktop -->
					<div class="menu-desktop">
						<ul class="main-menu">
							<li class="<?= ($currentPage == 'index.php') ? 'active-menu' : '' ?>">
                             <a href="index.php">Home</a>
                            </li>
                             
                                <li class="<?= ($currentPage == 'product.php') ? 'active-menu' : '' ?>" >
                                    <a href="product.php">Shop</a>
                                </li>

                                <li class="<?= ($currentPage == 'about.php') ? 'active-menu' : '' ?>">
                                    <a href="about.php">About</a>
                                </li>

                                <li class="<?= ($currentPage == 'contact.php') ? 'active-menu' : '' ?>">
                                    <a href="contact.php">Contact</a>
                                </li>

						</ul>
					</div>	

					<!-- Icon header -->
					<div class="wrap-icon-header flex-w flex-r-m">
						<!-- <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
							<i class="zmdi zmdi-search"></i>
						</div> -->
							
						<?php if($currentPage!='cart.php'){ ?>
						<a href="cart.php">
							<div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti" data-notify="<?php echo $cartCount; ?>">
								<i class="zmdi zmdi-shopping-cart"></i>
							</div>
						</a>
						<?php
						}
						?>
						<!-- Wishlist icon -->
						<a href="#" 
						onclick="comingSoon(event)" 
						class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11" 
						>
						<i class="zmdi zmdi-favorite-outline"></i>
						</a>

						<!-- JS Script -->
						<script>
						function comingSoon(event) {
							event.preventDefault(); // stop link from reloading page

							// Check if SweetAlert (swal) is available
							if (typeof swal !== 'undefined') {
								swal({
									title: "💖 Coming Soon!",
									text: "The Wishlist feature will be available in our next update.",
									icon: "info",
									buttons: false,
									timer: 2000,
								});
							} else {
								alert("Wishlist feature coming soon!");
							}
						}
						</script>

					</div>
				</nav>
			</div>	
		</div>

		