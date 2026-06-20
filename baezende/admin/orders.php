<?php
session_start();
include "actions/db_connect.php"; // Ensure the path and filename are correct.

// Check if the user is logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // If logged in, allow access to the index page
    $_SESSION['name'];
} else {
    // If not logged in, redirect to the login page
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Drop Down Sidebar Menu | CodingLab</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class='bx bxl-c-plus-plus'></i>
            <span class="logo_name">CodingLab</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="index.php">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link_name">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="orders.php">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link_name">Orders</span>
                </a>
            </li>
            <!-- <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-collection'></i>
            <span class="link_name">Category</span>
          </a>
          <i class='bx bxs-chevron-down arrow' onclick="toggleSubMenu(this)"></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Category</a></li>
          <li><a href="#">HTML & CSS</a></li>
          <li><a href="#">JavaScript</a></li>
          <li><a href="#">PHP & MySQL</a></li>
        </ul>
      </li> -->
            <!-- <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-book-alt'></i>
            <span class="link_name">Posts</span>
          </a>
          <i class='bx bxs-chevron-down arrow' onclick="toggleSubMenu(this)"></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Posts</a></li>
          <li><a href="#">Web Design</a></li>
          <li><a href="#">Login Form</a></li>
          <li><a href="#">Card Design</a></li>
        </ul>
      </li> -->
            <li>
                <a href="category.php">
                    <i class='bx bx-pie-chart-alt-2'></i>
                    <span class="link_name">Category</span>
                </a>
            </li>
            <li>
                <a href="tables.php">
                    <i class='bx bx-line-chart'></i>
                    <span class="link_name">tables</span>
                </a>
            </li>
            <li>
                <div class="iocn-link">
                    <a href="#">
                        <i class='bx bx-plug'></i>
                        <span class="link_name">Plugins</span>
                    </a>
                    <i class='bx bxs-chevron-down arrow' onclick="toggleSubMenu(this)"></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" href="#">Plugins</a></li>
                    <li><a href="#">UI Face</a></li>
                    <li><a href="#">Pigments</a></li>
                    <li><a href="#">Box Icons</a></li>
                </ul>
            </li>
            <li>
                <a href="#">
                    <i class='bx bx-compass'></i>
                    <span class="link_name">Explore</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bx-history'></i>
                    <span class="link_name">History</span>
                </a>
            </li>
            <li>
                <a href="user.php">
                    <i class='bx bx-cog'></i>
                    <span class="link_name">Uesr</span>
                </a>
            </li>
            <li>
                <div class="profile-details">
                    <div class="profile-content">
                    </div>
                    <div class="name-job">
                        <div class="profile_name">Prem Shahi</div>
                        <div class="job">Web designer</div>
                    </div>
                    <i class='bx bx-log-out'></i>
                </div>
            </li>
        </ul>
    </div>
    <section class="home-section">
        <div class="home-content">
            <i class='bx bx-menu'></i>
        </div>


        <h2>Order List</h2>
<div class="container">
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Customer Name</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Order Date</th>
                    <th>Product Title</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Color</th>
                    <th>Size</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $orderQuery = "
                    SELECT 
                        o.id AS order_id, 
                        o.user_id, 
                        o.total_amount, 
                        o.payment_method, 
                        o.order_date,
                        oi.product_id, 
                        oi.quantity, 
                        oi.price, 
                        oi.color, 
                        oi.size, 
                        p.name AS product_title, 
                        CONCAT(u.first_name, ' ', u.last_name) AS customer_name
                    FROM orders o
                    JOIN order_items oi ON o.id = oi.order_id
                    JOIN products p ON oi.product_id = p.id
                    JOIN users u ON o.user_id = u.id
                    ORDER BY o.order_date DESC
                ";

                $result = mysqli_query($conn, $orderQuery);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['order_id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['user_id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['customer_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['total_amount']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['payment_method']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['order_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['product_title']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['quantity']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['price']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['color']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['size']) . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="11">No orders found.</td></tr>';
                }
                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    </div> <!-- Close table-responsive -->
</div> <!-- Close container -->



    </section>
    <script src="script.js"></script>
</body>

</html>