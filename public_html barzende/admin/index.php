<?php
include "includes/header.php"; // Ensure the path and filename are correct.
?>

<script>
    function showOrders(status) {
        document.querySelectorAll('.order-section').forEach(section => section.style.display = 'none');
        document.getElementById(status).style.display = 'block';
    }
</script>

<div class="container mt-5">
    <h2 class="text-center mb-4">Order List</h2>

    <!-- Sorting Buttons -->
    <div class="text-center mb-4">
        <button class="btn btn-secondary" onclick="showOrders('pending')">Pending</button>
        <button class="btn btn-secondary" onclick="showOrders('processing')">Processing</button>
        <button class="btn btn-secondary" onclick="showOrders('shipped')">Shipped</button>
        <button class="btn btn-secondary" onclick="showOrders('delivered')">Delivered</button>
        <button class="btn btn-secondary" onclick="showOrders('completed')">Completed</button>
        <button class="btn btn-secondary" onclick="showOrders('cancelled')">Cancelled</button>
        <button class="btn btn-secondary" onclick="showOrders('returned')">Returned</button>
    </div>

    <?php
    $statuses = ['Pending', 'Processing' , 'shipped' , 'delivered' , 'completed' , 'cancelled', 'returned']; // Add more statuses as needed
    foreach ($statuses as $status) { ?>
        <!-- Orders Section -->
        <div id="<?= strtolower($status) ?>" class="order-section">
            <h3 class="text-center mb-4"><?= $status ?> Orders List</h3>
            <div class="col-md-8 " style="width: 100%;">
                <div class="card-body">
                    <?php
                    $query = "
                        SELECT o.id AS order_id, o.order_date, o.payment_method, o.total_amount, o.status,
                               p.name AS product_name, oi.color, oi.size, oi.product_id, oi.price,
                               (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id LIMIT 1) AS image_path, 
                               oi.quantity,CONCAT(u.first_name, ' ', u.last_name) AS customer_name
                        FROM orders o
                        JOIN order_items oi ON o.id = oi.order_id
                        JOIN products p ON oi.product_id = p.id
                        JOIN users u ON o.user_id = u.id
                        WHERE o.status = '$status'
                        ORDER BY o.id DESC";

                    $result = mysqli_query($conn, $query);
                    $current_order_id = null;

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($current_order_id !== $row['order_id']) {
                                if ($current_order_id) echo "</ul></div></div>";
                                $current_order_id = $row['order_id']; ?>
                                
                                <div class='card mb-3 '>
                                    <div class='card-header d-flex' style="justify-content: space-between;">
                                        <div class="">
                                        <strong>Order #<?= $row['order_id'] ?></strong> | Date: <?= date('d-m-Y', strtotime($row['order_date'])) ?>
                                        <span class='badge bg-<?= $row['status'] === 'Pending' ? 'warning' : 'success' ?>'>
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                        </div>
                                        <div class='  d-flex'>
                                            <form method='POST' action='actions/update_orders.php'>
                                                <input type='hidden' name='order_id' value='<?= htmlspecialchars($row['order_id']) ?>'>
                                                <select name='new_status' class='form-select'>
                                                    <?php foreach (['Processing', 'Shipped', 'Delivered', 'Cancelled', 'Completed', 'Returned'] as $option) { ?>
                                                        <option value='<?= $option ?>' <?= $row['status'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                                                    <?php } ?>
                                                </select>
                                                <button type='submit' name='update_status' class='btn btn-primary btn-sm'>Update</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class='card-body'>
                                        <p><strong>Customer Name:</strong> <?= htmlspecialchars($row['customer_name']) ?></p>
                                        <p><strong>Payment Method:</strong> <?= htmlspecialchars($row['payment_method']) ?></p>
                                        <div class='text-end'><strong>Total Amount: Rs. <?= number_format($row['total_amount'], 2) ?></strong></div>
                                        <ul class='list-group'>
                            <?php } ?>
                            
                            <li class='list-group-item d-flex align-items-center flex-wrap'>
                                    <img src='actions/<?= htmlspecialchars($row['image_path']) ?>' alt='<?= htmlspecialchars($row['product_name']) ?>' class='img-fluid rounded me-3' style='max-width: 120px; height: auto;'>
                                <div class='flex-grow-1'>
                                        <strong style='color: black;'><?= htmlspecialchars($row['product_name']) ?></strong>
                                    <p class='mb-1'>Color: <?= htmlspecialchars($row['color']) ?>, Size: <?= htmlspecialchars($row['size']) ?></p>
                                    <p class='mb-0'>Quantity: <?= $row['quantity'] ?>, Price: <?= htmlspecialchars($row['price']) ?> </p>
                                </div>
                            </li>
                        <?php }
                        echo "</ul></div></div>";
                    } else {
                        echo "<p>No order history available.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() { showOrders('pending'); });
</script>

<?php include "includes/footer.php"; ?>
