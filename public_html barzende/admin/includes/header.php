<?php
session_start();
include "actions/db_connect.php";
// Check if the user is logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
  // If logged in, allow access to the index page
  $user_id = $_SESSION['id']; // Assuming user ID is stored in $_SESSION['id']
  $user_name = $_SESSION['name'];

  // Query to get the role of the logged-in user
  $sqlis = "SELECT role FROM admin_users WHERE id = $user_id";
  $result = mysqli_query($conn, $sqlis);

  // Fetch the role data
  if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    $role = $data['role'];
  } else {
    echo "Error fetching role: " . mysqli_error($conn);
    exit;
  }

?>

  <!DOCTYPE html>
  <html lang="en" dir="ltr">

  <head>
    <meta charset="UTF-8">
    <title>Drop Down Sidebar Menu | CodingLab</title>
    <link rel="stylesheet" href="includes/css/style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-mQ93jftI4lDToOvvOMfzjq3ZhdxsY5ChHGfKOkP25JfQ5plVF5Iug4p8rQ91TQfN" crossorigin="anonymous">

    <!-- Bootstrap 5 JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76A8f8zPQP2f9O8j0Ik4mlxwpUOUzOGs5ZBwejDA8PHeE7oWU52mU0Ca/u5KfjF" crossorigin="anonymous"></script>

  </head>
  <style>
    .logo-details img {
      max-width: 90%;
      padding: 15px;
      border-radius: 20px;
    }

    .mt-5 {
      margin-top: 3rem !important;
      /* Bootstrap's original spacing */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      /* Custom box-shadow */
      padding: 20px;
      background: linear-gradient(78deg, #609ac1d6, #f3f3f3);
      border-radius: 8px;
    }

    .card {
      margin-top: 3rem !important;
      /* Bootstrap's original spacing */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      /* Custom box-shadow */
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
    }
  </style>

  <body>
    <div class="sidebar">
      <div class="logo-details">
        <img src="actions/img/logo.png" alt="">
      </div>
      <ul class="nav-links">
        <li>
          <a href="index.php">
            <i class='bx bxs-t-shirt'></i>
            <span class="link_name">Orders</span>
          </a>
        </li>
        <!-- <li>
        <div class="iocn-link">
          <a href="index.php">
            <i class='bx bx-t-shirt'></i>
            <span class="link_name">Orders</span>
          </a>
          <i class='bx bxs-chevron-down arrow' onclick="toggleSubMenu(this)"></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="processing.php">Processing</a></li>
          <li><a href="shipped.php">Shipped</a></li>
          <li><a href="delivered.php">Delivered</a></li>
          <li><a href="cancelled.php">Cancelled</a></li>
          <li><a href="completed.php">Completed</a></li>
          <li><a href="returned.php">Returned</a></li>
        </ul>
      </li> -->
        <li>
          <a href="insert_product.php">
            <i class='bx bx-grid-alt'></i>
            <span class="link_name">Product</span>
          </a>
        </li>
        <li>
          <a href="disabled_products.php">
            <i class='bx bx-grid-alt'></i>
            <span class="link_name">Disabled Product</span>
          </a>
        </li>
        <!-- <li>
          <a href="#">
            <i class='bx bx-user-pin'></i>
            <span class="link_name">Users</span>
          </a>
        </li> -->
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
          <a href="slider.php">
            <i class='bx bx-line-chart'></i>
            <span class="link_name">Slider</span>
          </a>
        </li>

        <!-- <li>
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
        </li> -->
        <li>
          <a href="user.php">
            <i class='bx bx-cog'></i>
            <span class="link_name">Admin Uesr</span>
          </a>
        </li>
        <li>
          <div class="profile-details">
            <div class="profile-content">
            </div>
            <div class="name-job">
              <div class="profile_name"><?php echo htmlspecialchars($user_name); ?></div>
              <div class="job"><?php echo htmlspecialchars($role); ?></div>
            </div>
            <a href="logout.php">
              <i class='bx bx-log-out'></i>
            </a>
          </div>
        </li>
      </ul>
    </div>
    <section class="home-section">
      <div class="home-content">
        <i class='bx bx-menu'></i>
      </div>
    <?php
  } else {
    // If not logged in, redirect to the login page
    header("Location: login.html");
    exit;
  }
    ?>