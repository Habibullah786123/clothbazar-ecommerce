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
											<a href="#"><img src="media/img/img/10.jpg" alt=""></a>
										</div>
										<div class="mega-catagory mega-img per-30">
											<a href="#"><img src="media/img/img/2.jpg" alt=""></a>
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
													<img src="media/images/product/10.jpg" alt="">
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
												<img alt="" src="media/img/img/10.jpg">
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
												<img alt="" src="media/img/img/2.jpg">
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
										<img alt="" src="media/img/img/10.jpg">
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
							<p><a href="#">Home |</a> Shop</p>
						</div>
					</div>
					<!-- /.col-xl-12 -->
				</div>
				<!-- /.row -->
			</div>
			<!-- /.container -->
		</section>

		<!--=========================-->
		<!--=        Shop area          =-->
		<!--=========================-->

		<section class="shop-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="order-2 order-lg-1 col-lg-3 col-xl-3">
						<div class=" shop-sidebar left-side">
							<div class="sidebar-widget sidebar-search">
								<input type="text" placeholder="Search Product....">
								<button type="submit"><i class="fas fa-search"></i></button>
							</div>
							<div class="sidebar-widget category-widget">
								<h6>PRODUCT CATEGORIES</h6>
								<ul>
									<li><a href="#">Woman Clothing </a> <span>(19)</span></li>
									<li><a href="#">Man Clothing </a> <span>(15)</span></li>
									<li><a href="#">Bags </a> <span>(59)</span></li>
									<li><a href="#">Shoes </a> <span>(29)</span></li>
									<li><a href="#">Man Clothing </a> <span>(56)</span></li>
									<li><a href="#">Woman Clothing </a> <span>(48)</span></li>
									<li><a href="#">Woman Clothing </a> <span>(11)</span></li>
								</ul>
							</div>




						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="order-1 order-lg-2 col-lg-9 col-xl-9">
						<div class="shop-sorting-area row">
							<div class="col-4 col-sm-4 col-md-6">
								<ul class="nav nav-tabs shop-btn" id="myTab" role="tablist">
									<li class="nav-item ">
										<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true"><i class="flaticon-menu"></i></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"><i class="flaticon-list"></i></a>
									</li>
								</ul>
							</div>
							<!-- /.col-->
							<div class="col-12 col-sm-8 col-md-6">
								<div class="sort-by">
									<span>Sort by :</span>
									<select class="orderby" name="orderby">
										<option value="menu_order">Default sorting</option>
										<option value="popularity">Sort by popularity</option>
										<option value="rating">Sort by average rating</option>
										<option value="date">Sort by newness</option>
										<option selected="selected">Best Selling</option>
									</select>
								</div>
							</div>
							<!-- /.col-->
						</div>
						<!-- /.shop-sorting-area -->
						<div class="shop-content">
							<div class="tab-content" id="myTabContent">
								<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
									<div class="row">

										<?php
										// Fetch products from the database
										$query = "SELECT p.*, pi.image_path FROM products p 
                                  		LEFT JOIN product_images pi ON p.id = pi.product_id 
                                  		GROUP BY p.id"; // Fetching one image per product
										$result = mysqli_query($conn, $query);

										if (mysqli_num_rows($result) > 0) {
											while ($row = mysqli_fetch_assoc($result)) {
										?>
												<div class="col-sm-6 col-xl-4">
													<div class="sin-product style-two">
														<div class="pro-img">
															<img src="<?php echo 'admin/actions/' . $row['image_path']; ?>" alt="product-img">
														</div>
														<div class="mid-wrapper">
															<h5 class="pro-title">
																<a href="product-fullwidth.php?id=<?php echo $row['id']; ?>">
																	<?php echo $row['name']; ?>
																</a>
															</h5>
															<p><span>$<?php echo $row['price']; ?></span></p>
														</div>
														<div class="icon-wrapper">
															<div class="pro-icon">
																<ul>
																	<li><a href="?id=<?php echo $row['id']; ?>"><i class="flaticon-valentines-heart"></i></a></li>
																	<li><a href="product-fullwidth.php?id=<?php echo $row['id']; ?>"><i class="flaticon-eye"></i></a></li>
																</ul>
															</div>
															<div class="add-to-cart">
																<?php
																if (isset($_SESSION['user_id'])) {
																?>
																	<form id="cart-form-<?php echo $row['id']; ?>" action="php/save_cart.php" method="POST" style="display: inline;">
																		<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
																		<input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
																		<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
																		<a href="#" onclick="submitCartForm(<?php echo $row['id']; ?>)">Add to Cart</a>
																	</form>
																<?php
																} else {
																?>
																	<form id="cart-form-<?php echo $row['id']; ?>" action="php/session_cart.php" method="POST" style="display: inline;">
																		<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
																		<input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
																		<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
																		<a href="#" onclick="submitCartForm(<?php echo $row['id']; ?>)">Add to cart</a>
																	</form> 
																	<?php
																		}
																			?>


															</div>
														</div>
													</div>
													<!-- /.sin-product -->
												</div>
										<?php
											}
										} else {
											echo '<p>No products found.</p>';
										}

										?>

									</div>
									<!-- /.row -->
								</div>
								<!-- /.tab-pane-->
								<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
									<div class="row no-gutters">
										<div class="col-xl-12">

											<?php
											$query = "SELECT p.*, pi.image_path FROM products p 
                                  									LEFT JOIN product_images pi ON p.id = pi.product_id 
                                  									GROUP BY p.id"; // Fetching one image per product
											$result = mysqli_query($conn, $query);

											if (mysqli_num_rows($result) > 0) {
												while ($row = mysqli_fetch_assoc($result)) {
											?>
													<div class="sin-product list-pro">
														<div class="row">
															<!-- Product Image and Icons -->
															<div class="col-md-5 col-lg-6 col-xl-4">
																<div class="pro-img">
																	<img src="<?php echo 'admin/actions/' . htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
																</div>
																<div class="pro-icon">
																	<ul>
																		<li>
																			<a href="ruff.php?id=<?php echo htmlspecialchars($row['id']); ?>">
																				<i class="flaticon-valentines-heart"></i>
																			</a>
																		</li>
																		<li>
																			<a href="php/compare.php?id=<?php echo htmlspecialchars($row['id']); ?>">
																				<i class="flaticon-compare"></i>
																			</a>
																		</li>
																		<li>
																			<a href="product-fullwidth.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="trigger">
																				<i class="flaticon-eye"></i>
																			</a>
																		</li>
																	</ul>
																</div>
															</div>
															<!-- Product Details -->
															<div class="col-md-7 col-lg-6 col-xl-8">
																<div class="list-pro-det">
																	<h5 class="pro-title">
																		<a href="product-fullwidth.php?id=<?php echo htmlspecialchars($row['id']); ?>">
																			<?php echo htmlspecialchars($row['name']); ?>
																		</a>
																	</h5>
																	<span>$<?php echo number_format($row['price'], 2); ?></span>
																	<p>
																		<?php
																		// Assuming you have a 'description' field in your products table
																		$description = $row['description'];
																		if (strlen($description) > 250) {
																			echo htmlspecialchars(substr($description, 0, 250)) . '...';
																		} else {
																			echo htmlspecialchars($description);
																		}
																		?>
																	</p>

																	<?php
																	if (isset($_SESSION['user_id'])) {
																	?>
																		<form id="cart-form-<?php echo $row['id']; ?>" action="php/save_cart.php" method="POST" style="display: inline;">
																			<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
																			<input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
																			<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
																			<a class="btn-two" href="#" onclick="submitCartForm(<?php echo $row['id']; ?>)">Add to cart</a>
																		</form>
																	<?php
																	} else {
																	?>
																		<form id="cart-form-<?php echo $row['id']; ?>" action="php/session_cart.php" method="POST" style="display: inline;">
																			<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
																			<input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
																			<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
																			<a class="btn-two" href="#" onclick="submitCartForm(<?php echo $row['id']; ?>)">Add to cart</a>
																		</form>
																	<?php
																	}
																	?>

																</div>
															</div>
														</div>
														<!-- /.row -->
													</div>
													<!-- /.sin-product -->

											<?php
												}
											} else {
												echo '<p>No products found.</p>';
											}
											mysqli_close($conn);
											?>

										</div>
										<!-- /.col- -->
									</div>
									<!-- /.row -->
								</div>
								<!-- /.tab-pane-->
							</div>
							<!-- /.tab-content -->
							<div class="load-more-wrapper">
								<a href="create-account.html" class="btn-two">Load More</a>
							</div>
							<!-- /.load-more-wrapper -->

						</div>
						<!-- /.shop-content -->
					</div>
					<!-- /.col- -->
				</div>
				<!-- /.row -->
			</div>
			<!-- /.container-fluid -->
		</section>
		<!-- /.shop-area -->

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
									<li><a href="#"><img src="media/img/img/10.jpg" alt=""></a></li>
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
									<li><a href="#"><img src="media/img/img/10.png" alt=""></a></li>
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

		<!-- popup succes message -->
		<!-- Modal HTML -->
		<div class="modal fade" id="cartModal" tabindex="-1" role="dialog" aria-labelledby="cartModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="cartModalLabel">Product Added to Cart</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<p>Your product has been successfully added to the cart!</p>
						<div class="modal-footer">
							<button type="button" class="btn btn-primary" data-dismiss="modal">Continue Shopping</button>
							<a href="cart.php" class="btn btn-success">View Cart</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
		<script>
			$(document).ready(function() {
				// Function to get URL parameters
				function getUrlParameter(name) {
					name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
					var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
					var results = regex.exec(location.search);
					return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
				}

				// Check if 'message=success' is present in the URL
				if (getUrlParameter('message') === 'success') {
					// Trigger the modal if the product is successfully added to the cart
					$('#cartModal').modal('show');

					// Remove the message parameter from the URL after showing the modal
					var newUrl = window.location.href.split('?')[0];
					window.history.replaceState({}, document.title, newUrl);
				}
			});
		</script>
		<script>
			function submitCartForm(productId) {
				console.log("Submitting form for product ID: " + productId);
				document.getElementById('cart-form-' + productId).submit();
			}
		</script>
		<!-- /popup succes message -->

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
									<img src="media/images/product/single/b10.jpg" alt="Thumb">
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
									<img src="media/images/product/single/b10.jpg" alt="thumb">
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
									<img src="media/images/product/single/b10.jpg" alt="thumb">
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
									<img src="media/images/product/single/b10.jpg" alt="thumb">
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