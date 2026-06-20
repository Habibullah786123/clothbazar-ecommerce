<?php
session_start();
 // Ensure session is started before using session variables
  if (isset($_SESSION['user_id'])): 
$userid = $_SESSION['user_id'];
include('db_connect.php');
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
	<title>Barzende</title>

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




</head>

<body id="home-version-1" class="home-version-1" data-style="default">

	<div class="site-content">


		<!--=========================-->
		<!--=        Header         =-->
		<!--=========================-->



		<header id="header" class="header-area">
			<div class="container-fluid custom-container menu-rel-container">
				<div class="row">
					<!-- Logo
					============================================= -->

					<div class="col-lg-6 col-xl-2">
						<div class="logo">
							<a href="index.php">
								<img src="media/images/logo.png" alt="">
							</a>
						</div>
					</div>

					<!-- Main menu
					============================================= -->

					<div class="col-lg-12 col-xl-7 order-lg-3 order-xl-2 menu-container">
						<div class="mainmenu">
							<ul id="navigation">
								<li class="has-child "><a href="index.php" class="active">home</a>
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
					<!--Main menu end-->
					<div class="col-lg-6 col-xl-3 order-lg-2 order-xl-3">
						<div class="header-right-one">
							<ul>
								
								<?php if (isset($_SESSION['user_id'])): ?>
									<li> 
            <!-- If the user is logged in, display their name -->
            <p><?php echo htmlspecialchars($_SESSION['first_name']) . ' ' . htmlspecialchars($_SESSION['last_name']); ?></p>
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
								<li class="top-cart">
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
								</li>
								<li class="top-search">
									<a href="javascript:void(0)"><i class="fa fa-search" aria-hidden="true"></i>
									</a>
									<input type="text" class="search-input" placeholder="Search">
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!--Container-Fluid-->
		</header>
		<!--Main Header end-->




		<!--=========================-->
		<!--=        Mobile Header     =-->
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
						</li> </ul>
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
		<!--=        Slider         =-->
		<!--=========================-->



		<section class="slider-wrapper">
			<div class="slider-start slider-2 owl-carousel owl-theme">



				<div class="item">
					<img src="media/img/img/6.jpg" alt="">
					<div class="container-fluid custom-container slider-content">
						<div class="row align-items-center">
							<div class="col-12 col-sm-8 col-md-8 col-lg-6 ml-auto">
								<div class="slider-text style-two">
									<h1 class="animated fadeIn"><span>Sale Discount Off</span> 50%!</h1>
									<p class="animated fadeIn">Here is just a small selection of the work we do, demonstrating how we deliver results for businesses from every sector.</p>
									<a class="animated fadeIn btn-two" href="#">shopping now</a>
								</div>
							</div>
							<!-- Col End -->
						</div>
						<!-- Row End -->
					</div>
				</div>

				<div class="item">
					<img src="media/img/img/6.jpg" alt="">
					<div class="container-fluid custom-container slider-content">
						<div class="row align-items-center">
							<div class="col-12 col-sm-8 col-md-6 offset-md-1 col-lg-6 offset-xl-2 col-xl-5 mr-auto">
								<div class="slider-text style-two mob-align-left">
									<h1 class="animated fadeIn"><span>Sale Discount Off</span> 50%!</h1>
									<p class="animated fadeIn">Here is just a small selection of the work we do, demonstrating how we deliver results for businesses from every sector.</p>
									<a class="animated fadeIn btn-two" href="#">shopping now</a>
								</div>
							</div>
							<!-- Col End -->
						</div>
						<!-- Row End -->
					</div>
				</div>

				<div class="item">
					<img src="media/img/img/6.jpg" alt="">
					<div class="container-fluid custom-container slider-content">
						<div class="row align-items-center">
							<div class="col-12 col-sm-8 col-md-8 col-lg-6 ml-auto">
								<div class="slider-text style-two">
									<h1 class="animated fadeIn"><span>Sale Discount Off</span> 50%!</h1>
									<p class="animated fadeIn">Here is just a small selection of the work we do, demonstrating how we deliver results for businesses from every sector.</p>
									<a class="animated fadeIn btn-two" href="#">shopping now</a>
								</div>
							</div>
							<!-- Col End -->
						</div>
						<!-- Row End -->
					</div>
				</div>

			</div>
		</section>
		<!-- Slides end -->




		<!--=========================-->
		<!--= Product banner style two  =-->
		<!--=========================-->

		<section class="product-banner-two-area padding-top-90">
			<div class="container container-two">
				<div class="row justify-content-center">
					<div class="col-sm-6 col-md-4 col-lg-4">
						<div class="prod-banner-two">
							<a href="#">
						<img src="media/img/img/1.jpg" alt="">
						<div class="pb-info">
							<p>Woman's Shop</p>
							<h6>20% Off</h6>
						</div>
					</a>
						</div>
					</div>
					<div class="col-sm-6 col-md-4 col-lg-4">
						<div class="prod-banner-two">
							<a href="#">
						<img src="media/img/img/2.jpg" alt="">
						<div class="pb-info">
							<p>Shoes's Shop</p>
							<h6>25% Off</h6>
						</div>
					</a>
						</div>
						<div class="prod-banner-two">
							<a href="#">
						<img src="media/img/img/3.jpg" alt="">
						<div class="pb-info">
							<p>Child's Shop</p>
							<h6>15% Off</h6>
						</div>
					</a>
						</div>
					</div>
					<div class="col-sm-6 col-md-4 col-lg-4">
						<div class="prod-banner-two">
							<a href="#">
						<img src="media/img/img/4.jpg" alt="">
						<div class="pb-info">
							<p>Men Shop</p>
							<h6>15% Off</h6>
						</div>
					</a>
						</div>
					</div>
				</div>
				<!-- row -->
			</div>
			<!-- container-wo -->
		</section>

		<!--=========================-->
		<!--= Product banner style two  =-->
		<!--=========================-->


		<section class="main-product">
			<div class="container container-two">
				<div class="section-heading">
					<h3>Welcome to <span>product</span></h3>
				</div>
				<!-- /.section-heading-->
				<div class="row">
					<div class="col-xl-12 ">
						<div class="pro-tab-filter style-two">
							<ul class="pro-tab-button">
								<li class="filter active" data-filter="*">ALL</li>
								<li class="filter" data-filter=".two">Accessories</li>
								<li class="filter" data-filter=".three">Men's clothing</li>
								<li class="filter" data-filter=".four">Kids clothing</li>
								<li class="filter" data-filter=".five">Women dresses</li>
							</ul>
							<div class="grid row">
								<!-- single product -->
								<div class=" grid-item two col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/7.jpg" alt="">
										</div>
										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Nice dress for women </a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>
								<!-- single product -->
								<div class=" grid-item three col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/2.jpg" alt="">
										</div>

										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Sheath Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>
								<!-- single product -->
								<div class=" grid-item four col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/3.jpg" alt="">
										</div>
										<span class="new-tag">NEW!</span>

										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Blouson Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>
								<!-- single product -->
								<div class=" grid-item five col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/4.jpg" alt="">
										</div>
										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Tunic Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>
								<!-- single product -->
								<div class=" grid-item one col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/6.jpg" alt="">
										</div>
										<span class="new-tag">NEW!</span>

										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Pencil Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>
								<!-- single product -->
								<div class=" grid-item two col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/7.jpg" alt="">
										</div>
										<span class="new-tag">NEW!</span>

										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Asymmetric Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>

								<!-- single product -->
								<div class=" grid-item three col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/barzende1.jpg" alt="">
										</div>
										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Trench Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>

								<!-- single product -->
								<div class=" grid-item four col-6 col-md-6  col-lg-4 col-xl-3">
									<div class="sin-product style-two">
										<div class="pro-img">
											<img src="media/img/img/barzende4.jpg" alt="">
										</div>
										<div class="mid-wrapper">
											<h5 class="pro-title"><a href="product.html">Bandage Dresses</a></h5>
											<div class="color-variation">
												<ul>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
													<li><i class="fas fa-circle"></i></li>
												</ul>
											</div>
											<p>Woman / <span>$387</span></p>
										</div>
										<div class="icon-wrapper">
											<div class="pro-icon">
												<ul>
													<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
													<li><a href="#"><i class="flaticon-compare"></i></a></li>
													<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
												</ul>
											</div>
											<div class="add-to-cart">
												<a href="#">add to cart</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Row End -->
			</div>
			<!-- Container -->
		</section>
		<!-- main-product -->

		<!--=========================-->
		<!--=   Discount Countdown area      =-->
		<!--=========================-->

		<section class="add-area">
			<a href="#"><img src="media/img/img/jeans_shop_1.png" alt=""></a>
		</section>

		<!--=========================-->
		<!--=   Product  area with  banner      =-->
		<!--=========================-->

		<section class="banner-product">
			<div class="container-fluid custom-container">
				<div class="section-heading pb-30">
					<h3>NEW <span>TRENDING</span></h3>
				</div>
				<!-- section-heading-->
				<div class="row">
					<div class="col-xl-4 col-lg-4">
						<!-- Product baneer-->
						<div class="prod-banner-two mt-0">
							<a href="#">
						<img src="media/img/img/5.jpg" alt="">
						<div class="pb-info">
							<p>Woman's Shop</p>
							<h6>40% Off</h6>
						</div>
					</a>
						</div>
					</div>
					<!-- Col end-->
					<div class="no-padding col-xl-8 col-lg-8">
						<div class="prod-carousel owl-carousel owl-theme">
							<div class="sin-prod-car">
								<!-- SingleProduct-->
								<div class="sin-product style-two small">
									<div class="pro-img">
										<img src="media/img/img/8.jpg" alt="">
									</div>
									<div class="mid-wrapper">
										<h5 class="pro-title"><a href="product.html">Embellished white dress</a></h5>
										<div class="color-variation">
											<ul>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
											</ul>
										</div>
										<p>Woman / <span>$387</span></p>
									</div>
									<div class="icon-wrapper">
										<div class="pro-icon">
											<ul>
												<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
												<li><a href="#"><i class="flaticon-compare"></i></a></li>
												<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
											</ul>
										</div>
										<div class="add-to-cart">
											<a href="#">add to cart</a>
										</div>
									</div>
								</div>
								<!-- Single Product-->
								<div class="sin-product style-two small">
									<div class="pro-img">
										<img src="media/img/img/9.jpg" alt="">
									</div>
									<span class="new-tag">NEW!</span>

									<div class="mid-wrapper">
										<h5 class="pro-title"><a href="product.html">Kids small dress</a></h5>
										<div class="color-variation">
											<ul>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
											</ul>
										</div>
										<p>Kids / <span>$37</span></p>
									</div>
									<div class="icon-wrapper">
										<div class="pro-icon">
											<ul>
												<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
												<li><a href="#"><i class="flaticon-compare"></i></a></li>
												<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
											</ul>
										</div>
										<div class="add-to-cart">
											<a href="#">add to cart</a>
										</div>
									</div>
								</div>
							</div>

							<div class="sin-prod-car">
								<!-- Single Product-->
								<div class="sin-product style-two small">
									<div class="pro-img">
										<img src="media/img/img/10.jpg" alt="">
									</div>
									<div class="mid-wrapper">
										<h5 class="pro-title"><a href="product.html">Womens exclusive shirt </a></h5>
										<div class="color-variation">
											<ul>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
											</ul>
										</div>
										<p>Kids / <span>$37</span></p>
									</div>
									<div class="icon-wrapper">
										<div class="pro-icon">
											<ul>
												<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
												<li><a href="#"><i class="flaticon-compare"></i></a></li>
												<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
											</ul>
										</div>
										<div class="add-to-cart">
											<a href="#">add to cart</a>
										</div>
									</div>
								</div>
								<!-- Single Product-->
								<div class="sin-product style-two small">
									<div class="pro-img">
										<img src="media/img/img/11.jpg" alt="">
									</div>
									<span class="new-tag">NEW!</span>

									<div class="mid-wrapper">
										<h5 class="pro-title"><a href="product.html">Cotton full sleeve</a></h5>
										<div class="color-variation">
											<ul>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
											</ul>
										</div>
										<p>Kids / <span>$37</span></p>
									</div>
									<div class="icon-wrapper">
										<div class="pro-icon">
											<ul>
												<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
												<li><a href="#"><i class="flaticon-compare"></i></a></li>
												<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
											</ul>
										</div>
										<div class="add-to-cart">
											<a href="#">add to cart</a>
										</div>
									</div>
								</div>
							</div>

							<div class="sin-prod-car">
								<!-- Single Product-->
								<div class="sin-product style-two small">
									<div class="pro-img">
										<img src="media/img/img/7.jpg" alt="">
									</div>
									<span class="new-tag">NEW!</span>

									<div class="mid-wrapper">
										<h5 class="pro-title"><a href="product.html">Men winter dress</a></h5>
										<div class="color-variation">
											<ul>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
											</ul>
										</div>
										<p>Kids / <span>$37</span></p>
									</div>
									<div class="icon-wrapper">
										<div class="pro-icon">
											<ul>
												<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
												<li><a href="#"><i class="flaticon-compare"></i></a></li>
												<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
											</ul>
										</div>
										<div class="add-to-cart">
											<a href="#">add to cart</a>
										</div>
									</div>
								</div>
								<!-- Single Product-->
								<div class="sin-product style-two small">
									<div class="pro-img">
										<img src="media/img/img/5.jpg" alt="">
									</div>
									<div class="mid-wrapper">
										<h5 class="pro-title"><a href="product.html">Women shirt top</a></h5>
										<div class="color-variation">
											<ul>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
												<li><i class="fas fa-circle"></i></li>
											</ul>
										</div>
										<p>Kids / <span>$37</span></p>
									</div>
									<div class="icon-wrapper">
										<div class="pro-icon">
											<ul>
												<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
												<li><a href="#"><i class="flaticon-compare"></i></a></li>
												<li><a class="trigger" href="#"><i class="flaticon-eye"></i></a></li>
											</ul>
										</div>
										<div class="add-to-cart">
											<a href="#">add to cart</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- Col end-->
				</div>
				<!-- /.row -->
			</div>
			<!-- Container End -->
		</section>
		<!-- main-product End -->

		<!--=========================-->
		<!--=   Subscribe area      =-->
		<!--=========================-->

		<section class="subscribe-area style-two">
			<div class="container container-two">
				<div class="row">
					<div class="col-lg-5">
						<div class="subscribe-text">
							<h6>Join our newsletter</h6>
						</div>
					</div>
					<!-- col-xl-6 -->

					<div class="col-lg-7">
						<div class="subscribe-wrapper">
							<input placeholder="Enter Keyword" type="text">
							<button type="submit">SUBSCRIBE</button>
						</div>
					</div>
				</div>
			</div>
			<!-- /.container-two -->
		</section>
		<!-- subscribe-area -->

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
								<span>Monday - Friday   ( 8.00 to 18.00 )</span>
								<span>Saturday    ( 8.00 to 18.00 )</span>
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
									<li><a href="#"><img src="media/images/p1.png" alt=""></a></li>
									<li><a href="#"><img src="media/images/p2.png" alt=""></a></li>
									<li><a href="#"><img src="media/images/p3.png" alt=""></a></li>
									<li><a href="#"><img src="media/images/p4.png" alt=""></a></li>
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
		<!--=   Popup 2 area      =-->
		<!--=========================-->

		<!-- Popup area
	============================================= -->

		<div class="modal popup-2" id="exampleModaltwo" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-body popup-banner style-two">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
					<h3>Get the Product <span>Delivered Daily!</span></h3>
					<p>Give me your email and you will be daily updated with the latest product & detail!.</p>
					<div class="popup-subscribe">
						<div class="subscribe-wrapper">
							<input placeholder="Enter Keyword" type="text">
							<button type="submit">SUBSCRIBE</button>
						</div>
					</div>
					<input type="checkbox" name="vehicle" value="Bike">
					<span>Don't show this popup again</span>
				</div>
			</div>
		</div>

		<!--=========================-->
		<!--=   Product Quick view area       =-->
		<!--=========================-->

		<!-- Quick View -->
		<div class="modal quickview-wrapper">
			<div class="quickview">
				<div class="row">
					<div class="col-12">
						<span class="close-qv">
					<i class="flaticon-close"></i>
				</span>
					</div>
					<div class="col-md-6">
						<!-- Product View Slider -->
						<div class="quickview-slider">
							<div class="slider-for">
								<div class="">
									<img src="media/images/product/single/b1.jpg" alt="Thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b2.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b3.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b4.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b5.jpg" alt="Thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b1.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b2.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b3.jpg" alt="thumb">
								</div>
							</div>

							<div class="slider-nav">

								<div class="">
									<img src="media/images/product/single/b1.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b2.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b3.jpg" alt="thumb">
								</div>
								<div class="">
									<div class="">
										<img src="media/images/product/single/b4.jpg" alt="Thumb">
									</div>
								</div>
								<div class="">
									<img src="media/images/product/single/b5.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b1.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b2.jpg" alt="thumb">
								</div>
								<div class="">
									<img src="media/images/product/single/b3.jpg" alt="thumb">
								</div>
							</div>
						</div>
						<!-- /.quickview-slider -->
					</div>
					<!-- /.col-xl-6 -->

					<div class="col-md-6">
						<div class="product-details">
							<h5 class="pro-title"><a href="#">Woman fashion dress</a></h5>
							<span class="price">Price : $387</span>
							<div class="size-variation">
								<span>size :</span>
								<select name="size-value">
							<option value="">1</option>
							<option value="">2</option>
							<option value="">3</option>
							<option value="">4</option>
							<option value="">5</option>
						</select>
							</div>
							<div class="color-variation">
								<span>color :</span>
								<ul>
									<li><i class="fas fa-circle"></i></li>
									<li><i class="fas fa-circle"></i></li>
									<li><i class="fas fa-circle"></i></li>
									<li><i class="fas fa-circle"></i></li>
								</ul>
							</div>

							<div class="add-tocart-wrap">
								<!--PRODUCT INCREASE BUTTON START-->
								<div class="cart-plus-minus-button">
									<input type="text" value="1" name="qtybutton" class="cart-plus-minus">
								</div>
								<a href="#" class="add-to-cart"><i class="flaticon-shopping-purse-icon"></i>Add to Cart</a>
								<!-- <a href="#"><i class="flaticon-valentines-heart"></i></a> -->
							</div>

							<!-- <span>SKU:	N/A</span>
								<p>Tags <a href="#">boys,</a><a href="#"> dress,</a><a href="#">Rok-dress</a></p> -->

							<p>But I must explain to you how all this mistaken idedenounc pleasure and praisi pain was born and I will give you a complete accosystem, and expound the actu teachings of the great explore tmaster-builder of human happiness. No one rejects, dislikes,
								or avoids.</p>

							<div class="product-social">
								<span>Share :</span>
								<ul>
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>

						</div>
						<!-- /.product-details -->
					</div>
					<!-- /.col-xl-6 -->
				</div>
				<!-- /.row -->
			</div>
		</div>





	</div>
	<!-- /#site -->

	<!-- Dependency Scripts -->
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
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsBrMPsyNtpwKXPPpG54XwJXnyobfMAIc"></script>


	<!-- Site Scripts -->
	<script src="assets/js/app.js"></script>

</body>

</html>