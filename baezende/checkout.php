<?php
session_start();
include('db_connect.php');
// Ensure session is started before using session variables
if (isset($_SESSION['user_id'])) {
	$userid = $_SESSION['user_id'];
	// Ensure that $userid is sanitized to prevent SQL injection attacks
	$userid = mysqli_real_escape_string($conn, $userid);
} else {
	header("location: login.html");
}
?>
<!doctype html>
<html>

<head>
	<!-- Meta Data -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Comercio - Fashion Shop Ecommerce HTML Template</title>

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

	<!-- Site Stylesheet -->
	<link rel="stylesheet" href="assets/css/app.css" type="text/css">
	<style>
		.checkout-container {
			display: flex;
			padding: 20px;
			flex-direction: column;
			max-width: 1100px;
			margin: auto;
		}

		.shipping-billing-content,
		.right-panel {
			width: 100%;
		}

		.shipping-billing,
		.package-section,
		.promotion-section,
		.invoice-info,
		.order-summary {
			padding: 15px;
			background-color: #fff;
			border-radius: 8px;
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
			margin-bottom: 5px;
		}

		.invoice-info h4,
		.order-summary h4 {
			font-size: 1.3rem;
		}

		.promotion-section .promotion {
			display: flex;
			justify-content: space-between;
			align-items: baseline;
		}

		.invoice-info {
			display: flex;
			padding-top: 20px;
			justify-content: space-between;
			align-items: baseline;
		}

		.header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			background-color: #d8d8d8;
			padding: 10px;
			border-radius: 5px;
			margin-bottom: 10px;
		}

		.header span {
			font-weight: bold;
		}

		.header a.edit {
			margin-left: auto;
			padding: 3px 16px;
			background-color: #007bff;
			color: #fff;
			border-radius: 4px;
			text-decoration: none;
		}

		.details .name-phone {
			display: grid;
		}

		.details .name {
			font-weight: bold;
		}

		.details .phone {
			font-weight: bold;
		}

		.details .address {
			margin-top: 5px;
		}

		.package-section h4 {
			margin: 0;
		}

		.shipped-by {
			margin: 0;
			font-size: 14px;
		}

		.delivery-option {
			margin-top: 20px;
		}

		.delivery-choice {
			display: flex;
			align-items: center;
		}

		.delivery-choice input {
			margin-right: 10px;
		}

		.delivery-date {
			color: #777;
			font-size: 14px;
		}

		.product-details {
			display: flex;
			flex-direction: column;
			margin-top: 20px;
		}

		.product-details img {
			width: 100px;
			height: 100px;
			border-radius: 8px;
			margin-right: 20px;
			object-fit: cover;
		}

		.product-info {
			flex: 1;
		}

		.product-name {
			font-weight: bold;
			margin-bottom: 5px;
		}

		.product-price {
			margin: 10px 0;
		}

		.old-price {
			text-decoration: line-through;
			color: #777;
			margin-left: 10px;
		}

		.discount {
			color: #ff5722;
			margin-left: 10px;
		}

		.promotion-section input {
			width: 100%;
			max-width: 400px;
			padding: 10px;
			border: 1px solid #ddd;
			border-radius: 4px;
			margin-bottom: 10px;
		}

		.promotion-section button,
		.edit-link {
			padding: 3px 17px;
			text-decoration: none;
			background-color: #007bff;
			color: #fff;
			border: none;
			border-radius: 4px;
			cursor: pointer;
		}

		.promotion-section button:hover {
			background-color: #0056b3;
		}

		.promotion-section h4 {
			margin: 0;
			padding-bottom: 20px;
			font-size: larger;
		}



		.summary-item {
			display: flex;
			justify-content: space-between;
			margin-bottom: 10px;
		}

		.total {
			display: flex;
			justify-content: space-between;
			font-weight: bold;
			font-size: 18px;
			margin-top: 20px;
		}

		.vat-included {
			color: #777;
			font-size: 12px;
			margin-top: 10px;
		}

		.pay-button {
			width: 100%;
			padding: 15px;
			background-color: #0056b3;
			color: #fff;
			border: none;
			border-radius: 4px;
			font-size: 16px;
			margin-top: 20px;
		}

		.payment-section {
			border-top: 1px solid #ccc;
			padding-top: 20px;
			margin-top: 20px;
		}

		.payment-section h4 {
			margin-bottom: 10px;
		}

		.payment-options {
			margin-top: 10px;
		}

		.payment-option {
			display: block;
			margin-bottom: 10px;
			font-size: 16px;
		}

		.payment-option input[type="radio"] {
			margin-right: 10px;
		}

		.payment-icons img {
			height: 24px;
			margin-right: 10px;
		}


		/* Responsive Styles */
		@media (min-width: 768px) {
			.checkout-container {
				flex-direction: row;
				justify-content: space-between;
			}

			.shipping-billing-content {
				width: 59%;
			}

			.right-panel {
				width: 40%;
			}

			.product-details {
				flex-direction: row;
			}

			.product-details img {
				margin-right: 20px;
				margin-bottom: 0;
			}

			.promotion-section input {
				width: calc(100% - 150px);
				margin-right: 10px;
				display: inline-block;
			}

			.promotion-section button {
				display: inline-block;
			}
		}

		@media (max-width: 480px) {
			.header {
				flex-direction: column;
				align-items: flex-start;
			}

			.details .name-phone {
				flex-direction: column;
				align-items: flex-start;
			}

			.product-details img {
				width: 80px;
				height: 80px;
			}

			.total {
				font-size: 16px;
			}

			.pay-button {
				font-size: 14px;
			}
		}
	</style>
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
								<p><i class="far fa-flag"></i><a href="contact.html">Our Location</a></p>

								<p><i class="far fa-envelope"></i><a href="barzende@gmail.com">barzende@gmail.com</a></p>
							</div>
						</div>
						<!-- Col -->
						<div class="col-lg-6">
							<div class="top-bar-right">
								<div class="social">
									<ul>
										<?php if (isset($_SESSION['user_id'])): ?>
											<!-- If the user is logged in, display their name and link to account.php -->
											<li>
												<a href="account.php">
													<p><?php echo htmlspecialchars($_SESSION['first_name']) . ' ' . htmlspecialchars($_SESSION['last_name']); ?></p>
												</a>
											</li>
											<li>
												<a href="php/logout.php">Logout</a>
											</li>

										<?php else: ?>
											<li class="user-login">
												<a href="login.html"><i class="fa fa-user" aria-hidden="true"></i></a>
											</li>
										<?php endif; ?>
										</li>
										<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
										<li><a href="#"><i class="fab fa-twitter"></i></a></li>
										<li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
										<li><a href="#"><i class="fab fa-instagram"></i></a></li>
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
								<img src="media/images/logo.png" alt="">
							</a>
						</div>
					</div>
					<!--Col end-->

					<!-- Main menu
				============================================= -->

					<div class="col-lg-12 col-xl-7 order-lg-3 order-xl-2 menu-container">
						<div class="mainmenu style-two">
							<ul id="navigation">
								<li class="has-child"><a href="index.php">home</a>
									<ul class="sub-menu">
										<li><a href="index.php">Home one</a></li>
										<li><a href="index-2.php">Home two</a></li>
										<li><a href="index-3.php">Home three</a></li>
									</ul>
								</li>
								<li><a href="shop.php">Collections</a></li>
								<li class="has-child"><a href="index.php">Men</a>
									<div class="mega-menu">
										<div class="mega-catagory per-20">
											<h4><a class="font-red" href="shop.php">Woman Dresses</a></h4>
											<ul class="mega-button">
												<li><a href="shop.php">Woman Dresses</a></li>
												<li><a href="shop.php">Women & Flowers</a></li>
												<li><a href="shop.php">Girl Hat in Sunlights</a></li>
												<li><a href="shop.php">Men Watches</a></li>
												<li><a href="shop.php">Clothes Fashion</a></li>
											</ul>
										</div>
										<div class="mega-catagory per-20">
											<h4><a class="font-red" href="shop.php">Clothes Fashion</a></h4>
											<ul class="mega-button">
												<li><a href="shop.php">Woman Dresses</a></li>
												<li><a href="shop.php">Girl Hat in Sunlights</a></li>
												<li><a href="shop.php">Men Watches</a></li>
												<li><a href="shop.php">Clothes Fashion</a></li>
												<li><a href="shop.php">Woman Dresses</a></li>
											</ul>
										</div>
										<div class="mega-catagory mega-img per-30">
											<a href="#"><img src="media/images/banner/mmb1.jpg" alt=""></a>
										</div>
										<div class="mega-catagory mega-img per-30">
											<a href="#"><img src="media/images/banner/mmb2.jpg" alt=""></a>
										</div>
									</div>
								</li>
								<li class="has-child"><a href="index.php">Women</a>
									<div class="mega-menu five-col">
										<div class="mega-product">
											<h4><a class="font-red" href="shop.php">Product Category</a></h4>
											<ul class="mega-button">
												<li><a href="shop.php">Woman Dresses</a></li>
												<li><a href="shop.php">Women & Flowers</a></li>
												<li><a href="shop.php">Girl Hat in Sunlights</a></li>
												<li><a href="shop.php">Men Watches</a></li>
												<li><a href="shop.php">Clothes Fashion</a></li>
											</ul>
										</div>
										<div class="mega-product">
											<div class="sin-product">
												<div class="pro-img">
													<img src="media/images/product/10.jpg" alt="">
												</div>
												<div class="mid-wrapper">
													<h5 class="pro-title"><a href="product.php">High-Low Dresses</a></h5>
													<span>$60.00</span>
												</div>
											</div>
										</div>
										<div class="mega-product">
											<div class="sin-product">
												<div class="pro-img">
													<img src="media/images/product/11.jpg" alt="">
												</div>
												<div class="mid-wrapper">
													<h5 class="pro-title"><a href="product.php">Empire Dresses</a></h5>
													<span>$10.00</span>
												</div>
											</div>
										</div>
										<div class="mega-product">
											<div class="sin-product">
												<div class="pro-img">
													<img src="media/images/product/12.jpg" alt="">
												</div>
												<div class="mid-wrapper">
													<h5 class="pro-title"><a href="product.php">Bodycon Dresses</a></h5>
													<span>$40.00</span>
												</div>
											</div>
										</div>
										<div class="mega-product">
											<div class="sin-product">
												<div class="pro-img">
													<img src="media/images/product/13.jpg" alt="">
												</div>
												<div class="mid-wrapper">
													<h5 class="pro-title"><a href="product.php">Laptop carry bag</a></h5>
													<span>$70.00</span>
												</div>
											</div>
										</div>
									</div>
								</li>
								<li class="has-child"><a href="shop.php">Shop</a>
									<ul class="sub-menu">
										<li><a href="shop.php">shop with sidebar</a></li>
										<li><a href="shop-four-grid.php">shop four grid</a></li>
										<li><a href="shop-without-sidebar.php">shop without sidebar</a></li>
										<li><a href="product.php">Product details</a></li>
										<li><a href="product-fullwidth.php">Product Fullwidth</a></li>
										<li><a href="cart.php">Cart</a></li>
										<li><a href="account.php">Order</a></li>
									</ul>
								</li>

								<li><a href="contact.php">CONTACT</a></li>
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
								<li><a href="#"><i class="flaticon-like"></i></a></li>
								<li class="top-cart"><a href="javascript:void(0)"><i class="flaticon-bag"></i><span>2</span></a>

									<div class="cart-drop">
										<div class="single-cart">
											<div class="cart-img">
												<img alt="" src="media/images/product/car1.jpg">
											</div>
											<div class="cart-title">
												<p><a href="">Aliquam Consequat</a></p>
											</div>
											<div class="cart-price">
												<p>1 x $500</p>
											</div>
											<a href="#"><i class="fa fa-times"></i></a>
										</div>
										<div class="single-cart">
											<div class="cart-img">
												<img alt="" src="media/images/product/car2.jpg">
											</div>
											<div class="cart-title">
												<p><a href="">Quisque In Arcuc</a></p>
											</div>
											<div class="cart-price">
												<p>1 x $200</p>
											</div>
											<a href="#"><i class="fa fa-times"></i></a>
										</div>
										<div class="cart-bottom">
											<div class="cart-sub-total">
												<p>Sub-Total <span>$700</span></p>
											</div>
											<div class="cart-sub-total">
												<p>Eco Tax (-2.00)<span>$7.00</span></p>
											</div>
											<div class="cart-sub-total">
												<p>VAT (20%) <span>$40.00</span></p>
											</div>
											<div class="cart-sub-total">
												<p>Total <span>$244.00</span></p>
											</div>
											<div class="cart-checkout">
												<a href="cart.php"><i class="fa fa-shopping-cart"></i>View Cart</a>
											</div>
											<div class="cart-share">
												<a href="#"><i class="fa fa-share"></i>Checkout</a>
											</div>
										</div>
									</div>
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
						<div class="logo">
							<a href="index.php">
								<img src="media/images/logo.png" alt="">
							</a>
						</div>
					</div>
					<div class="col-4">
						<div class="top-cart">
							<a href="javascript:void(0)"><i class="fa fa-shopping-cart" aria-hidden="true"></i> (2)</a>
							<div class="cart-drop">
								<div class="single-cart">
									<div class="cart-img">
										<img alt="" src="media/images/product/car1.jpg">
									</div>
									<div class="cart-title">
										<p><a href="">Aliquam Consequat</a></p>
									</div>
									<div class="cart-price">
										<p>1 x $500</p>
									</div>
									<a href="#"><i class="fa fa-times"></i></a>
								</div>
								<div class="single-cart">
									<div class="cart-img">
										<img alt="" src="media/images/product/car2.jpg">
									</div>
									<div class="cart-title">
										<p><a href="">Quisque In Arcuc</a></p>
									</div>
									<div class="cart-price">
										<p>1 x $200</p>
									</div>
									<a href="#"><i class="fa fa-times"></i></a>
								</div>
								<div class="cart-bottom">
									<div class="cart-sub-total">
										<p>Sub-Total <span>$700</span></p>
									</div>
									<div class="cart-sub-total">
										<p>Eco Tax (-2.00)<span>$7.00</span></p>
									</div>
									<div class="cart-sub-total">
										<p>VAT (20%) <span>$40.00</span></p>
									</div>
									<div class="cart-sub-total">
										<p>Total <span>$244.00</span></p>
									</div>
									<div class="cart-checkout">
										<a href="cart.php"><i class="fa fa-shopping-cart"></i>View Cart</a>
									</div>
									<div class="cart-share">
										<a href="#"><i class="fa fa-share"></i>Checkout</a>
									</div>
								</div>
							</div>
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
					<li><a href="#" class="closeme"><i class="flaticon-close"></i></a></li>
					<li>
						<a href="#" class="link">Home<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="index.php">Home one</a></li>
							<li><a href="index-2.php">Home two</a></li>
							<li><a href="index-3.php">Home three</a></li>

						</ul>
					</li>
					<li class="out-link"><a href="shop.php">Collections</a></li>

					<li>
						<a href="shop.php" class="link">Men<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="shop.php">Shop with sidebar</a></li>
							<li><a href="shop-four-grid.php">Shop four grid</a></li>
							<li><a href="shop-without-sidebar.php">Shop without sidebar</a></li>
							<li><a href="product.php">Product details</a></li>
							<li><a href="product-fullwidth.php">Product Fullwidth</a></li>
							<li><a href="cart.php">Cart</a></li>
						</ul>
					</li>

					<li>
						<a href="#" class="link">Women<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="shop.php">Woman Dresses</a></li>
							<li><a href="shop.php">Women & Flowers</a></li>
							<li><a href="shop.php">Girl Hat in Sunlights</a></li>
							<li><a href="shop.php">Men Watches</a></li>
							<li><a href="shop.php">Clothes Fashion</a></li>
							<li><a href="shop.php">Woman Dresses</a></li>
						</ul>
					</li>
					<li>
						<a href="#" class="link">Shop<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="shop.php">Shop with sidebar</a></li>
							<li><a href="shop-four-grid.php">Shop four grid</a></li>
							<li><a href="shop-without-sidebar.php">Shop without sidebar</a></li>
							<li><a href="product.php">Product details</a></li>
							<li><a href="product-fullwidth.php">Product Fullwidth</a></li>
							<li><a href="cart.php">Cart</a></li>
							<li><a href="account.php">Order</a></li>
						</ul>
					</li>

					<?php if (isset($_SESSION['user_id'])): ?>
						<li>
							<!-- If the user is logged in, display their name -->
							<p><?php echo htmlspecialchars($_SESSION['first_name']) . ' ' . htmlspecialchars($_SESSION['last_name']); ?></p>
						</li>
						<li>
							<a href="php/logout.php">Logout</a>
						</li>
				</ul>
			<?php else: ?>
				<li>
					<a href="#" class="link">Pages<i class="fa fa-chevron-down"></i></a>
					<ul class="submenu">
						<li><a href="login.html">login</a></li>
						<li><a href="create-account.html">Signup</a></li>
					</ul>
				</li>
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

		<!--=========================-->
		<!--=        Breadcrumb         =-->
		<!--=========================-->

		<section class="breadcrumb-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="col-xl-12">
						<div class="bc-inner">
							<p><a href="#">Home |</a> Checkout</p>
						</div>
					</div>
					<!-- /.col-xl-12 -->
				</div>
				<!-- /.row -->
			</div>
			<!-- /.container -->
		</section>

		<form method="POST" action="php/place_order.php">
			<div class="checkout-container">
				<!-- Shipping & Billing Section -->
				<div class="shipping-billing-content">
					<div class="shipping-billing">
						<div class="header">
							<span>Shipping & Billing Address</span>
							<?php

							$sqlidata = "SELECT * FROM user_addresses WHERE user_id= $userid";
							$addres = mysqli_query($conn, $sqlidata);
							$user_addres = mysqli_fetch_assoc($addres);

							if (!empty($user_addres)) {
							?>
								<div class="trigger">
									<a href="#" class="edit">EDIT</a>
								</div>
							<?php
							} else {
							?>
								<div class="trigger">
									<a href="#" class="edit">Add</a>
								</div>
							<?php
							}
							?>


						</div>
						<?php
						if (!empty($user_addres)) {
						?>
							<div class="details">
								<div class="name-phone">
									<span class="name">Name: <?php echo htmlspecialchars($user_addres['full_name']); ?></span>
									<span class="phone">Phone: <?php echo htmlspecialchars($user_addres['phone']); ?></span>
								</div>
								<div class="address">
									<span>Address: <?php echo htmlspecialchars($user_addres['address']); ?></span>
								</div>
							</div>
						<?php
						}
						?>
					</div>

					<!-- Package Section -->
					<div class="package-section">
						<div class="header">
							<h4>Package 1 of 1</h4>
							<p class="shipped-by">Shipped by <span>Barzende</span></p>
						</div>
						<div class="delivery-option">
							<h5>Delivery Option</h5>
							<div class="delivery-choice">
								<input type="radio" name="delivery" id="standard-delivery" checked>
								<label for="standard-delivery">
									<p><strong>Rs. 200</strong> &nbsp; Standard Delivery</p>
									<p class="delivery-date">Guaranteed by 15-19 Sep</p>
								</label>
							</div>
						</div>
						<?php

						$subtotal = 0;
						$totalQuantity = 0;


						if ($_SERVER['REQUEST_METHOD'] === 'POST') {
							// Check if 'selectedProducts' is set
							if (isset($_POST['selectedProducts'])) {
								$selectedProducts = json_decode($_POST['selectedProducts'], true);

								// Check if decoding was successful
								if (is_array($selectedProducts)) {
									foreach ($selectedProducts as $product) {
										$productId = $product['product_id'];
										$quantity = $product['quantity'];
										$postedColor = $product['color'];
										$postedSize = $product['size'];

										// Initialize color and size variables
										$color = null;
										$size = null;

										// Fetch color and/or size from the database only if necessary
										if (empty($postedColor) || empty($postedSize)) {
											$colorSizeQuery = "SELECT color, size FROM user_cart WHERE user_id = ? AND product_id = ?";
											$stmt = mysqli_prepare($conn, $colorSizeQuery);
											mysqli_stmt_bind_param($stmt, 'ii', $userid, $productId);
											mysqli_stmt_execute($stmt);
											$colorSizeResult = mysqli_stmt_get_result($stmt);
											$colorSize = mysqli_fetch_assoc($colorSizeResult);
											mysqli_stmt_close($stmt);

											if (empty($postedColor)) {
												$color = $colorSize['color']; // Fetch color from DB
											} else {
												$color = $postedColor; // Use posted color
											}

											if (empty($postedSize)) {
												$size = $colorSize['size']; // Fetch size from DB
											} else {
												$size = $postedSize; // Use posted size
											}
										} else {
											// If both color and size are posted, use them directly
											$color = $postedColor;
											$size = $postedSize;
										}

										// Update the user_cart table with the new color and size if they were posted
										if (!empty($postedColor) || !empty($postedSize)) {
											$updateQuery = "UPDATE user_cart SET color = ?, size = ? WHERE user_id = ? AND product_id = ?";
											$stmt = mysqli_prepare($conn, $updateQuery);
											mysqli_stmt_bind_param($stmt, 'ssii', $color, $size, $userid, $productId);
											if (!mysqli_stmt_execute($stmt)) {
												echo "Error executing query: " . mysqli_stmt_error($stmt);
											}
											mysqli_stmt_close($stmt);
										}

										// Fetch product details and image from the database
										$productQuery = "SELECT p.*, pi.image_path 
														 FROM products p 
														 JOIN product_images pi ON p.id = pi.product_id 
														 WHERE p.id = ?";
										$stmt = mysqli_prepare($conn, $productQuery);
										mysqli_stmt_bind_param($stmt, 'i', $productId);
										mysqli_stmt_execute($stmt);
										$productResult = mysqli_stmt_get_result($stmt);
										$productData = mysqli_fetch_assoc($productResult);
										mysqli_stmt_close($stmt);

										// Calculate total price for the product
										$totalPrice = $productData['price'] * $quantity;
										$subtotal += $totalPrice;
										$totalQuantity += $quantity;

										// Output the product details
						?>
										<div class="product-details">
											<img src="admin/actions/<?php echo htmlspecialchars($productData['image_path']); ?>" alt="Product Image">
											<div class="product-info">
												<p class="product-name"><?php echo htmlspecialchars($productData['name']); ?></p>
												<p class="product-details">Color: <?php echo htmlspecialchars($color); ?>, Size: <?php echo htmlspecialchars($size); ?></p>
												<p class="product-price">
													<strong>Rs. <?php echo number_format($totalPrice, 2); ?></strong>
												</p>
												<p class="product-quantity">Qty: <?php echo htmlspecialchars($quantity); ?></p>
											</div>
										</div>
						<?php
									}
								} else {
									echo "Error: Selected products could not be decoded.";
								}
							} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
								// Handle direct purchase
								$product_id = $_POST['product_id'];
								$product_color = isset($_POST['product_color']) ? $_POST['product_color'] : NULL;
								$product_size = isset($_POST['product_size']) ? $_POST['product_size'] : NULL;
								$product_quantity = isset($_POST['product_quantity']) ? intval($_POST['product_quantity']) : 0;

								// Fetch product details from the database using $productid
								$productQuery = "SELECT p.*, pi.image_path 
												 FROM products p 
												 JOIN product_images pi ON p.id = pi.product_id 
												 WHERE p.id = ?";
								$stmt = mysqli_prepare($conn, $productQuery);
								mysqli_stmt_bind_param($stmt, 'i', $product_id);
								mysqli_stmt_execute($stmt);
								$productResult = mysqli_stmt_get_result($stmt);
								$productData = mysqli_fetch_assoc($productResult);
								mysqli_stmt_close($stmt);

								// Calculate total price
								$totalPrice = $productData['price'] * $product_quantity;
								$subtotal += $totalPrice;

								// Output direct product details
								echo "<div class='product-details'>
										<img src='admin/actions/" . htmlspecialchars($productData['image_path']) . "' alt='Product Image'>
										<div class='product-info'>
											<p class='product-name'>" . htmlspecialchars($productData['name']) . "</p>
											<p class='product-details'>Color: " . htmlspecialchars($product_color) . ", Size: " . htmlspecialchars($product_size) . "</p>
											<p class='product-price'><strong>Rs. " . number_format($totalPrice, 2) . "</strong></p>
											<p class='product-quantity'>Qty: " . htmlspecialchars($product_quantity) . "</p>
										</div>
									  </div>";
							}
						}
						?>

						<input type="hidden" name="selectedProducts" value='<?php echo json_encode($selectedProducts); ?>'>
					</div>
				</div>

				<!-- Right Side Panel -->
				<div class="right-panel">
					<!-- Promotion Section -->
					<div class="promotion-section">
						<h4>Promotion</h4>
						<div class="promotion">
							<input type="text" placeholder="Enter Store/Daraz Code">
							<button>APPLY</button>
						</div>
					</div>

					<div class="payment-section">
						<h4>Payment</h4>
						<p>All transactions are secure and encrypted.</p>
						<div class="payment-options">
							<label class="payment-option">
								<input type="radio" name="paymentMethod" value="cod" checked>
								Cash on Delivery (COD)
							</label>
							<label class="payment-option">
								<input type="radio" name="paymentMethod" value="payfast">
								PAYFAST (Pay via Debit/Credit/Wallet/Bank Account)
							</label>
							<div class="payment-icons">
								<img src="media/img/visaelectron.png" alt="Visa">
								<img src="media/img/mastercard.png" alt="Mastercard">
								<img src="media/img/paypal.png" alt="UnionPay">
							</div>
						</div>
					</div>

					<!-- Invoice and Contact Info -->
					<div class="invoice-info">
						<h4>Invoice and Contact Info</h4>
						<a href="#" class="edit-link">Edit</a>
					</div>

					<!-- Order Summary -->
					<div class="order-summary">
						<h4>Order Summary</h4>
						<div class="summary-item">
							<span>Items Total (<?php echo $totalQuantity; ?> items)</span> <!-- Display total quantity -->
							<span>Rs. <?php echo number_format($subtotal, 2); ?></span>
						</div>
						<div class="summary-item">
							<span>Delivery Fee</span>
							<span>Rs. 200</span>
						</div>
						<div class="total">
							<span>Total:</span>
							<span class="total-amount">Rs. <?php echo number_format($subtotal + 200, 2); ?></span>
						</div>
						<p class="vat-included">VAT included, where applicable</p>
						<?php
						if (empty($user_addres)) {
						?>
							<div class="trigger">
								<button type="submit" name="placeOrder" class="pay-button">Proceed</button>
							</div>
						<?php
						} else {
						?>
							<button type="submit" name="placeOrder" class="pay-button">Proceed to Pay</button>
						<?php
						}
						?>
					</div>
				</div>
			</div>
		</form>


		<!--=========================-->
		<!--=   Footer area      =-->
		<!--=========================-->

		<footer class="footer-widget-area style-two">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="col-12 col-sm-12 col-md-6 col-lg-3">
						<div class="footer-widget style-two">
							<div class="logo">
								<a href="#">
									<img src="media/images/logo.png" alt="">
								</a>
							</div>
							<p>Autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat vel illum dolore eu olestie.</p>
							<div class="time-table">
								<p>Opening time</p>
								<span>Monday - Friday ( 8.00 to 18.00 )</span>
								<span>Saturday ( 8.00 to 18.00 )</span>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-12 col-sm-6 col-md-6 col-lg-2">
						<div class="footer-widget style-two">
							<h3>Quick shop</h3>
							<div class="footer-menu">
								<ul>
									<li><a href="#">Home</a></li>
									<li><a href="#">Clothing</a></li>
									<li><a href="#">Jewellery</a></li>
									<li><a href="#">Shoes</a></li>
									<li><a href="#">Accessories</a></li>
									<li><a href="#">Collections</a></li>
									<li><a href="#">Sale</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-12 col-sm-6 col-md-6 col-lg-2">
						<div class="footer-widget style-two">
							<h3>CUSTOMER SERVICES</h3>
							<div class="footer-menu">
								<ul>
									<li><a href="#">FAQ's</a></li>
									<li><a href="#">Contact Us</a></li>
									<li><a href="#">Customer Service</a></li>
									<li><a href="#">Orders and Returns</a></li>
									<li><a href="#">Consultant</a></li>
									<li><a href="#">Collections</a></li>
									<li><a href="#">Support Center</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-12 col-sm-6 col-md-6 col-lg-2">
						<div class="footer-widget style-two">
							<h3>EXPERIENCE</h3>
							<div class="footer-menu">
								<ul>
									<li><a href="#">Help</a></li>
									<li><a href="#">Order Status</a></li>
									<li><a href="#">Returns & Exchanges</a></li>
									<li><a href="#">International</a></li>
									<li><a href="#">Gift Cards</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-12 col-sm-6 col-md-6 col-lg-3">
						<div class="footer-widget style-two">
							<h3>instagram</h3>
							<div class="footer-instagram">
								<ul>
									<li><a href="#"><img src="media/img/img/6.jpg" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/7.jpg" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/8.jpg" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/9.jpg" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/10.jpg" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/11.jpg" alt=""></a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
				</div>
				<div class="footer-bottom">
					<div class="row">
						<div class="col-md-12 col-lg-6 col-xl-6 order-2 order-lg-1">
							<p>Copyright © <span>2024</span> ThemeIM Solution • Designed by <a href="#">ThemeIM</a></p>
						</div>
						<!-- /.col-xl-6 -->
						<div class="col-md-12 col-lg-6 col-xl-6 order-1 order-lg-2">
							<div class="footer-payment-icon">
								<ul>
									<li><a href="#"><img src="media/img/img/5.png" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/2.png" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/3.png" alt=""></a></li>
									<li><a href="#"><img src="media/img/img/4.png" alt=""></a></li>
								</ul>
							</div>
						</div>
						<!-- /.col-xl-6 -->
					</div>
					<!-- /.row -->
				</div>
			</div>
			<!-- container-fluid -->
		</footer>
		<!-- footer-widget-area -->

		<!-- Back to top
	============================================= -->

		<div class="backtotop">
			<i class="fa fa-angle-up backtotop_btn"></i>
		</div>




		<!--=========================-->
		<!--=   Product Quick view area      =-->
		<!--=========================-->

		<!-- Quick View -->
		<div class="modal quickview-wrapper">
			<div class="col-12">
				<span class="close-qv">
					<i class="flaticon-close"></i>
				</span>
			</div>
			<div class=" section-heading  pb-30">
				<h3>Add<span>Address</span></h3>
			</div>
			<?php
			if (empty($user_addres)) {
			?>
				<div class="quickview">
					<form action="php/save_address.php" method="post">
						<?php
						echo '<input type="hidden" name="user_id" value="' . $userid . '">';
						?>
						<div class="row">
							<div class="col-md-6">
								<!-- Product View Slider -->
								<div class="container-fluid custom-container">
									<div class="row justify-content-center">
										<div class="col-sm-9-1">
											<div class="contact-form login-form">
												<div class="row">
													<div class="col-xl-12">
														<input type="text" name="full_name" placeholder="Full Name*" required>
													</div>
													<div class="col-xl-12">
														<input type="number" name="phone" placeholder="Phone*" required>
													</div>
													<div class="col-xl-12">
														<input type="text" name="building" placeholder="Building / House No / Floor / Street*" required>
													</div>
													<div class="col-xl-12">
														<input type="text" name="colony" placeholder="Colony / Locality / Landmark*" required>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!-- /.row end -->
								</div>
								<!-- /.quickview-slider -->
							</div>
							<!-- /.col-xl-6 -->
							<div class="col-md-6">
								<div class="container-fluid custom-container">
									<div class="row justify-content-center">
										<div class="col-sm-9-1 ">
											<div class="contact-form login-form">
												<div class="row">
													<div class="col-xl-12">
														<select name="state" id="state-select" onchange="fetchCities(this.value)" required>
															<option value="">Select a state</option>
															<?php
															$statesql = "SELECT * FROM states";
															$data = mysqli_query($conn, $statesql);
															while ($state = mysqli_fetch_assoc($data)) {
																echo '<option value="' . $state['id'] . '">' . $state['name'] . '</option>';
															}
															?>
														</select>
													</div>
													<div class="col-xl-12">
														<!-- City Dropdown -->
														<select name="city" id="city-select" required>
															<option value="">Select a city</option>
															<?php
															$citysql = "SELECT * FROM cities WHERE state_id = '" . $row['state_id'] . "'";
															$city_data = mysqli_query($conn, $citysql);
															while ($city = mysqli_fetch_assoc($city_data)) {
																// Preselect the current city
																echo '<option value="' . $city['id'] . '" >' . $city['name'] . '</option>';
															}
															?>
														</select>
													</div>
													<div class="col-xl-12">
														<input type="text" name="area" placeholder="Area*" required>
													</div>
													<div class="col-xl-12">
														<input type="text" name="address" placeholder="Address*" required>
													</div>
													<div class="col-xl-12">
														<input type="submit" value="Add">
													</div>
												</div>
											</div>
										</div>
									</div>
									<!-- /.row end -->
								</div>
								<!-- /.product-details -->
							</div>

							<!-- /.col-xl-6 -->
						</div>
					</form>
					<!-- /.row -->
				</div>
				<?php
			} elseif (!empty($user_addres)) {
				// Fetch the existing address data for this user
				$sql = "SELECT * FROM user_addresses WHERE user_id = '$userid' LIMIT 1";
				$result = mysqli_query($conn, $sql);

				if ($result && mysqli_num_rows($result) > 0) {
					$row = mysqli_fetch_assoc($result); // Fetch the data into an associative array

				?>
					<div class="quickview">
						<form action="php/update_address.php" method="post">
							<!-- User ID (hidden) -->
							<input type="hidden" name="user_id" value="<?php echo $userid; ?>">
							<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
							<div class="row">
								<div class="col-md-6">
									<div class="container-fluid custom-container">
										<div class="row justify-content-center">
											<div class="col-sm-9-1">
												<div class="contact-form login-form">
													<div class="row">
														<div class="col-xl-12">
															<!-- Full Name -->
															<input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" placeholder="Full Name*" required>
														</div>
														<div class="col-xl-12">
															<!-- Phone -->
															<input type="number" name="phone" value="<?php echo $row['phone']; ?>" placeholder="Phone*" required>
														</div>
														<div class="col-xl-12">
															<!-- Building / House No -->
															<input type="text" name="building" value="<?php echo $row['building']; ?>" placeholder="Building / House No / Floor / Street*" required>
														</div>
														<div class="col-xl-12">
															<!-- Colony / Locality -->
															<input type="text" name="colony" value="<?php echo $row['colony']; ?>" placeholder="Colony / Locality / Landmark*" required>
														</div>
													</div>
												</div>
											</div>
										</div>
										<!-- /.row end -->
									</div>
								</div>
								<div class="col-md-6">
									<div class="container-fluid custom-container">
										<div class="row justify-content-center">
											<div class="col-sm-9-1">
												<div class="contact-form login-form">
													<div class="row">
														<div class="col-xl-12">
															<!-- State Dropdown -->
															<select name="state" id="state-select" onchange="fetchCities(this.value)" required>
																<option value="">Select a state</option>
																<?php
																$statesql = "SELECT * FROM states";
																$data = mysqli_query($conn, $statesql);
																while ($state = mysqli_fetch_assoc($data)) {
																	// Preselect the current state
																	$selected = $state['id'] == $row['state_id'] ? 'selected' : '';
																	echo '<option value="' . $state['id'] . '" ' . $selected . '>' . $state['name'] . '</option>';
																}
																?>
															</select>
														</div>

														<div class="col-xl-12">
															<!-- City Dropdown -->
															<select name="city" id="city-select" required>
																<option value="">Select a city</option>
																<?php
																$citysql = "SELECT * FROM cities WHERE state_id = '" . $row['state_id'] . "'";
																$city_data = mysqli_query($conn, $citysql);
																while ($city = mysqli_fetch_assoc($city_data)) {
																	// Preselect the current city
																	$selected = $city['id'] == $row['city_id'] ? 'selected' : '';
																	echo '<option value="' . $city['id'] . '" ' . $selected . '>' . $city['name'] . '</option>';
																}
																?>
															</select>
														</div>
														<div class="col-xl-12">
															<!-- Area -->
															<input type="text" name="area" value="<?php echo $row['area']; ?>" placeholder="Area*" required>
														</div>
														<div class="col-xl-12">
															<!-- Address -->
															<input type="text" name="address" value="<?php echo $row['address']; ?>" placeholder="Address*" required>
														</div>
														<div class="col-xl-12">
															<!-- Submit Button -->
															<input type="submit" value="Update Address">
														</div>
													</div>
												</div>
											</div>
										</div>
										<!-- /.row end -->
									</div>
								</div>
							</div>
						</form>
					</div>

			<?php
				} else {
					echo "No address found for this user.";
					exit;
				}
			}
			?>
		</div>
	</div>
	<!-- Dependency Scripts -->
	<script>
		function fetchCities(stateId) {
			var xhttp = new XMLHttpRequest();
			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					// Update the city dropdown with the fetched options
					document.getElementById("city-select").innerHTML = this.responseText;
				}
			};
			xhttp.open("GET", "select_city.php?state_id=" + stateId, true);
			xhttp.send();
		}
	</script>
	<script src="dependencies/jquery/jquery.min.js"></script>
	<script src="dependencies/popper.js/popper.min.js"></script>
	<script src="dependencies/bootstrap/js/bootstrap.min.js"></script>
	<script src="dependencies/owl.carousel/js/owl.carousel.min.js"></script>
	<script src="dependencies/wow/js/wow.min.js"></script>
	<script src="dependencies/isotope-layout/js/isotope.pkgd.min.js"></script>
	<script src="dependencies/imagesloaded/js/imagesloaded.pkgd.min.js"></script>
	<script src="dependencies/jquery.countdown/js/jquery.countdown.min.js"></script>
	<script src="dependencies/gmap3/js/gmap3.min.js"></script>
	<script src="dependencies/venobox/js/venobox.min.js"></script>
	<script src="dependencies/slick-carousel/js/slick.js"></script>
	<script src="dependencies/headroom/js/headroom.js"></script>
	<script src="dependencies/jquery-ui/js/jquery-ui.min.js"></script>
	<!--Google map api -->


	<!-- Site Scripts -->
	<script src="assets/js/app.js"></script>

</body>

</html>