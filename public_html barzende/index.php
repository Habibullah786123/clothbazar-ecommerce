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

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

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

	

	/* General slider wrapper styling */
	/* General Modal Styling */
	.modal-dialog {
		max-width: 90%;
		/* Default max-width for smaller screens */
		margin: 0 auto;
	}

	/* Large Screens (Desktops) */
	@media (min-width: 1200px) {
		.modal-dialog {
			max-width: 35%;
			/* Larger modal width for desktops */
		}
	}

	/* Medium Screens (Laptops and Tablets in landscape) */
	@media (min-width: 992px) and (max-width: 1199px) {
		.modal-dialog {
			max-width: 50%;
			/* Medium modal width for laptops */
		}
	}

	/* Tablets in portrait mode */
	@media (min-width: 768px) and (max-width: 991px) {
		.modal-dialog {
			max-width: 60%;
			/* Slightly wider for portrait tablets */
		}
	}

	/* Small Screens (Mobile devices) */
	@media (max-width: 767px) {
		.modal-dialog {
			max-width: 98%;
			/* Almost full-screen width on mobile */
		}
	}

	/* Large screens (desktops) */
	@media (min-width: 1441px) {
		.slider-wrapper img {
			height: 700px;
		}
	}

	/* Laptop screens */
	@media (min-width: 1024px) and (max-width: 1440px) {
		.slider-wrapper img {
			height: 550px;
		}
	}

	/* Tablets */
	@media (min-width: 768px) and (max-width: 1023px) {
		.slider-wrapper img {
			height: 400px;
		}
	}

	/* Mobile devices */
	@media (min-width: 467px) and (max-width: 786px) {
		.slider-wrapper img {
			height: 300px;
		}
	}

	@media (max-width: 467px) {
		.slider-wrapper img {
			height: 170px;
		}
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

					<div class="col-lg-6 col-lg-6-23 col-xl-2">
						<div class="logo">
							<a href="index.php">
								<img src="media/images/logo.png" alt="">
							</a>
						</div>
					</div>

					<!-- Main menu
					============================================= -->

					<div class="col-lg-12 col-xl-7 col-xl-7-23 order-lg-3 order-xl-2 menu-container">
						<div class="mainmenu">
							<ul id="navigation">
								<li><a href="index.php" class="active">home</a>
								</li>
								<li class="has-child"><a href="shop.php">Men</a>
									<ul class="sub-menu">
										<li><a href="mens_hoodies.php">Hoodies</a></li>
									</ul>
								</li>
								<li class="has-child"><a href="shop.php">Woman</a>
									<ul class="sub-menu">
										<li><a href="woman_hoodies.php">Hoodies</a></li>
									</ul>
								</li>

								<li><a href="account.php">Orders</a></li>
								<li><a href="cart.php">Cart</a></li>
								<li><a href="contact.php">CONTACT</a></li>
								<li><a href="about.php">About Us</a></li>
							</ul>
						</div>
					</div>
					<!--Main menu end-->
					<div class="col-lg-6 col-xl-3 col-xl-3-23 order-lg-2 order-xl-3">
						<div class="header-right-one">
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
								<li class="top-cart">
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
							<li><a href="mens_Hoodies.php">Hoodies</a></li>
						</ul>
					</li>
					<li>
						<a href="#" class="link">Woman<i class="fa fa-chevron-down"></i></a>
						<ul class="submenu">
							<li><a href="woman_Hoodies.php">Hoodies</a></li>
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

		<!--=========================-->
		<!--=        Slider         =-->
		<!--=========================-->


		<section class="slider-wrapper">
			<div class="slider-start slider-1 owl-carousel owl-theme">

				<?php
				include("db_connect.php");

				// Fetch slider data
				$sql = "SELECT * FROM sliders ORDER BY id DESC";
				$result = $conn->query($sql);

				if ($result->num_rows > 0) {
					while ($row = $result->fetch_assoc()) {
						echo '
        	<div class="item">
            <img src="admin/actions/' . $row["image_url"] . '" alt="" style="border-radius: 0px;">
            <div class="container-fluid custom-container slider-content">
                <div class="row align-items-center">
                    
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
		<!-- <section class="main-product">
			<div class="container container-two">
				<div class="section-heading">
					<h3>Category Display</h3> 
				</div>
				<div class="row">
					<div class="col-xl-12">
						<div class="pro-tab-filter">
							<div class="grid row">

							<?php
							/*
$sql = "SELECT * FROM category";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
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
    echo "<p>No results found</p>";
}
*/
							?>


							</div>
						</div>
					</div>
				</div>
			</div>
		</section> -->
		<!-- banner -->

		<!--=========================-->
		<!--=        Product Filter      =-->
		<!--=========================-->


		<section class="main-product">
			<div class="container container-two">
				<?php
				// Fetch distinct categories from the database
				$categoryQuery = "SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY id DESC";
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
												  AND status = 'active'
                                                  GROUP BY p.id  ORDER BY id DESC"; // Fetch one image per product
										$productResult = mysqli_query($conn, $productQuery);

										if (mysqli_num_rows($productResult) > 0) {
											while ($row = mysqli_fetch_assoc($productResult)) {
										?>
												<div class="grid-item three col-6 col-md-6 col-lg-4 col-xl-3">
													<div class="sin-product style-one">
														<div class="pro-img">
															<img src="<?php echo 'admin/actions/' . $row['image_path']; ?>" alt="product-img">
														</div>


														<?php if ($row['discount'] !== null) { ?>
															<span class="new-tag">SALE <?php echo $row['discount'] ?>%</span>
														<?php } ?>
														<div class="mid-wrapper">
															<h5 class="pro-title"><a href="product-fullwidth.php?id=<?php echo $row['id']; ?>">

																	<?php
																	$titel = $row['name'];
																	$words = explode(' ', $titel);
																	if (count($words) > 9) {
																		$limited_titel = implode(' ', array_slice($words, 0, 9)) . '...';
																		echo ($limited_titel);
																	} else {
																		echo ($titel);
																	}
																	?></a></h5>
															<?php
															if ($row['discount'] !== NULL) {
																$sale_price = $row['price'] - ($row['price'] * $row['discount'] / 100);
																echo "<div class='displyer'>";
																echo "<span class='sale-price'>Rs. " . number_format($sale_price, 2) . "</span>";
																echo "<div class='displyer-none'>";
																echo "<span class='original-price' style='color: #888;'>Rs. " . $row['price'] . "</span>";
																echo "<span class='bot-tag'>" . $row['discount'] . "%OFF</span>";
																echo "</div>";
																echo "</div>";
															} else {
																echo "<span class='price'>Rs. " . $row['price'] . "</span>";
															} ?>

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


		<!-- /.feature-area -->

		<!--=========================-->
		<!--=   Product  area Two   =-->
		<!--=========================-->


		<!-- main-product -->

		<!--=========================-->
		<!--=   Discount Countdown area   =-->
		<!--=========================-->



		<!--=========================-->
		<!--=   Small Product area    =-->
		<!--=========================-->




		<!--=========================-->
		<!--=   Instagram area      =-->
		<!--=========================-->


		<!-- /.instagram-area end-->

		<!--=========================-->
		<!--=   Footer area      =-->
		<!--=========================-->



		<!--=========================-->
		<!--=   Popup area      =-->
		<!--=========================-->




		<!-- Popup -->



		<!--=========================-->
		<!--=   Product Quick view area    =-->
		<!--=========================-->

		<!-- Quick View -->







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
		<?php include "includes/footer.php";  ?>