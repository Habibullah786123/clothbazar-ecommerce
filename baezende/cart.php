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
							<p><a href="index.php">Home |</a> Shop</p>
						</div>
					</div>
					<!-- /.col-xl-12 -->
				</div>
				<!-- /.row -->
			</div>
			<!-- /.container -->
		</section>

		<!--=========================-->
		<!--=        Breadcrumb         =-->
		<!--=========================-->

		<section class="cart-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="col-xl-9">
						<div class="cart-table">
							<table class="tables">
								<thead>
									<tr>
										<th></th>
										<th></th>
										<th>Image</th>
										<th>Product Name</th>
										<th>Color</th>
										<th>Size</th>
										<th>Quantity</th>
										<th>Unit Price</th>
										<th>Total</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$subtotal = 0;
									$total_quantity = 0;

									function fetchColorOptions($conn, $product_id)
									{
										$color_query = "SELECT color FROM product_color WHERE product_id = $product_id";
										$color_result = mysqli_query($conn, $color_query);
										$colors = mysqli_fetch_all($color_result, MYSQLI_ASSOC);

										$options = '';
										foreach ($colors as $color) {
											$options .= "<option value='{$color['color']}'>{$color['color']}</option>";
										}
										return $options;
									}

									function fetchSizeOptions($conn, $product_id)
									{
										$size_query = "SELECT size FROM product_size WHERE product_id = $product_id";
										$size_result = mysqli_query($conn, $size_query);
										$sizes = mysqli_fetch_all($size_result, MYSQLI_ASSOC);

										$options = '';
										foreach ($sizes as $size) {
											$options .= "<option value='{$size['size']}'>{$size['size']}</option>";
										}
										return $options;
									}

									if (isset($_SESSION['user_id'])) {
										$userid = $_SESSION['user_id'];
										$cartquery = "SELECT uc.*, p.name, p.price, pi.image_path 
                                              FROM user_cart uc 
                                              JOIN products p ON uc.product_id = p.id 
                                              JOIN product_images pi ON p.id = pi.product_id 
                                              WHERE uc.user_id = $userid 
                                              GROUP BY uc.product_id";
										$cartresult = mysqli_query($conn, $cartquery);
										$cart_datas = mysqli_fetch_all($cartresult, MYSQLI_ASSOC);

										foreach ($cart_datas as $cart_data) {
											$color = $cart_data['color'];
											$size = $cart_data['size'];

											$color_options = fetchColorOptions($conn, $cart_data['product_id']);
											$size_options = fetchSizeOptions($conn, $cart_data['product_id']);

											$total_price = $cart_data['price'] * $cart_data['quantity'];
											$subtotal += $total_price;
											$total_quantity += $cart_data['quantity'];

											echo "<tr>";
											echo "<td><input type='checkbox' name='select_product[]' value='{$cart_data['product_id']}' class='select-product'></td>";
											echo "<td><a href='php/remove_cart.php?remove_id={$cart_data['product_id']}'>X</a></td>";
											echo "<td>
                                            <a href='product_detail.php?id={$cart_data['product_id']}'>
                                                <div class='product-image'>
                                                    <img alt='{$cart_data['name']}' src='admin/actions/{$cart_data['image_path']}'>
                                                </div>
                                            </a>
                                          </td>";
											echo "<td><div class='product-title'>
                                            <a href='product_detail.php?id={$cart_data['product_id']}'>{$cart_data['name']}</a></div></td>";

											echo "<td>";
											if (empty($color)) {
												echo "<select name='color-{$cart_data['product_id']}' class='color-select'>
                                                <option value=''>Select Color</option>
                                                $color_options
                                              </select>";
											} else {
												echo "<div style='background-color:{$color}; width: 20px; height: 20px; display: inline-block;'></div>";
											}
											echo "</td>";

											echo "<td>";
											if (empty($size)) {
												echo "<select name='size-{$cart_data['product_id']}' class='size-select'>
                                                <option value=''>Select Size</option>
                                                $size_options
                                              </select>";
											} else {
												echo "{$size}";
											}
											echo "</td>";

											echo "<td><input type='number' name='quantity-{$cart_data['product_id']}' value='{$cart_data['quantity']}' class='quantity-input'></td>";
											echo "<td><span class='price'>\${$cart_data['price']}</span></td>";
											echo "<td><span class='total-price'>\${$total_price}</span></td>";
											echo "</tr>";
										}
									} elseif (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
										foreach ($_SESSION['cart'] as $item) {
											$product_id = $item['product_id'];
											$quantity = $item['quantity'];
											$color = $item['color'];
											$size = $item['size'];

											// Fetch product details from the database
											$product_query = "SELECT p.name, p.price, pi.image_path 
									FROM products p 
									JOIN product_images pi ON p.id = pi.product_id 
									WHERE p.id = $product_id";
											$product_result = mysqli_query($conn, $product_query);
											$product_data = mysqli_fetch_assoc($product_result);
											// Fetch available color options for the product
											$color_options = fetchColorOptions($conn, $product_id);
											// Fetch available size options for the product
											$size_options = fetchSizeOptions($conn, $product_id);

											// Calculate total price for the current product
											$total_price = $product_data['price'] * $quantity;
											$subtotal += $total_price;
											$total_quantity += $quantity;

											echo "<tr>";
											echo "<td><input type='checkbox' name='select_product[]' value='{$product_id}' class='select-product'></td>";
											echo "<td><a href='php/remove_cart.php?remove_id={$product_id}'>X</a></td>";
											echo "<td>
                                            <a href='product_detail.php?id={$product_id}'>
                                                <div class='product-image'>
                                                    <img alt='{$product_data['name']}' src='admin/actions/{$product_data['image_path']}'>
                                                </div>
                                            </a>
                                          </td>";
											echo "<td><div class='product-title'>
                                            <a href='product_detail.php?id={$product_id}'>{$product_data['name']}</a></div></td>";

											echo "<td>";
											if (empty($color)) {
												echo "<select name='color-{$product_id}' class='color-select'>
                                                <option value=''>Select Color</option>
                                                $color_options
                                              </select>";
											} else {
												echo "<div style='background-color:{$color}; width: 20px; height: 20px; display: inline-block;'></div>";
											}
											echo "</td>";

											echo "<td>";
											if (empty($size)) {
												echo "<select name='size-{$product_id}' class='size-select'>
                                                <option value=''>Select Size</option>
                                                $size_options
                                              </select>";
											} else {
												echo "{$size}";
											}
											echo "</td>";

											echo "<td><input type='number' name='quantity-{$product_id}' value='{$quantity}' class='quantity-input'></td>";
											echo "<td><span class='price'>\${$product_data['price']}</span></td>";
											echo "<td><span class='total-price'>\${$total_price}</span></td>";
											echo "</tr>";
										}
									} else {
										echo "<tr><td colspan='8'>Your cart is empty.</td></tr>";
									}

									?>
								</tbody>
							</table>
						</div>
					</div>

					<div class="col-xl-3">
						<div class="cart-subtotal">
							<p>SUBTOTAL</p>
							<ul>
								<li>Sub-Total: <span id="subtotal">$<?php echo number_format($subtotal, 2); ?></span></li>
								<li>Total Quantity: <span id="total-quantity"><?php echo $total_quantity; ?></span></li>
							</ul>
							<div class="note">
								<span>Order Note :</span>
								<textarea></textarea>
								<span style="padding-top: 20px;">Taxes and shipping calculated at checkout</span>
							</div>

							<?php if (isset($_SESSION['user_id'])) { ?>
								<form id="checkout-form" action="checkout.php" method="POST">
									<input type="hidden" name="selectedProducts" id="selectedProductsInput">
									<div class="add-tocart-wrap">
										<button type="submit" id="checkout-button" class="add-to-cart">Checkout</button>
									</div>
								</form>
							<?php } else { ?>
								<div class="add-tocart-wraps">
									<a href="login.html" class="add-to-carts">Checkout</a>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- /.cart-area -->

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
									<li><a href="#"><img src="media/img/img/6.png" alt=""></a></li>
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
		<!--=   Product Quick view area       =-->
		<!--=========================-->

		<!-- Quick View -->






	</div>
	<!-- /#site -->
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const checkoutButton = document.getElementById("checkout-button");
			const selectedProductsInput = document.getElementById("selectedProductsInput");

			// Event listener for checkout button
			checkoutButton.addEventListener("click", function(e) {
				e.preventDefault(); // Prevent form submission until validation is done

				const selectedProducts = []; // Array to hold selected product data
				let hasError = false;

				// Loop through each selected product checkbox
				document.querySelectorAll('.select-product:checked').forEach(productCheckbox => {
					const productId = productCheckbox.value;
					const colorSelect = document.querySelector(`[name="color-${productId}"]`);
					const sizeSelect = document.querySelector(`[name="size-${productId}"]`);
					const quantityInput = document.querySelector(`[name="quantity-${productId}"]`);

					// Check if color and size inputs exist for the current product
					const color = colorSelect ? colorSelect.value : '';
					const size = sizeSelect ? sizeSelect.value : '';
					const quantity = quantityInput ? quantityInput.value : 1;

					// If color and size are dropdowns (i.e., need selection), ensure they have a value
					if (colorSelect && !color) {
						hasError = true;
						alert(`Please select a color for the product ID ${productId}.`);
						return;
					}
					if (sizeSelect && !size) {
						hasError = true;
						alert(`Please select a size for the product ID ${productId}.`);
						return;
					}

					// Add valid product data to the array
					selectedProducts.push({
						product_id: productId,
						quantity: quantity,
						color: color,
						size: size
					});
				});

				// If no products are selected, show an alert
				if (selectedProducts.length === 0) {
					alert("Please select at least one product.");
					return;
				}

				// If any error is found in product data (missing color or size), stop submission
				if (hasError) {
					return; // Prevent form submission if there are errors
				}

				// Set the selected products data in the hidden input field
				selectedProductsInput.value = JSON.stringify(selectedProducts);

				// Submit the form
				document.getElementById("checkout-form").submit();
			});
		});
	</script>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			// Select all quantity input elements
			document.querySelectorAll('.quantity-input').forEach(input => {
				input.addEventListener('change', function() {
					// Get the product ID and new quantity
					const productId = this.getAttribute('data-product-id');
					const newQuantity = this.value;

					// Send AJAX request to update the quantity in the database
					fetch('php/update_cart.php', {
							method: 'POST',
							headers: {
								'Content-Type': 'application/x-www-form-urlencoded'
							},
							body: new URLSearchParams({
								'product_id': productId,
								'quantity': newQuantity
							})
						})
						.then(response => response.json()) // Expecting JSON response from server
						.then(data => {
							if (data.success) {
								// Ensure unit_price is a number
								const unitPrice = parseFloat(data.unit_price);
								const newTotalPrice = parseFloat(data.new_total_price);
								const subtotal = parseFloat(data.subtotal);
								const totalQuantity = parseInt(data.total_quantity, 10);

								// Update the unit price, total price for this item, subtotal, and total quantity
								const row = document.querySelector(`#quantity-${productId}`).closest('tr');

								// Update unit price
								const unitPriceElement = row.querySelector('.price-box .price');
								unitPriceElement.textContent = `$${unitPrice.toFixed(2)}`;

								// Update total price
								const totalPriceElement = row.querySelector('.total-price-box .price');
								totalPriceElement.textContent = `$${newTotalPrice.toFixed(2)}`;

								// Update subtotal
								document.querySelector('.cart-subtotal ul li:nth-child(1) span:last-child').textContent = `$${subtotal.toFixed(2)}`;

								// Update total quantity
								document.querySelector('.cart-subtotal ul li:nth-child(2) span:last-child').textContent = `${totalQuantity}`;
							}
						})
						.catch(error => {
							console.error('Error:', error);
						});
				});
			});
		});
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