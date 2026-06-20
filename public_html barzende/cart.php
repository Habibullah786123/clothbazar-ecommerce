<?php
$page_title = "Baerdenda Cart-page";
include "includes/header.php";
?>


<!--=========================-->
<!--=        Breadcrumb         =-->
<!--=========================-->

<section class="breadcrumb-area">
	<div class="container-fluid custom-container">
		<div class="row">
			<div class="col-xl-12">
				<div class="bc-inner">
					<p><a href="index.php">Home |</a> Cart</p>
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
								$cartquery = "SELECT uc.*, p.name, p.price,p.discount, pi.image_path 
								FROM user_cart uc 
								JOIN products p ON uc.product_id = p.id 
								JOIN product_images pi ON p.id = pi.product_id 
								WHERE uc.user_id = $userid 
								GROUP BY uc.product_id";
								$cartresult = mysqli_query($conn, $cartquery);
								$cart_datas = mysqli_fetch_all($cartresult, MYSQLI_ASSOC);

								// Function to limit words
								function limitWords($text, $maxWords = 4)
								{
									$words = explode(' ', $text); // Split text into words
									if (count($words) > $maxWords) {
										return implode(' ', array_slice($words, 0, $maxWords)) . '..'; // Limit to maxWords and add ellipsis
									} else {
										return $text; // Return original text if within limit
									}
								}

								foreach ($cart_datas as $cart_data) {
									$color = $cart_data['color'];
									$size = $cart_data['size'];

									$color_options = fetchColorOptions($conn, $cart_data['product_id']);
									$size_options = fetchSizeOptions($conn, $cart_data['product_id']);

									if ($cart_data['discount'] !== NULL) {
										$price = $cart_data['price'] - ($cart_data['price'] * $cart_data['discount'] / 100);
										
									} else {
										$price=  $cart_data['price'] ;
									}

									$total_price = $price * $cart_data['quantity'];
									$subtotal += $total_price;
									$total_quantity += $cart_data['quantity'];


									
									// Limit the name to 5 words
									$limited_name = limitWords($cart_data['name']);

									echo "<tr>";
									echo "<td><input type='checkbox' name='select_product[]' value='{$cart_data['product_id']}' class='select-product'></td>";
									echo "<td><a href='php/remove_cart.php?remove_id={$cart_data['product_id']}'>X</a></td>";
									echo "<td>
										<a href='product-fullwidth.php?id={$cart_data['product_id']}'>
											<div class='product-image'>
												<img alt='{$cart_data['name']}' src='admin/actions/{$cart_data['image_path']}'>
											</div>
										</a>
									</td>";
									// Use the limited name in the title
									echo "<td><div class='product-title'>
                					<a href='product-fullwidth.php?id={$cart_data['product_id']}'>$limited_name</a></div></td>";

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
									if ($cart_data['discount'] !== NULL) {
										echo "<td><span class='price'>Rs" . number_format($price, 2) ."</span><br/>";
											echo "<span class='original-price' style='color: #888;'>Rs.{$cart_data['price']}</span></td>";
										}else 
										{
											echo "<td><span class='price'>Rs.{$cart_data['price']}</span></td>";
										}
											echo "<td><span class='total-price'>Rs.".number_format($total_price ,2)."</span></td>";
										echo "</tr>";
								}
							} elseif (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
								function limitWords($text, $maxWords = 4)
								{
									$words = explode(' ', $text); // Split text into words
									if (count($words) > $maxWords) {
										return implode(' ', array_slice($words, 0, $maxWords)) . '..'; // Limit to maxWords and add ellipsis
									} else {
										return $text; // Return original text if within limit
									}
								}
								foreach ($_SESSION['cart'] as $item) {
									$product_id = $item['product_id'];
									$quantity = $item['quantity'];
									$color = $item['color'];
									$size = $item['size'];

									// Fetch product details from the database
									$product_query = "SELECT p.name, p.price,p.discount, pi.image_path 
									FROM products p 
									JOIN product_images pi ON p.id = pi.product_id 
									WHERE p.id = $product_id";
									$product_result = mysqli_query($conn, $product_query);
									$product_data = mysqli_fetch_assoc($product_result);
									// Fetch available color options for the product
									$color_options = fetchColorOptions($conn, $product_id);
									// Fetch available size options for the product
									$size_options = fetchSizeOptions($conn, $product_id);

									if ($product_data['discount'] !== NULL) {
										$price = $product_data['price'] - ($product_data['price'] * $product_data['discount'] / 100);
										
									} else {
										$price=  $product_data['price'] ;
									}
									// Calculate total price for the current product
									$total_price = $price * $quantity;
									$subtotal += $total_price;
									$total_quantity += $quantity;

									$limited_names = limitWords($product_data['name']);

									echo "<tr>";
									echo "<td><input type='checkbox' name='select_product[]' value='{$product_id}' class='select-product'></td>";
									echo "<td><a href='php/remove_cart.php?remove_id={$product_id}'>X</a></td>";
									echo "<td>
                                            <a href='product-fullwidth.php?id={$product_id}'>
                                                <div class='product-image'>
                                                    <img alt='{$product_data['name']}' src='admin/actions/{$product_data['image_path']}'>
                                                </div>
                                            </a>
                                          </td>";
									echo "<td><div class='product-title'>
                                            <a href='product-fullwidth.php?id={$product_id}'>$limited_names</a></div></td>";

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
									if ($product_data['discount'] !== NULL) {
									echo "<td><span class='price'>Rs" . number_format($price, 2) ."</span><br/>";
										echo "<span class='original-price' style='color: #888;'>Rs.{$product_data['price']}</span></td>";
									}else 
									{
										echo "<td><span class='price'>Rs.{$product_data['price']}</span></td>";
									}
										echo "<td><span class='total-price'>Rs.".number_format($total_price ,2)."</span></td>";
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
						<li>Sub-Total: <span id="subtotal">Rs. <?php echo number_format($subtotal, 2); ?></span></li>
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
							<div class=" add-tocart-wrap">
								<button type="submit" id="checkout-button" class="add-to-cart">Checkout</button>
							</div>
						</form>
					<?php } else { ?>
						<div class="add-tocart-wrap">
							<a href="login.html" class="add-to-cart">Checkout</a>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /.cart-area -->

<?php include "includes/footer.php"; ?>

<!--=========================-->
<!--=   Footer area      =-->
<!--=========================-->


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