<?php
session_start();
include('db_connect.php');
// Ensure session is started before using session variables
if (isset($_SESSION['user_id'])):
	$userid = $_SESSION['user_id'];

	// Ensure that $userid is sanitized to prevent SQL injection attacks
	$userid = mysqli_real_escape_string($conn, $userid);
endif;
?>
<!doctype html>
<html>

<head>
	<!-- Meta Data -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <title>Comercio - Fashion Shop Ecommerce HTML Template</title> -->
	<title><?php if (isset($page_title)) {
				echo "$page_title";
			} ?></title>
	<!-- Fav Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="assets/img/fav-icons/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="assets/img/fav-icons/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="assets/img/fav-icons/favicon-16x16.png">

	<!-- Dependency Styles -->
	<link rel="stylesheet" href="dependencies/bootstrap/css/bootstrap.min.css" type="text/css">
	<link rel="stylesheet" href="dependencies/fontawesome/css/fontawesome-all.min.css" type="text/css">
	<link rel="stylesheet" href="dependencies/owl.carousel/css/owl.carousel.min.css" type="text/css">
	<link rel="stylesheet" href="dependencies/owl.carousel/css/owl.theme.default.min.css" type="text/css">
	<link rel="stylesheet" href="dependencies/flaticon/css/flaticon.css" type="text/css">
	<link rel="stylesheet" href="dependencies/wow/css/animate.css" type="text/css">
	<link rel="stylesheet" href="dependencies/jquery-ui/css/jquery-ui.css" type="text/css">
	<link rel="stylesheet" href="dependencies/venobox/css/venobox.css" type="text/css">
	<link rel="stylesheet" href="dependencies/slick-carousel/css/slick.css" type="text/css">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	<!-- Site Stylesheet -->
	<link rel="stylesheet" href="assets/css/app.css" type="text/css">
</head>

<body id="home-version-1" class="home-version-1" data-style="default">

	<div class="site-content">
		<!--=========================-->
		<!--=        Header         =-->
		<!--=========================-->
		<!-- Top Bar area start
	============================================= -->
		<header id="header" class="header-area">
			<div class="top-bar">
				<div class="container-fluid custom-container">
					<div class="row">
						<div class="col-lg-6">
							<div class="top-bar-left">
								<p><i class="far fa-envelope"></i><a href="mailto:barzende@gmail.com">barzende@gmail.com</a></p>
							</div>
						</div>
						<!-- Col -->
						<div class="col-lg-6">
							<div class="top-bar-right">
								<div class="social">
									<ul>
										<?php if (isset($_SESSION['user_id'])): ?>
											<li><a href="account.php">
													<!-- If the user is logged in, display their name -->
													<p><?php echo htmlspecialchars($_SESSION['first_name']) . ' ' . htmlspecialchars($_SESSION['last_name']); ?></p>
												</a></li>
											<li>
												<a href="php/logout.php">Logout</a>
											</li>
										<?php else: ?>
											<li class="user-login">
												<a href="login.html"><i class="fa fa-user" aria-hidden="true"></i></a>
											</li>
										<?php endif; ?>
										</li>
										<li><a href="https://www.facebook.com/p/barzende-61563743649553/?mibextid=ZbWKwL" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
										<li><a href="https://www.tiktok.com/@barzende?_t=8qyzTUqo5od&_r=1" target="_blank"><i class="fab fa-tiktok"></i></a></li>
										<li><a href="https://www.instagram.com/barzende_official/profilecard/?igsh=MWJzZ2h3NWMyaHdtZA==" target="_blank"><i class="fab fa-instagram"></i></a></li>
										<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
										<li><a href="#"><i class="fab fa-dribbble"></i></a></li>
									</ul>
								</div>
							</div>
							<!--top-bar-right end-->
						</div>
						<!-- Col end-->
					</div>
					<!--Row end-->
				</div>
				<!--container end-->
			</div>
			<!--top-bar end-->

			<!-- Main Menu
		============================================= -->


			<div class="container-fluid custom-container menu-rel-container">
				<div class="row">
					<!-- Logo
				============================================= -->
					<div class="col-lg-6 col-xl-3">
						<div class="logo">
							<a href="index.php">
								<img style="max-width: 80%; border-radius: 10px;" src="media/images/logo.png" alt="">
							</a>
						</div>
					</div>
					<!--Col end-->

					<!-- Main menu
				============================================= -->

					<div class="col-lg-12 col-xl-7 order-lg-3 order-xl-2 menu-container">
						<div class="mainmenu style-two">
							<ul id="navigation">
								<li><a href="index.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'index.php') !== false ? 'class="active"' : ''; ?>>home</a>
								</li>
								<li class="has-child"><a href="#">Men</a>
									<ul class="sub-menu">
										<li><a href="mens_hoodies.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'mens_hoodies.php') !== false ? 'class="active"' : ''; ?>>Hoodies</a></li>
									</ul>
								</li>
								<li class="has-child"><a href="#">Woman</a>
									<ul class="sub-menu">
										<li><a href="woman_hoodies.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'woman_hoodies.php') !== false ? 'class="active"' : ''; ?>>Hoodies</a></li>
									</ul>
								</li>
								<li><a href="account.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'account.php') !== false ? 'class="active"' : ''; ?>>Orders</a></li>
								<li><a href="cart.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'cart.php') !== false ? 'class="active"' : ''; ?>>Cart</a></li>
								<li><a href="contact.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'contact.php') !== false ? 'class="active"' : ''; ?>>CONTACT</a></li>
								<li><a href="about.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'about.php') !== false ? 'class="active"' : ''; ?>>About Us</a></li>
							</ul>
						</div>
					</div>
					<!--Menu container end-->
					<div class="col-lg-6 col-xl-2 order-lg-2 order-xl-3">
						<div class="header-right-menu">
							<ul>
								<li class="top-search style-two"><a href="javascript:void(0)"><i class="flaticon-magnifying-glass"></i></a>
									<input type="text" class="search-input" placeholder="Search">
								</li>
								<li class="top-cart">
									<a href="cart.php">
										<i class="flaticon-bag" aria-hidden="true"></i><span>
											<?php
											if (isset($_SESSION['user_id'])) {
												// Query to count items in the user's cart
												$userid = $_SESSION['user_id'];
												$count_query = "SELECT COUNT(*) AS item_count FROM user_cart WHERE user_id = $userid";
												$count_result = mysqli_query($conn, $count_query);
												$count_row = mysqli_fetch_assoc($count_result);
												echo $count_row['item_count'];
											} elseif (isset($_SESSION['cart'])) {
												echo count($_SESSION['cart']);
											} else {
												echo "0";
											}
											?>
										</span>
									</a>
								</li>
								</li>
							</ul>
						</div>
					</div>
					<!--Col end-->
				</div>
				<!--Row end-->
			</div>
			<!--container end-->
		</header>
		<!--Header end-->
		<!--=========================-->
		<!--=        Mobile Header         =-->
		<!--=========================-->
		<header class="mobile-header">
			<div class="container-fluid custom-container">
				<div class="row">

					<!-- Mobile menu Opener
					============================================= -->
					<div class="col-4">
						<div class="accordion-wrapper">
							<a href="#" class="mobile-open"><i class="flaticon-menu-1"></i></a>
						</div>
					</div>
					<div class="col-4">
						<div class="logo" style="padding-left: 0px;">
							<a href="index.php">
								<img src="media/images/logo.png" alt="">
							</a>
						</div>
					</div>
					<div class="col-4">
						<div class="top-cart">
							<a href="cart.php">
								<i class="fa fa-shopping-cart" aria-hidden="true"></i>
								(<?php
									if (isset($_SESSION['user_id'])) {
										// Query to count items in the user's cart
										$userid = $_SESSION['user_id'];
										$count_query = "SELECT COUNT(*) AS item_count FROM user_cart WHERE user_id = $userid";
										$count_result = mysqli_query($conn, $count_query);
										$count_row = mysqli_fetch_assoc($count_result);
										echo $count_row['item_count'];
									} elseif (isset($_SESSION['cart'])) {
										echo count($_SESSION['cart']);
									} else {
										echo "0";
									}
									?>)
							</a>
						</div>
					</div>
				</div>
				<!-- /.row end -->
			</div>
			<!-- /.container end -->
		</header>

		<div class="accordion-wrapper">

			<!-- Mobile Menu Navigation
				============================================= -->
			<div id="mobilemenu" class="accordion">
				<ul>
					<li class="mob-logo"><a href="index.php">
							<img src="media/images/logo.png" alt="">
						</a></li>

					<li class="out-link"><a href="index.php">Home</a></li>
					<li>
						<a href="#" class="link">Men<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="mens_hoodies.php">Hoodies</a></li>
						</ul>
					</li>
					<li>
						<a href="#" class="link">Woman<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="woman_hoodies.php">Hoodies</a></li>
						</ul>
					</li>
					<li class="out-link"><a href="account.php">Orders</a></li>
					<li class="out-link"><a href="cart.php">Cart</a></li>
					<li class="out-link"><a href="contact.php">Contact</a></li>
					<li class="out-link"><a href="about.php">About Us</a></li>

					<?php if (isset($_SESSION['user_id'])): ?>
						<div class="mobile-login">
							<a href="account.php">
								<!-- If the user is logged in, display their name -->
								<?php echo htmlspecialchars($_SESSION['first_name']) . ' ' . htmlspecialchars($_SESSION['last_name']); ?>
							</a>|<a href="php/logout.php">Logout</a>
				</ul>
			<?php else: ?>
				</ul>
				<div class="mobile-login">
					<a href="login.html">Log in</a> |
					<a href="create-account.html">Create Account</a>
				</div>
			<?php endif; ?>
			<form action="#" id="moble-search">
				<input placeholder="Search...." type="text">
				<button type="submit"><i class="fa fa-search"></i></button>
			</form>
			</div>
		</div>