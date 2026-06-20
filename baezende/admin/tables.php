<?php
include_once "actions/db_connect.php"; // Include your database connection file
?>
<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
  // If logged in, allow access to the index page
  $_SESSION['name'];

  // Place your index page content here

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
      <form action="actions/insert_slider.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="title">Titel</label>
          <textarea id="title" name="title" required></textarea>
        </div>
        <div class="form-group">
          <label for="subtitle">Subtitel</label>
          <input type="text" id="subtitle" name="subtitle" required>
        </div>
        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description" required></textarea>
        </div>
        <div class="form-group">
          <select name="text_alignment" required>
            <option value="text-center">Center</option>
            <option value="text-left">Left</option>
            <option value="text-right">Right</option>
          </select>
        </div>
        <div class="form-group">
          <label for="image">Product Image:</label>
          <input type="file" id="image" name="image" required>
        </div>
        <div class="form-group">
          <input type="submit" value="Add Product">
        </div>
      </form>

      <?php
      $query = "SELECT * FROM sliders";
      $result = $conn->query($query);

      if ($result->num_rows > 0) {
        echo '<div class="row">'; // Bootstrap row to contain cards
        while ($row = $result->fetch_assoc()) {
          echo '<div class="col-md-4 mb-4">'; // Bootstrap column for each card
          echo '<div class="card">';
          echo '<img src="actions/' . $row['image_url'] . '" class="card-img-top" alt="Slider Image" style="height:200px;">'; // Display the image
          echo '<div class="card-body">';
          echo '<h5 class="card-title">' . htmlspecialchars($row['title']) . '</h5>'; // Card title
          echo '<p class="card-text">' . htmlspecialchars($row['subtitle']) . '</p>'; // Card subtitle
          echo '<p class="card-text text-muted">' . htmlspecialchars($row['text_alignment']) . '</p>'; // Text alignment
          echo '<a href="actions/edit_slider.php?id=' . $row['id'] . '" class="btn btn-primary">Edit</a>'; // Edit button
          echo ' <a href="actions/delete_slider.php?id=' . $row['id'] . '" class="btn btn-danger">Delete</a>'; // Delete button
          echo '</div>'; // Close card-body
          echo '</div>'; // Close card
          echo '</div>'; // Close column
        }
        echo '</div>'; // Close row
      } else {
        echo '<p>No sliders found.</p>';
      }

      $conn->close();
      ?>

    </div>
  </section>
  <script src="script.js"></script>

</body>

</html>