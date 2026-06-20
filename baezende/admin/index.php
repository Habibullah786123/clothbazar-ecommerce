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
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
      <h1>Insert Product</h1>
      <form action="actions/insert_cloth.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="name">Product Name:</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
          <label for="description">Description:</label>
          <textarea id="description" name="description"></textarea>
        </div>
        <div class="form-group">
          <label for="category">Category:</label>
          <input type="text" id="category" name="category">
        </div>
        <div class="form-group">
          <label for="brand">Brand:</label>
          <input type="text" id="brand" name="brand">
        </div>
        <div class="form-group">
          <label for="gender">Gender:</label>
          <select id="gender" name="gender">
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="unisex">Unisex</option>
          </select>
        </div>
        <div class="form-group">
          <label>Size:</label><br>
          <label><input type="checkbox" name="size[]" value="XS"> XS</label>
          <label><input type="checkbox" name="size[]" value="S"> S</label>
          <label><input type="checkbox" name="size[]" value="M"> M</label>
          <label><input type="checkbox" name="size[]" value="L"> L</label>
          <label><input type="checkbox" name="size[]" value="XL"> XL</label>
          <label><input type="checkbox" name="size[]" value="XXL"> XXL</label>
        </div>
        <div class="form-group">
          <label>Color:</label><br>
          <label><input type="checkbox" name="color[]" value="Red"> Red</label>
          <label><input type="checkbox" name="color[]" value="Blue"> Blue</label>
          <label><input type="checkbox" name="color[]" value="Green"> Green</label>
          <label><input type="checkbox" name="color[]" value="Black"> Black</label>
          <label><input type="checkbox" name="color[]" value="White"> White</label>
          <label><input type="checkbox" name="color[]" value="Yellow"> Yellow</label>
          <label><input type="checkbox" name="color[]" value="Pink"> Pink</label>
        </div>
        <div class="form-group">
          <label for="price">Price:</label>
          <input type="number" id="price" name="price" step="0.01">
        </div>
        <div class="form-group">
          <label for="quantity">Quantity:</label>
          <input type="number" id="quantity" name="quantity">
        </div>
        <div class="form-group">
          <label for="image">Product Image:</label>
          <input type="file" id="image" name="image[]" multiple>
        </div>
        <div class="form-group">
          <input type="submit" value="Add Product">
        </div>
      </form>

    </div>
    <?php
    // Include database connection file
    include('actions/db_connect.php');

    // Fetch data from the database
    $query = "SELECT * FROM products";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
      echo '<div class="container mt-4">';
      echo '<div class="row g-3">';

      while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="col-md-4">';
        echo '<div class="card">';

        // Fetch product images
        $product_id = $row['id'];
        $image_query = "SELECT image_path FROM product_images WHERE product_id = $product_id";
        $image_result = mysqli_query($conn, $image_query);

        echo '<div class="card-img-top">';
        if (mysqli_num_rows($image_result) > 0) {
          while ($image_row = mysqli_fetch_assoc($image_result)) {
            echo '<img src="actions/' . $image_row['image_path'] . '" class="img-fluid" alt="Product Image" style="height: 100px; width: auto; display: inline-block; padding: 2px;">';
          }
        } else {
          echo '<img src="path/to/default-image.jpg" class="card-img-top" alt="Default Image" style="height: 100px; object-fit: cover;">';
        }
        echo '</div>'; // Close card-img-top

        echo '<div class="card-body">';
        echo '<h5 class="card-title">ID: ' . $row['id'] . '</h5>';
        echo '<p class="card-text"><strong>Name:</strong> ' . $row['name'] . '</p>';
        echo '<p class="card-text"><strong>Description:</strong> ' . $row['description'] . '</p>';
        echo '<p class="card-text"><strong>Category:</strong> ' . $row['category'] . '</p>';
        echo '<p class="card-text"><strong>Brand:</strong> ' . $row['brand'] . '</p>';
        echo '<p class="card-text"><strong>Gender:</strong> ' . $row['gender'] . '</p>';

        // Fetch sizes
        $size_query = "SELECT size FROM product_size WHERE product_id = $product_id";
        $size_result = mysqli_query($conn, $size_query);
        echo '<p class="card-text"><strong>Size:</strong> ';
        if (mysqli_num_rows($size_result) > 0) {
          $sizes = [];
          while ($size_row = mysqli_fetch_assoc($size_result)) {
            $sizes[] = $size_row['size'];
          }
          echo implode(', ', $sizes);
        } else {
          echo 'No Sizes Available';
        }
        echo '</p>';

        // Fetch colors
        $color_query = "SELECT color FROM product_color WHERE product_id = $product_id";
        $color_result = mysqli_query($conn, $color_query);
        echo '<p class="card-text"><strong>Color:</strong> ';
        if (mysqli_num_rows($color_result) > 0) {
          $colors = [];
          while ($color_row = mysqli_fetch_assoc($color_result)) {
            $colors[] = $color_row['color'];
          }
          echo implode(', ', $colors);
        } else {
          echo 'No Colors Available';
        }
        echo '</p>';

        echo '<p class="card-text"><strong>Price:</strong> ' . $row['price'] . '</p>';
        echo '<p class="card-text"><strong>Quantity:</strong> ' . $row['quantity'] . '</p>';
        echo '<p class="card-text"><strong>Updated At:</strong> ' . $row['updated_at'] . '</p>';
        echo '<p class="card-text"><strong>Updated By:</strong> ' . $row['updated_by'] . '</p>';

        echo '<div class="card-body">';
        echo '<a href="actions/edit_product.php?id=' . $row['id'] . '" class="card-link btn btn-primary">Edit</a>';
        echo '<a href="actions/delete_product.php?id=' . $row['id'] . '" class="card-link btn btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
        echo '</div>'; // Close card-body

        echo '</div>'; // Close card-body
        echo '</div>'; // Close card
        echo '</div>'; // Close column
      }

      echo '</div>'; // Close row
      echo '</div>'; // Close container
    } else {
      echo '<p class="text-center">No records found.</p>';
    }

    // Close the database connection
    mysqli_close($conn);
    ?>



  </section>
  <script src="script.js"></script>
</body>

</html>