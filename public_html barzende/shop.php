<?php
$page_title = "Baerdenda Shop-page";
include "includes/header.php";  ?>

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
					<!-- <div class="order-2 order-lg-1 col-lg-3 col-xl-3">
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
					</div> -->
					<!-- /.col-xl-3 -->
					<div class="col-12">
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
                                  		GROUP BY p.id ORDER BY id DESC"; // Fetching one image per product
										$result = mysqli_query($conn, $query);

										if (mysqli_num_rows($result) > 0) {
											while ($row = mysqli_fetch_assoc($result)) {
										?>
												<div class="col-sm-6 col-xl-3">
													<div class="sin-product style-two">
														<div class="pro-img">
															<img src="<?php echo 'admin/actions/' . $row['image_path']; ?>" alt="product-img">
														</div>
														<?php if ($row['discount'] !== null) { ?>
															<span class="new-tag">SALE <?php echo $row['discount'] ?>%</span>
														<?php } ?>
														<div class="mid-wrapper">
															<h5 class="pro-title">
																<a href="product-fullwidth.php?id=<?php echo $row['id']; ?>">
																<?php
															$titel = $row['name'];
															$words = explode(' ', $titel);
															if (count($words) > 8) {
																$limited_titel = implode(' ', array_slice($words, 0, 8)) . '...';
																echo ($limited_titel);
															} else {
																echo ($titel);
															}
															?>
																</a>
															</h5>
															<a href="product-fullwidth.php?id=<?php echo $row['id']; ?>">
															<p><?php echo $row['gender']; ?>/
															<?php
															if ($row['discount'] !== NULL) {
																$sale_price = $row['price'] - ($row['price'] * $row['discount'] / 100);
																echo "<span class='sale-price'>Rs." . number_format($sale_price, 2) . "</span><br>";
																echo "<span class='original-price' style='color: #888;'>Rs." . $row['price'] . "</span>";
																echo "<span class='bot-tag'>" . $row['discount'] . "%OFF</span>";
															} else {
																echo "<span class='price'>Rs." . $row['price'] . "</span>";
															} ?>
															</p>
														</a>
														</div>
														<div class="icon-wrapper">
															<div class="pro-icon">
																<ul>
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
														<div class="pro-img" style="position: relative; z-index: 1;">
															<a href="product-fullwidth.php?id=<?php echo htmlspecialchars($row['id']); ?>" style="position: relative; z-index: 2;">
																<img src="<?php echo 'admin/actions/' . htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
															</a>
														</div>
														<?php if ($row['discount'] !== null) { ?>
															<span class="new-tag" style=" z-index: 3;">SALE <?php echo $row['discount'] ?>% </span>
														<?php } ?>
													</div>
															<!-- Product Details -->
															<div class="col-md-7 col-lg-6 col-xl-8">
														<div class="list-pro-det" style="display: grid;">
															<h5 class="pro-title">
																<a href="product-fullwidth.php?id=<?php echo htmlspecialchars($row['id']); ?>">
																	<?php echo htmlspecialchars($row['name']); ?>
																</a>
															</h5>
															<a href="product-fullwidth.php?id=<?php echo htmlspecialchars($row['id']); ?>">
																<p>

																	<?php
																	// Assuming you have a 'description' field in your products table
																	$description = $row['description'];

																	if (strlen($description) > 250) {
																		echo nl2br(substr($description, 0, 250)) . '...';
																	} else {
																		echo nl2br($description);
																	}
																	?>
																</p>
																<?php
															if ($row['discount'] !== NULL) {
																$sale_price = $row['price'] - ($row['price'] * $row['discount'] / 100);
																echo "<span class='sale-price'>Rs. " . number_format($sale_price, 2) . "</span><br>";
																echo "<span class='original-price' style='color: #888;'>Rs. " . $row['price'] . "</span>";
																echo "<span class='bot-tag'>" . $row['discount'] . "%OFF</span>";
															} else {
																echo "<span class='price'>Rs. " . $row['price'] . "</span>";
															} ?>
															</a>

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
		<?php include "includes/footer.php";  ?>