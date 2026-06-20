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
<style>
	.popup {
		display: none;
		position: fixed;
		z-index: 999;
		left: 50%;
		top: 50%;
		transform: translate(-50%, -50%);
		width: 300px;
		background-color: #f9f9f9;
		box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
		padding: 20px;
		text-align: center;
		border-radius: 10px;
	}

	.popup h2 {
		margin: 0 0 15px;
	}

	.popup button {
		padding: 10px 20px;
		margin: 5px;
		cursor: pointer;
	}

	.overlay {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background-color: rgba(0, 0, 0, 0.5);
		z-index: 998;
	}
</style>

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
									<a href="javascript:void(0)">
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
									<div class="cart-drop">
										<?php
										$subtotal = 0;
										$eco_tax = 7.00;
										$vat_rate = 0.20;
										$total = 0;

										if (isset($_SESSION['user_id'])) {
											// Fetch cart items from the database for logged-in users
											$userid = $_SESSION['user_id'];
											$cart_query = "SELECT uc.*, p.name, p.price, pi.image_path 
                           FROM user_cart uc 
                           JOIN products p ON uc.product_id = p.id 
                           JOIN product_images pi ON p.id = pi.product_id 
                           WHERE uc.user_id = $userid";
											$cart_result = mysqli_query($conn, $cart_query);

											if (mysqli_num_rows($cart_result) > 0) {
												while ($item = mysqli_fetch_assoc($cart_result)) {
													$quantity = $item['quantity'];
													$price = $item['price'];
													$total_price = $quantity * $price;
													$subtotal += $total_price;

													echo '
                    <div class="single-cart">
                        <div class="cart-img">
                            <img style="max-width: 30%" alt="' . $item['name'] . '" src="admin/actions/' . $item['image_path'] . '">
                        </div>
                        <div class="cart-items-data">
                        <div class="cart-title">
                            <p><a href="product_detail.php?id=' . $item['product_id'] . '">' . $item['name'] . '</a></p>
                        </div>
                        <div class="cart-price">
                            <p>' . $quantity . ' x $' . $price . '</p>
                        </div>
						</div>
                        <a href="php/remove_cart.php?remove_id=' . $item['product_id'] . '"><i class="fa fa-times"></i></a>
                    </div>';
												}
											} else {
												echo '<p>Your cart is empty.</p>';
											}
										} elseif (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
											// Fetch cart items from the session if the user is not logged in
											foreach ($_SESSION['cart'] as $item) {
												$quantity = $item['quantity'];
												$price = $item['price'];
												$total_price = $quantity * $price;
												$subtotal += $total_price;

												echo '
                <div class="single-cart">
                    <div class="cart-img">
                        <img alt="' . $item['name'] . '" src="admin/actions/' . $item['image_path'] . '">
                    </div>
                    <div class="cart-title">
                        <p><a href="product_detail.php?id=' . $item['product_id'] . '">' . $item['name'] . '</a></p>
                    </div>
                    <div class="cart-price">
                        <p>' . $quantity . ' x $' . $price . '</p>
                    </div>
                    <a href="php/remove_cart.php?remove_id=' . $item['product_id'] . '"><i class="fa fa-times"></i></a>
                </div>';
											}
										} else {
											echo '<p>Your cart is empty.</p>';
										}

										// Calculate totals (Eco Tax, VAT, Total)
										if ($subtotal > 0) {
											$vat = $subtotal * $vat_rate;
											$total = $subtotal + $eco_tax + $vat;

											echo '
            <div class="cart-bottom">
                <div class="cart-sub-total">
                    <p>Sub-Total <span>$' . number_format($subtotal, 2) . '</span></p>
                </div>
                <div class="cart-sub-total">
                    <p>Eco Tax (-2.00)<span>$' . number_format($eco_tax, 2) . '</span></p>
                </div>
                <div class="cart-sub-total">
                    <p>VAT (20%) <span>$' . number_format($vat, 2) . '</span></p>
                </div>
                <div class="cart-sub-total">
                    <p>Total <span>$' . number_format($total, 2) . '</span></p>
                </div>
                <div class="cart-checkout">
                    <a href="cart.php"><i class="fa fa-shopping-cart"></i>View Cart</a>
                </div>
                <div class="cart-share">
                    <a href="checkout.php"><i class="fa fa-share"></i>Checkout</a>
                </div>
            </div>';
										}
										?>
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
		<!--=        Slider         =-->
		<!--=========================-->


		<section class="slider-wrapper">
			<div class="slider-start slider-1 owl-carousel owl-theme">

				<?php
				include("db_connect.php");

				// Fetch slider data
				$sql = "SELECT * FROM sliders";
				$result = $conn->query($sql);

				if ($result->num_rows > 0) {
					while ($row = $result->fetch_assoc()) {
						echo '
        	<div class="item">
            <img src="admin/actions/' . $row["image_url"] . '" alt="">
            <div class="container-fluid custom-container slider-content">
                <div class="row align-items-center">
                    <div class="col-12 col-sm-8 col-md-8 col-lg-6 ml-auto">
                        <div class="slider-text">
                            <h4 class="animated fadeIn"><span>' . $row["title"] . '</span></h4>
                            <h1 class="animated fadeIn">' . $row["subtitle"] . '</h1>
                            <p class="animated fadeIn">' . $row["description"] . '</p>
                            <a class="animated fadeIn btn-two" href="#">SHOP NOW</a>
                        </div>
                    </div>
                </div>
            </div>
        	</div>';
					}
				} else {
					echo "No sliders found";
				}

				?>


			</div>
		</section>
		<!-- Slides end -->



		<!--=========================-->
		<!--=                 =-->
		<!--=========================-->
		<section class="main-product">
			<div class="container container-two">
				<div class="section-heading">
					<h3>Category Display</h3> <!-- You can dynamically change this per category if needed -->
				</div>
				<div class="row">
					<div class="col-xl-12">
						<div class="pro-tab-filter">
							<div class="grid row">

								<?php

								// Fetch data
								$sql = "SELECT * FROM category";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									// Output data of each row
									while ($row = $result->fetch_assoc()) {
										echo '<div class="grid-item four col-6 col-md-6 col-lg-4 col-xl-3">
                                            <div class="sin-product style-one">
                                                <div class="pro-img">
                                                    <img src="admin/actions/' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["title"]) . '">
                                                </div>
                                                <div class="mid-wrapper">
                                                    <h5 class="pro-title"><a href="' . htmlspecialchars($row["page_link"]) . '">' . htmlspecialchars($row["title"]) . '</a></h5>
                                                </div>
                                            </div>
                                        </div>';
									}
								} else {
									echo "<p>No results found</p>"; // More user-friendly feedback
								}
								?>

							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- banner -->

		<!--=========================-->
		<!--=        Product Filter      =-->
		<!--=========================-->


		<section class="main-product">
			<div class="container container-two">
				<?php
				// Fetch distinct categories from the database
				$categoryQuery = "SELECT DISTINCT category FROM products";
				$categoryResult = mysqli_query($conn, $categoryQuery);

				if (mysqli_num_rows($categoryResult) > 0) {
					// Loop through each category
					while ($categoryRow = mysqli_fetch_assoc($categoryResult)) {
						$category = $categoryRow['category'];
				?>
						<div class="section-heading">
							<h3><span><?php echo ucfirst($category); // Capitalize the category 
										?></span></h3>
						</div>
						<!-- /.section-heading-->
						<div class="row">
							<div class="col-xl-12 ">
								<div class="pro-tab-filter">
									<div class="grid row">
										<?php
										// Fetch products for the current category
										$productQuery = "SELECT p.*, pi.image_path FROM products p 
                                                  LEFT JOIN product_images pi ON p.id = pi.product_id 
                                                  WHERE p.category = '$category' 
                                                  GROUP BY p.id"; // Fetch one image per product
										$productResult = mysqli_query($conn, $productQuery);

										if (mysqli_num_rows($productResult) > 0) {
											while ($row = mysqli_fetch_assoc($productResult)) {
										?>
												<div class="grid-item three col-6 col-md-6 col-lg-4 col-xl-3">
													<div class="sin-product style-one">
														<div class="pro-img">
															<img src="<?php echo 'admin/actions/' . $row['image_path']; ?>" alt="product-img">
														</div>
														<div class="mid-wrapper">
															<h5 class="pro-title"><a href="product-fullwidth.php?id=<?php echo $row['id']; ?>"><?php echo $row['name']; ?></a></h5>
															<span>$<?php echo $row['price']; ?></span>
														</div>

														<div class="pro-icon">
															<ul>
																<li><a href="ruff.php?id=<?php echo $row['id']; ?>"><i class="flaticon-valentines-heart"></i></a></li>
																<?php
																if (isset($_SESSION['user_id'])) {
																?>
																	<form id="cart-form-<?php echo $row['id']; ?>" action="php/save_cart.php" method="POST" style="display: inline;">
																		<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
																		<input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
																		<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
																		<li><a href="#" onclick="submitCartForm(<?php echo $row['id']; ?>)"><i class="flaticon-shopping-cart"></i></a></li>
																	</form>
																<?php
																} else {
																?>
																	<form id="cart-form-<?php echo $row['id']; ?>" action="php/session_cart.php" method="POST" style="display: inline;">
																		<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
																		<input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
																		<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
																		<li><a href="#" onclick="submitCartForm(<?php echo $row['id']; ?>)"><i class="flaticon-shopping-cart"></i></a></li>
																	</form>
																<?php
																}
																?>
																<li><a href="product-fullwidth.php?id=<?php echo $row['id']; ?>"><i class="flaticon-zoom-in"></i></a></li>
															</ul>
														</div>
													</div>
												</div>
										<?php
											}
										} else {
											echo '<p>No products found in this category.</p>';
										}
										?>
									</div>
								</div>
							</div>
						</div>
						<!-- Row End -->
				<?php
					}
				} else {
					echo '<p>No categories found.</p>';
				}
				mysqli_close($conn);
				?>
			</div>
			<!-- Container  -->
		</section>

		<!-- main-product -->

		<!--=========================-->
		<!--=        Feature Area      =-->
		<!--=========================-->

		<section class="feature-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<!-- Single Feature -->
					<div class="col-sm-6 col-xl-3">
						<div class="sin-feature">
							<div class="inner-sin-feature">
								<div class="icon">
									<i class="flaticon-free-delivery"></i>
								</div>
								<div class="f-content">
									<h6><a href="#">FREE SHIPPING</a></h6>
									<p>Free shipping on all order</p>
								</div>
							</div>
						</div>
					</div>

					<!-- Single Feature -->
					<div class="col-sm-6  col-xl-3">
						<div class="sin-feature">
							<div class="inner-sin-feature">
								<div class="icon">
									<i class="flaticon-shopping-online-support"></i>
								</div>
								<div class="f-content">
									<h6><a href="#">ONLINE SUPPORT</a></h6>
									<p>Online support 24 hours</p>
								</div>
							</div>
						</div>
					</div>

					<!-- Single Feature -->
					<div class="col-sm-6  col-xl-3">
						<div class="sin-feature">
							<div class="inner-sin-feature">
								<div class="icon">
									<i class="flaticon-return-of-investment"></i>
								</div>
								<div class="f-content">
									<h6><a href="#">MONEY RETURN</a></h6>
									<p>Back guarantee under 5 days</p>
								</div>
							</div>
						</div>
					</div>

					<!-- Single Feature -->
					<div class="col-sm-6  col-xl-3">
						<div class="sin-feature">
							<div class="inner-sin-feature">
								<div class="icon">
									<i class="flaticon-sign"></i>
								</div>
								<div class="f-content">
									<h6><a href="#">MEMBER DISCOUNT</a></h6>
									<p>Onevery order over $150</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /.container-fluid -->
		</section>
		<!-- /.feature-area -->

		<!--=========================-->
		<!--=   Product  area Two   =-->
		<!--=========================-->

		<section class="banner-product">
			<div class="container container-two">
				<div class="section-heading pb-30">
					<h3>NEW <span>TRENDING</span></h3>
				</div>
				<!-- section-heading-->
				<div class="row justify-content-center">
					<div class="col-xl-6 col-lg-4 col-md-8">
						<!-- Single Product-->
						<div class="sin-product">
							<div class="pro-img">
								<img src="media/images/product/b1.jpg" alt="">
							</div>
							<div class="mid-wrapper style-two">
								<h5 class="pro-title"><a href="product.html">Colorfull long dress</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star-half"></i></a></li>
									</ul>
								</div>
								<span>$60.00</span>
							</div>
							<div class="pro-icon">
								<ul>
									<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
									<li><a href="#"><i class="flaticon-shopping-cart"></i></a></li>
									<li><a class="trigger" href="#"><i class="flaticon-zoom-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>

					<div class="col-xl-3 col-lg-4 col-sm-6">
						<!-- Single Product-->
						<div class="sin-product">
							<div class="pro-img">
								<img src="media/images/product/10.jpg" alt="">
							</div>
							<div class="mid-wrapper style-two">
								<h5 class="pro-title"><a href="product.html">Top shirt for women</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star-half"></i></a></li>
									</ul>
								</div>
								<span>$60.00</span>
							</div>
							<div class="pro-icon">
								<ul>
									<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
									<li><a href="#"><i class="flaticon-shopping-cart"></i></a></li>
									<li><a class="trigger" href="#"><i class="flaticon-zoom-in"></i></a></li>
								</ul>
							</div>
						</div>
						<!-- Single Product-->
						<div class="sin-product">
							<div class="pro-img">
								<img src="media/images/product/11.jpg" alt="">
							</div>
							<div class="mid-wrapper style-two">
								<h5 class="pro-title"><a href="product.html">Men long jacket</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60.00</span>
							</div>
							<div class="pro-icon">
								<ul>
									<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
									<li><a href="#"><i class="flaticon-shopping-cart"></i></a></li>
									<li><a class="trigger" href="#"><i class="flaticon-zoom-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>

					<div class=" col-lg-4 col-sm-6 col-xl-3">
						<!-- Single Product-->
						<div class="sin-product">
							<div class="pro-img">
								<img src="media/images/product/12.jpg" alt="">
							</div>
							<div class="mid-wrapper style-two">
								<h5 class="pro-title"><a href="product.html">Lon dress</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fa fa-star-half"></i></a></li>
									</ul>
								</div>
								<span>$60.00</span>
							</div>
							<div class="pro-icon">
								<ul>
									<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
									<li><a href="#"><i class="flaticon-shopping-cart"></i></a></li>
									<li><a class="trigger" href="#"><i class="flaticon-zoom-in"></i></a></li>
								</ul>
							</div>
						</div>
						<!-- Single Product-->
						<div class="sin-product">
							<div class="pro-img">
								<img src="media/images/product/13.jpg" alt="">
							</div>
							<div class="mid-wrapper style-two">
								<h5 class="pro-title"><a href="product.html">Embellished white dress</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60.00</span>
							</div>
							<div class="pro-icon">
								<ul>
									<li><a href="#"><i class="flaticon-valentines-heart"></i></a></li>
									<li><a href="#"><i class="flaticon-shopping-cart"></i></a></li>
									<li><a class="trigger" href="#"><i class="flaticon-zoom-in"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<!-- /.row -->
			</div>
			<!-- Container-two  -->
		</section>
		<!-- main-product -->

		<!--=========================-->
		<!--=   Discount Countdown area   =-->
		<!--=========================-->

		<section class="add-area">
			<a href="#"><img src="media/img/img/bardende5.jpg" alt=""></a>
		</section>

		<!--=========================-->
		<!--=   Small Product area    =-->
		<!--=========================-->

		<section class="product-small">
			<div class="container-fluid  custom-container">
				<div class="row">
					<div class="col-sm-6 col-md-6 col-xl-3">
						<div class="small-sec-title">
							<h6>TOP <span>SALE</span></h6>
						</div>
						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/4.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Sunglass dark color</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>

						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/2.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Top dress</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>


					</div>
					<!-- col -->

					<div class="col-sm-6 col-xl-3  col-md-6">
						<div class="small-sec-title">
							<h6>TOP <span>RATED</span></h6>
						</div>
						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/7.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Blue girls cap</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>

							</div>
						</div>

						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/11.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Red tops</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>


					</div>
					<!-- col -->

					<div class="col-sm-6 col-xl-3  col-md-6">
						<div class="small-sec-title">
							<h6>WEEKLY <span>BEST</span></h6>
						</div>
						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/9.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Contrasting T-Shirt</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>

						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/4.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Sunglas</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>


					</div>
					<!-- col -->

					<div class="col-sm-6 col-xl-3 col-md-6">
						<div class="small-sec-title">
							<h6>SALE <span>OFF</span></h6>
						</div>
						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/6.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Contrasting T-Shirt</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>

						<!-- Single product-->
						<div class="sin-product-s">
							<div class="sp-img">
								<img src="media/images/product/7.jpg" alt="">
							</div>
							<div class="small-pro-details">
								<h5 class="title"><a href="#">Contrasting T-Shirt</a></h5>
								<div class="rating">
									<ul>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
										<li><a href="#"><i class="fas fa-star"></i></a></li>
									</ul>
								</div>
								<span>$60</span>
								<a href="#">Buy Now</a>
							</div>
						</div>
					</div>
					<!-- col -->
				</div>
				<!-- row -->
			</div>
			<!-- container-fluid End-->
		</section>


		<!--=========================-->
		<!--=   Instagram area      =-->
		<!--=========================-->

		<section class="instagram-area">
			<div class="instagram-slider owl-carousel owl-theme">
				<!-- single instagram-slider -->
				<div class="sin-instagram">
					<img src="media/img/img/6.jpg" alt="">
					<div class="hover-text">
						<a href="#">
							<img src="media/images/icon/ig.png" alt="">
							<span>instagram</span>
						</a>
					</div>
				</div>
				<!-- single instagram-slider -->
				<div class="sin-instagram">
					<img src="media/img/img/2.jpg" alt="">
					<div class="hover-text">
						<a href="#">
							<img src="media/images/icon/ig.png" alt="">
							<span>instagram</span>
						</a>
					</div>
				</div>
				<!-- single instagram-slider -->
				<div class="sin-instagram">
					<img src="media/img/img/3.jpg" alt="">
					<div class="hover-text">
						<a href="#">
							<img src="media/images/icon/ig.png" alt="">
							<span>instagram</span>
						</a>
					</div>
				</div>
				<!-- single instagram-slider -->
				<div class="sin-instagram">
					<img src="media/img/img/4.jpg" alt="">
					<div class="hover-text">
						<a href="#">
							<img src="media/images/icon/ig.png" alt="">
							<span>instagram</span>
						</a>
					</div>
				</div>
				<!-- single instagram-slider -->
				<div class="sin-instagram">
					<img src="media/img/img/5.jpg" alt="">
					<div class="hover-text">
						<a href="#">
							<img src="media/images/icon/ig.png" alt="">
							<span>instagram</span>
						</a>
					</div>
				</div>
			</div>
			<!-- /.instagram-slider end -->
		</section>
		<!-- /.instagram-area end-->

		<!--=========================-->
		<!--=   Footer area      =-->
		<!--=========================-->

		<footer class="footer-widget-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="col-md-6 col-lg-3 col-xl-3">
						<div class="footer-widget">
							<div class="logo">
								<a href="#">
									<img src="media/images/logo2.png" alt="">
								</a>
							</div>
							<p>Autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat vel illum dolore eu olestie consequat Autem vel eum iriure dolor.</p>
							<div class="social">
								<ul>
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
									<li><a href="#"><i class="fab fa-dribbble"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
						<div class="footer-widget">
							<h3>our shop</h3>
							<div class="footer-menu">
								<ul>
									<li><a href="#">About Us</a></li>
									<li><a href="#">Browse Products</a></li>
									<li><a href="#">Read Our Blog</a></li>
									<li><a href="#">Contact Us</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
						<div class="footer-widget">
							<h3>COLLECTIONS</h3>
							<div class="footer-menu">
								<ul>
									<li><a href="#">Summer 2024</a></li>
									<li><a href="#">Women's Dresses</a></li>
									<li><a href="#">Women's Jackets</a></li>
									<li><a href="#">Men's Shirts</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /.col-xl-3 -->
					<div class="col-md-6 col-lg-3 col-xl-3">
						<div class="footer-widget">
							<h3>Payment Methods</h3>
							<p>Autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat vel illum</p>
							<div class="payment-link">
								<ul>
									<li><a href="#"><img src="media/images/p1.png" alt=""></a></li>
									<li><a href="#"><img src="media/images/p2.png" alt=""></a></li>
									<li><a href="#"><img src="media/images/p3.png" alt=""></a></li>
									<li><a href="#"><img src="media/images/p4.png" alt=""></a></li>
								</ul>
							</div>
						</div>

						<!-- <div class="footer-widget">
					<h3>News & Updates</h3>
					<p>Sign up to get the latest on sales, new releases and more …</p>
					<div class="footer-subscribe-wrapper">
						<input placeholder="Enter Keyword" type="text">
						<button type="submit">SUBSCRIBE</button>
					</div>

				</div> -->
					</div>
					<!-- /.col-xl-3 -->
				</div>
				<div class="footer-bottom">
					<div class="row">
						<div class="col-12">
							<p>Copyright © <span>2024</span> ThemeIM Solution • Designed by <a href="#">ThemeIM</a></p>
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
		<!--=   Popup area      =-->
		<!--=========================-->




		<!-- Popup -->



		<!--=========================-->
		<!--=   Product Quick view area    =-->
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


	</div>
	<!-- /#site -->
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