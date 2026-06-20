<?php
$page_title = "Baerdenda Single-Product-Details-page";
include "includes/header.php";  ?>
<?php
// Get the product ID from the URL
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch the product data from the database
$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);

// Check if product data is available
if ($result && mysqli_num_rows($result) > 0) {
	$product = mysqli_fetch_assoc($result);
} else {
	echo '<script>alert("Product not found."); window.location.href="index.php";</script>';
	exit;
}

?>

<style>
	.color-variation ul li {
		padding-right: 10px;
	}

	.color-variation ul li a {
		display: inline-block;
		width: 60px;
		color: black;
		text-align: center;
		height: 25px;
		border: 2px solid #e2e2e2;
		border-radius: 10px;
	}

	.color-variation ul li a:hover,
	.color-variation ul li.selected a {
		border-color: #e2b56f;
	}

	.color-variation ul li.selected a {
		border-color: #ff6600;
	}



	.rating input[type="radio"] {
		display: none;
		/* Hides the radio buttons */
	}

	.rating label {
		font-size: 30px;
		/* Size of the stars */
		color: #ddd;
		/* Default color for unselected stars */
		cursor: pointer;
		/* Pointer cursor on hover */
		transition: color 0.3s;
		/* Smooth color transition */
	}

	.product-review .reviwer .review-details .star {
		font-size: 20px;
		color: #ccc;
		/* Default star color (gray) */
	}

	.product-review .reviwer .review-details .filled-star {
		color: gold;
		/* Filled star color (gold) */
	}

	.rating input[type="radio"]:checked~label {
		color: #f5b301;
		/* Color for selected stars */
	}

	.rating label:hover,
	.rating label:hover~label {
		color: #f5b301;
		/* Color on hover for stars */
	}
</style>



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
<?php
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch the product data from the database
$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);

// Check if product data is available
if ($result && mysqli_num_rows($result) > 0) {
	$product = mysqli_fetch_assoc($result);
} else {
	echo '<script>alert("Product not found."); window.location.href="products_list.php";</script>';
	exit;
}
?>

<section class="shop-area style-two">
	<div class="container">
		<div class="row">
			<div class="col-xl-12">
				<div class="row">
					<div class="col-lg-6 col-xl-6">
						<!-- Product View Slider -->
						<div class="quickview-slider">
							<div class="slider-for">
								<?php
								// Fetch product images
								$image_query = "SELECT * FROM product_images WHERE product_id = $product_id";
								$image_result = mysqli_query($conn, $image_query);
								while ($image = mysqli_fetch_assoc($image_result)) {
									echo "<div class=''>
                                            <img src='admin/actions/" . $image['image_path'] . "' alt='Thumb'>
                                          </div>";
								}
								?>
							</div>

							<div class="slider-nav">
								<?php
								// Fetch product images again for thumbnails
								mysqli_data_seek($image_result, 0);
								while ($image = mysqli_fetch_assoc($image_result)) {
									echo "<div class=''>
                                            <img src='admin/actions/" . $image['image_path'] . "' alt='thumb'>
                                          </div>";
								}
								?>
							</div>
						</div>
						<!-- /.quickview-slider -->
					</div>
					<!-- /.col-xl-6 -->

					<div class="col-lg-6 col-xl-6">
						<div class="product-details">
							<h5 class="pro-title"><?php echo $product['name']; ?></h5>
							<p>
								<?php
								// Assuming 'description' is stored in the $product array
								$description = $product['description'];

								// Split the description into words
								$words = explode(' ', $description);

								// Check if the description has more than 100 words
								if (count($words) > 50) {
									// Limit the description to 100 words and join them
									$limited_description = implode(' ', array_slice($words, 0, 50)) . '...';
									// Convert newlines to <br> tags
									echo nl2br($limited_description);
								} else {
									// If less than 100 words, print the entire description with newlines converted to <br> tags
									echo nl2br($description);
								}
								?>
							</p>
							<?php
							if ($product['discount'] !== NULL) {
								$sale_price = $product['price'] - ($product['price'] * $product['discount'] / 100);
								echo "<div class='displyer'>";
								echo "<span class='sale-price'>Rs. " . number_format($sale_price, 2) . "</span>";
								echo "<div class='displyer-none'>";
								echo "<span class='original-price' style='color: #888;'>Rs. " . $product['price'] . "</span>";
								echo "<span class='bot-tag'>" . $product['discount'] . "%OFF</span>";
								echo "</div>";
								echo "</div>";
							} else {
								echo "<span class='price'>Rs. " . $product['price'] . "</span>";
							} ?>


							<div class="size-variation">
								<span>Size:</span>
								<select name="size-value" id="size-selection" required>
									<option value="">Select Size</option> <!-- Default option -->
									<?php
									$size_query = "SELECT * FROM product_size WHERE product_id = $product_id";
									$size_result = mysqli_query($conn, $size_query);
									while ($size = mysqli_fetch_assoc($size_result)) {
										echo "<option value='" . $size['size'] . "'>" . $size['size'] . "</option>";
									}
									?>
								</select>
							</div>

							<div class="color-variation">
								<span>Color:</span>
								<ul id="color-selection">
									<?php
									$color_query = "SELECT * FROM product_color WHERE product_id = $product_id";
									$color_result = mysqli_query($conn, $color_query);
									while ($color = mysqli_fetch_assoc($color_result)) {
										echo '<li><a href="#!" data-color="' . htmlspecialchars($color['color']) . '">' . htmlspecialchars($color['color']) . '</a></li>';
									}
									?>
								</ul>

							</div>

							<div class="add-tocart-wrap">
								<div class="cart-plus-minus-button">
									<input type="number" value="1" id="quantity" name="product_quantity" class="cart-plus-minus" min="1">
								</div>

								<!--PRODUCT ADD TO CART-->
								<?php
								if (isset($_SESSION['user_id'])) {
								?>
									<form id="cart-form-<?php echo $product_id; ?>" action="php/save_cart.php" method="POST" style="display: inline;">
										<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
										<input type="hidden" id="selected-color" name="product_color" value="">
										<input type="hidden" id="selected-size" name="product_size" value="">
										<input type="hidden" id="selected-quantity" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
										<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
										<button type="submit" class="add-to-cart" onclick="submitCartForm(<?php echo $product_id; ?>)"><i class="flaticon-shopping-purse-icon"></i>Add To Cart</button>
									</form>
									<!-- Checkout Form (Remains unchanged) -->
									<form method="post" action="checkout.php" onsubmit="return validateCheckout()">
										<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
										<input type="hidden" id="selected-color2" name="product_color" value="">
										<input type="hidden" id="selected-size2" name="product_size" value="">
										<input type="hidden" id="selected-quantity2" name="product_quantity" value="">
										<button type="submit" class="add-to-carts">Buy Now</button>
									</form>


								<?php
								} else {
								?>
									<form id="cart-form-<?php echo $product_id; ?>" action="php/session_cart.php" method="POST" style="display: inline;">
										<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
										<input type="hidden" id="selected-color" name="product_color" value="">
										<input type="hidden" id="selected-size" name="product_size" value="">
										<input type="hidden" id="selected-quantity" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
										<input type="hidden" name="return_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> <!-- Pass current page URL -->
										<button type="submit" class="add-to-cart" onclick="submitCartForm(<?php echo $product_id; ?>)"><i class="flaticon-shopping-purse-icon"></i>Add To Cart</button>
									</form>
									<form action="login.html">
										<button type="submit" class="add-to-carts">Buy Now</button>
									</form>
								<?php
								}
								?>

							</div>

							<!-- <div class="product-social">
										<span>Share:</span>
										<ul>
											<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
											<li><a href="#"><i class="fab fa-twitter"></i></a></li>
											<li><a href="#"><i class="fab fa-instagram"></i></a></li>
											<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
										</ul>
									</div> -->
						</div>
						<!-- /.product-details -->
					</div>


					<!-- /.col-xl-6 -->

					<div class="col-xl-12">
						<div class="product-des-tab">
							<ul class="nav nav-tabs " role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">DESCRIPTION</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">ADDITIONAL INFORMATION</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">REVIEWS (1)</a>
								</li>
							</ul>
							<div class="tab-content" id="myTabContent">
								<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
									<div class="prod-bottom-tab-sin description">
										<h5>Description</h5>
										<p><?php echo nl2br($description); ?></p>

									</div>


								</div>
								<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
									<div class="prod-bottom-tab-sin">
										<h5>Additional information</h5>
										<div class="info-wrap">
											<div class="sin-aditional-info">
												<div class="first">
													Brand
												</div>
												<div class="secound">
													<?php echo $product['brand']; ?>
												</div>
											</div>
											<div class="sin-aditional-info">
												<div class="first">
													Category
												</div>
												<div class="secound">
													<?php echo $product['category']; ?>
												</div>
											</div>
											<div class="sin-aditional-info">
												<div class="first">
													Gender
												</div>
												<div class="secound">
													<?php echo $product['gender']; ?>
												</div>
											</div>
											<div class="sin-aditional-info">
												<div class="first">
													Colors
												</div>
												<div class="secound">
													<?php
													$color_query = "SELECT * FROM product_color WHERE product_id = $product_id";
													$color_result = mysqli_query($conn, $color_query);
													while ($color = mysqli_fetch_assoc($color_result)) {
														echo  $color['color'] . ',';
													}
													?>
												</div>
											</div>
											<div class="sin-aditional-info">
												<div class="first">
													Sizes
												</div>
												<div class="secound">
													<?php
													$size_query = "SELECT * FROM product_size WHERE product_id = $product_id";
													$size_result = mysqli_query($conn, $size_query);
													while ($size = mysqli_fetch_assoc($size_result)) {
														echo  $size['size'] . ",";
													}
													?>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
									<?php
									$reviewsql = "SELECT r.rating, r.review_text, r.created_at, r.image, u.first_name
											FROM reviews r
											JOIN users u ON r.user_id = u.id
											WHERE r.product_id = ?
											ORDER BY r.created_at DESC";

									$reviewstmt = $conn->prepare($reviewsql);
									$reviewstmt->bind_param("i", $product_id);
									$reviewstmt->execute();
									$reviewresult = $reviewstmt->get_result();
									?>

									<div class="prod-bottom-tab-sin">
										<h5>Review (<?php echo $reviewresult->num_rows; ?>)</h5>
										<div class="product-review">
											<?php while ($reviewrow = $reviewresult->fetch_assoc()): ?>
												<div class="reviwer" style="display: flex;">
													<?php
													// Check if the image is available; if not, use the default placeholder
													$image_path = !empty($reviewrow['image']) ? 'media/' . htmlspecialchars($reviewrow['image']) : 'media/images/reviewer.png';
													?>
													<img src="<?php echo $image_path; ?>" style="max-width: 200px;" alt="Reviewer Image">
													<div class="review-details">
														<span>Posted by <?php echo htmlspecialchars($reviewrow['first_name']); ?> - Published on <?php echo date("F j, Y", strtotime($reviewrow['created_at'])); ?></span>
														<div class="rating">
															<?php
															// Display the star rating based on the rating value
															for ($i = 1; $i <= 5; $i++) {
																$class = $i <= $reviewrow['rating'] ? 'filled-star' : '';
																echo '<span class="star ' . $class . '">&#9733;</span>';
															}
															?>
														</div>
														<p><?php echo nl2br(htmlspecialchars($reviewrow['review_text'])); ?></p>
													</div>
												</div>
											<?php endwhile;
											// Query to check if the user has already reviewed the product
											$checkReviewSql = "SELECT COUNT(*) AS review_count FROM reviews WHERE product_id = ? AND user_id = ?";
											$checkReviewStmt = $conn->prepare($checkReviewSql);
											$checkReviewStmt->bind_param("ii", $product_id, $userid);  // Bind product_id and user_id
											$checkReviewStmt->execute();
											$reviewResult = $checkReviewStmt->get_result();
											$reviewData = $reviewResult->fetch_assoc();

											// Check if the user has already reviewed the product
											if ($reviewData['review_count'] > 0) {
												// The user has already reviewed this product
												echo "<p>You have already reviewed this product.</p>";
											} else {
												// The user has not reviewed this product yet, so display the review form
											?>
												<form action="php/submit_review.php" method="POST" enctype="multipart/form-data">
													<input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">
													<input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userid); ?>">
													<div class="add-your-review">
														<h6>ADD A REVIEW</h6>
														<p>YOUR RATING* </p>
														<div class="rating" style="direction: rtl;">
															<input type="radio" id="star5" name="rating" value="5" required>
															<label for="star5">&#9733;</label>
															<input type="radio" id="star4" name="rating" value="4">
															<label for="star4">&#9733;</label>
															<input type="radio" id="star3" name="rating" value="3">
															<label for="star3">&#9733;</label>
															<input type="radio" id="star2" name="rating" value="2">
															<label for="star2">&#9733;</label>
															<input type="radio" id="star1" name="rating" value="1">
															<label for="star1">&#9733;</label>
														</div>

														<div class="raing-form">
															<textarea name="rating-form" placeholder="Write your review here..." required></textarea>
															<input type="file" name="image" accept="image/*" required>
														</div>
														<div class="add-tocart-wrap">
															<button type="submit" class="add-to-carts">Submit</button>
														</div>
													</div>
												</form>
											<?php
											}
											?>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /.product-des-tab -->
			</div>
		</div>
	</div>
	</div>
</section>

<!-- /.shop-area -->

<!--=========================-->
<!--=   Product Quick view area      =-->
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


</div>
<!-- /#site -->
<script>
	// Color selection
	document.querySelectorAll('#color-selection li a').forEach(function(colorElement) {
		colorElement.addEventListener('click', function() {
			const selectedColor = this.getAttribute('data-color');
			document.getElementById('selected-color').value = selectedColor;
			document.getElementById('selected-color2').value = selectedColor;
		});
	});


	// Size selection
	document.getElementById('size-selection').addEventListener('change', function() {
		document.getElementById('selected-size').value = this.value;
		document.getElementById('selected-size2').value = this.value;
	});

	// Quantity selection (add event before form submission)
	document.querySelectorAll('form').forEach(function(form) {
		form.addEventListener('submit', function() {
			let quantityValue = document.getElementById('quantity').value;
			document.getElementById('selected-quantity').value = quantityValue;
			document.getElementById('selected-quantity2').value = quantityValue;
		});
	});

	// Checkout form validation
</script>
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





<?php include "includes/footer.php";  ?>