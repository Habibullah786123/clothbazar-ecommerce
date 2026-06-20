<?php
$page_title = "Baerdenda Checkout-page";
include "includes/header.php";  ?>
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
		box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.2);
		margin-bottom: 10px;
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
		background-color: #495057;
		padding: 10px;
		color: #f4f0f0;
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

	.product-details-p {
		display: flex;
		flex-direction: column;
		margin-top: 20px;
	}

	.product-details-p img {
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
		padding: 15px;
		background-color: #fff;
		border-radius: 8px;
		box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
		margin-bottom: 5px;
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

		.product-details-p {
			flex-direction: row;
		}

		.product-details-p img {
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

		.product-details-p img {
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
<!--=========================-->
<!--=        Breadcrumb         =-->
<!--=========================-->

<section class="breadcrumb-area">
	<div class="container-fluid custom-container">
		<div class="row">
			<div class="col-xl-12">
				<div class="bc-inner">
					<p><a href="index.php">Home |</a> Checkout</p>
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
				<?php
				// Initialize counts
				$totalProducts = 0;
				$selectedCount = 0;

				// Fetch the total number of products in the user's cart
				$totalProductsQuery = "SELECT COUNT(*) as total FROM user_cart WHERE user_id = ?";
				$stmt = mysqli_prepare($conn, $totalProductsQuery);
				mysqli_stmt_bind_param($stmt, 'i', $userid);
				mysqli_stmt_execute($stmt);
				$totalResult = mysqli_stmt_get_result($stmt);
				$totalRow = mysqli_fetch_assoc($totalResult);
				$totalProducts = $totalRow['total']; // Total number of products in the cart
				mysqli_stmt_close($stmt);

				// Check if the request method is POST and if 'selectedProducts' is set
				if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectedProducts'])) {
					$selectedProducts = json_decode($_POST['selectedProducts'], true);

					// Check if selectedProducts is an array and count selected items
					if (is_array($selectedProducts)) {
						$selectedCount = count($selectedProducts); // Count of selected products
					}
				?>
					<div class="header">
						<h4>Package <?php echo htmlspecialchars($selectedCount); ?> of <?php echo htmlspecialchars($totalProducts); ?></h4>
						<p class="shipped-by">Shipped by <span>Barzende</span></p>
					</div>
				<?php
				} else {
				?>
					<div class="header">
						<h4>Package 1 of 1</h4>
						<p class="shipped-by">Shipped by <span>Barzende</span></p>
					</div>
				<?php
				}
				?>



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

								if ($productData['discount'] !== NULL) {
									$price = $productData['price'] - ($productData['price'] * $productData['discount'] / 100);
									$totalPrice = $price * $quantity;
									$realPrice = $productData['price'] * $quantity;
								} else {
									$totalPrice =  $productData['price'] * $quantity;
								}
								// Calculate total price for the product

								$subtotal += $totalPrice;
								$totalQuantity += $quantity;

								// Output the product details
				?>
								<div class="product-details-p">
									<img src="admin/actions/<?php echo htmlspecialchars($productData['image_path']); ?>" alt="Product Image">
									<div class="product-info">
										<p class="product-name"><?php echo htmlspecialchars($productData['name']); ?></p>
										<p class="product-details-p-color">Color: <?php echo htmlspecialchars($color); ?>, Size: <?php echo htmlspecialchars($size); ?></p>
										<p class="product-price">
											<?php
											if ($productData['discount'] !== NULL) {
												echo "<strong>Rs." . number_format($totalPrice, 2) . " <span class='original-price' style='color: #888;'>Rs." . number_format($realPrice, 2) . "</span></strong>";
											} else {
												echo "<strong>Rs." . number_format($totalPrice, 2) . "</strong>";
											} ?>

										</p>
										<p class="product-quantity">Qty: <?php echo htmlspecialchars($quantity); ?></p>
									</div>
								</div>
								<input type="hidden" name="selectedProducts" value='<?php echo json_encode($selectedProducts); ?>'>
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

						if ($productData['discount'] !== NULL) {
							$price = $productData['price'] - ($productData['price'] * $productData['discount'] / 100);
							$totalPrice = $price * $product_quantity;
							$realPrice = $productData['price'] * $product_quantity;
						} else {
							$totalPrice =  $productData['price'] * $product_quantity;
						}
						// Calculate total price for the product
						$subtotal += $totalPrice;
						$totalQuantity += $product_quantity;

						echo "<div class='product-details-p'>
										<img src='admin/actions/" . htmlspecialchars($productData['image_path']) . "' alt='Product Image'>
										<div class='product-info'>
											<p class='product-name'>" . htmlspecialchars($productData['name']) . "</p>
											<p class='product-details-p'>Color: " . htmlspecialchars($product_color) . ", Size: " . htmlspecialchars($product_size) . "</p>
											<p class='product-price'>";

						if ($productData['discount'] !== NULL) {
							echo "<strong>Rs." . number_format($totalPrice, 2) . " <span class='original-price' style='color: #888;'>Rs." . number_format($realPrice, 2) . "</span></strong>";
						} else {
							echo "<strong>Rs." . number_format($totalPrice, 2) . "</strong>";
						}
						echo "
											</p>
											<p class='product-quantity'>Qty: " . htmlspecialchars($product_quantity) . "</p>
										</div>
									  </div>";
						?>
						<input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">
						<input type="hidden" name="product_color" value="<?php echo htmlspecialchars($product_color); ?>">
						<input type="hidden" name="product_size" value="<?php echo htmlspecialchars($product_size); ?>">
						<input type="hidden" name="product_quantity" value="<?php echo htmlspecialchars($product_quantity); ?>">

				<?php
					}
				}
				?>

			</div>
		</div>
		<div class="right-panel">
			<div class="package-section">
				<h4>Payment</h4>
				<p>All transactions are secure and encrypted.</p>
				<div class="payment-options">
					<label class="payment-option">
						<input type="radio" name="paymentMethod" value="cod" checked>
						Cash on Delivery (COD)
					</label>
					<label class="payment-option">
						<input type="radio" name="paymentMethod" value="online">
						Online Payment (Pay Online)
					</label>
					<div class="payment-icons">
						<img src="media/img/3dae7998e4ddfb250b1646b3bf6290c6.png" alt="Visa">
						<img src="media/img/meezan-bank-logo-04.png" alt="Mastercard">
						<img src="media/img/nayapay.jpg" alt="UnionPay">
					</div>
				</div>
			</div>
			<div class="order-summary">
				<h4>Order Summary</h4>
				<div class="summary-item">
					<span>Items Total (<?php echo $totalQuantity; ?> items)</span> <!-- Display total quantity -->
					<span>Rs. <?php echo number_format($subtotal, 2); ?></span>
				</div>
				<div class="summary-item">
					<span>Delivery Charges</span>
					<span>Free</span>
				</div>
				<div class="total">
					<span>Total:</span>
					<span class="total-amount">Rs. <?php echo number_format($subtotal + 0, 2); ?></span>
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
						<!-- /.product-details-p -->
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
<?php include "includes/footer.php";  ?>