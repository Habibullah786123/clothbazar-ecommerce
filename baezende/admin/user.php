<?php
session_start();
include("actions/db_connect.php");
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
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <title>Drop Down Sidebar Menu | CodingLab</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .container {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #555;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }

    .form-group input[type="submit"] {
      background-color: #28a745;
      color: white;
      border: none;
      cursor: pointer;
      padding: 10px 20px;
      font-size: 16px;
    }

    .form-group input[type="submit"]:hover {
      background-color: #218838;
    }
  </style>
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

    <div class="container">
      <h1>Insert user</h1>
      <form action="actions/add_user.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="name"> Name</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
          <label for="cast">Cast</label>
          <input type="text" id="cast" name="cast" required>
        </div>
        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" id="email" name="email">
        </div>
        <div class="form-group">
          <label for="cnic">CNIC</label>
          <input type="number" id="cnic" name="cnic">
        </div>
        <div class="form-group">
          <label for="phone">Phone</label>
          <input type="number" id="phone" name="phone">
        </div>
        <div class="form-group">
          <label for="role">Role</label>
          <input type="text" id="role" name="role">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" step="0.01">
        </div>
        <div class="form-group">
          <label for="image">Profile Image</label>
          <input type="file" id="image" name="image" accept="img/">
        </div>
        <div class="form-group">
          <input type="submit" value="Add User">
        </div>
      </form>

      <?php
      // Include database connection file

      // Fetch data from the database
      $query = "SELECT * FROM admin_users";
      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        echo '<div class="row">'; // Start of Bootstrap row
        while ($row = mysqli_fetch_assoc($result)) {
          echo '<div class="col-md-4 mb-4">'; // Bootstrap column
          echo '<div class="card">';

          // Conditionally display user image or a placeholder
          if (!empty($row['image'])) {
            echo '<img src="actions/' . $row['image'] . '" class="card-img-top" alt="User Image" style="height:200px;">';
          } else {
            echo '<img src="path/to/default-image.jpg" class="card-img-top" alt="Default Image" style="height:200px;">'; // Placeholder image path
          }

          echo '<div class="card-body">';
          echo '<h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>';
          echo '<p class="card-text">Email: ' . htmlspecialchars($row['email']) . '</p>';
          echo '<p class="card-text">Cast: ' . htmlspecialchars($row['cast']) . '</p>';
          echo '<p class="card-text">CNIC: ' . htmlspecialchars($row['cnic']) . '</p>';
          echo '<p class="card-text">Phone: ' . htmlspecialchars($row['phone']) . '</p>';
          echo '<p class="card-text">Role: ' . htmlspecialchars($row['role']) . '</p>';
          echo '<a href="edit_user.php?id=' . $row['id'] . '" class="btn btn-primary">Edit</a>';
          echo ' <a href="delete_user.php?id=' . $row['id'] . '" class="btn btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
          echo '</div>'; // Close card-body
          echo '</div>'; // Close card
          echo '</div>'; // Close column
        }
        echo '</div>'; // Close row
      } else {
        echo '<p>No records found.</p>';
      }

      // Close the database connection
      mysqli_close($conn);
      ?>

    </div>
  </section>
  <script src="script.js"></script>
</body>

</html>