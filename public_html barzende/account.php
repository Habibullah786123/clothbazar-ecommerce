<?php
$page_title = "Baerdenda Orders-page";
include "includes/header.php";
?>
<style>
	.card-header{
		background-color: #363b41;
        color: #fff;
        padding: 10px;
        font-weight: 600;
        text-transform: uppercase;
	}
</style>

<section class="breadcrumb-area">
	<div class="container-fluid custom-container">
		<div class="row">
			<div class="col-xl-12">
				<div class="bc-inner">
					<p><a href="index.php">Home |</a> Account</p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if (isset($_SESSION['user_id'])): ?>
	<section class="account-area py-5">
		<div class="container">
			<div class="row">
				<!-- User Account Details -->
				<div class="col-md-4">
					<div class="card">
						<div class="card-header text-white">Account Details</div>
						<div class="card-body">
							<ul class="list-unstyled">
								<?php
								$sqli = "SELECT * FROM users WHERE id = $userid";
								$userdata = mysqli_query($conn, $sqli);
								$usersdatas = mysqli_fetch_assoc($userdata);

								$sqlis = "SELECT * FROM user_addresses WHERE user_id = $userid";
								$userdatas = mysqli_query($conn, $sqlis);
								$useraddress = mysqli_fetch_assoc($userdatas);
								?>
								<li><strong><?php echo htmlspecialchars($_SESSION['first_name']) . ' ' . htmlspecialchars($_SESSION['last_name']); ?></strong></li>
								<li>Email: <?php echo $usersdatas['email']; ?></li>
								<li>Phone: <?php echo $usersdatas['phone']; ?></li>
								<li>Address: <?php echo $useraddress['address']; ?></li>
							</ul>
						</div>
					</div>
				</div>

				<!-- Order History -->
				<div class="col-md-8">
					<div class="card">
						<div class="card-header text-white ">Order History</div>
						<div class="card-body">
							<?php
							// Query to fetch orders with product details, including color and size
							$query = "
                            SELECT o.id AS order_id, o.order_date, o.payment_method, o.total_amount, o.status,
                                   p.name AS product_name, oi.color, oi.size, oi.product_id,
                                   (SELECT pi.image_path 
                                    FROM product_images pi 
                                    WHERE pi.product_id = p.id 
                                    LIMIT 1) AS image_path, 
                                   oi.quantity
                            FROM orders o
                            JOIN order_items oi ON o.id = oi.order_id
                            JOIN products p ON oi.product_id = p.id
                            WHERE o.user_id = $userid
                            ORDER BY o.id DESC";

							$result = mysqli_query($conn, $query);

							$current_order_id = null;

							// Display orders with product details, including color and size
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    if ($current_order_id !== $row['order_id']) {
                                        if ($current_order_id !== null) {
                                            echo "</ul>
                                                
                                            </div>
                                        </div>"; // Close previous card
                                        }
                                        $current_order_id = $row['order_id'];
                                        echo "
                                        <div class='card mb-3'>
                                            <div class='card-header'>
                                                <strong>Order #{$row['order_id']}</strong> | Date: " . date('d-m-Y', strtotime($row['order_date'])) . "
                                                <span class='badge bg-" . ($row['status'] == 'Pending' ? 'warning' : 'success') . "'>
                                                    " . ucfirst($row['status']) . "
                                                </span>
												
												<div class='text-end mt-3'>";
                                
                                // Show Cancel Button only if order status is 'Pending'
                                if ($row['status'] == 'Pending') {
                                    echo "<button onclick='cancelOrder(" . $current_order_id . ")' class='btn btn-danger btn-sm'>Cancel Order</button>";
                                }

                                echo "</div>
                                            </div>
                                            <div class='card-body'>
                                                <p><strong>Payment Method:</strong> " . htmlspecialchars($row['payment_method']) . "</p>
												<div class='text-end'>
                                                    <strong>Total Amount: PKR " . number_format($row['total_amount'], 2) . "</strong>
                                                </div>
                                                <ul class='list-group'>
                                        ";
                                    }
                                    echo "
                                    <li class='list-group-item d-flex align-items-center flex-wrap'>
                                        <a href='product-fullwidth.php?id=" . htmlspecialchars($row['product_id']) . "' class='me-3'>
                                            <img src='admin/actions/" . htmlspecialchars($row['image_path']) . "' alt='" . htmlspecialchars($row['product_name']) . "' class='img-fluid rounded' style='max-width: 120px; height: auto;'>
                                        </a>
                                        <div class='flex-grow-1'>
                                            <a href='product-fullwidth.php?id=" . htmlspecialchars($row['product_id']) . "'>
                                                <strong style='color: black;'>" . htmlspecialchars($row['product_name']) . "</strong>
                                            </a>
                                            <p class='mb-1'>Color: " . htmlspecialchars($row['color']) . ", Size: " . htmlspecialchars($row['size']) . "</p>
                                            <p class='mb-0'>Quantity: " . $row['quantity'] . "</p>
                                        </div>
                                    </li>";
                                }
                                echo "</ul>
                                    
                                </div>
                            </div>"; // Close last card
                            } else {
                                echo "<p>No order history available.</p>";
                            }
                            ?>

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php else: ?>
	<p>User not logged In</p>
<?php endif; ?>

<script>
	function cancelOrder(orderId) {
		if (confirm('Are you sure you want to cancel this order?')) {
			var xhttp = new XMLHttpRequest();
			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					alert('Order cancelled successfully');
					location.reload();
				}
			};
			xhttp.open("GET", "php/cancel_order.php?order_id=" + orderId, true);
			xhttp.send();
		}
	}
</script>

<?php include "includes/footer.php"; ?>
