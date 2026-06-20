<?php include "includes/header.php"; ?>
<div class="container mt-5">

    <?php
    // Include database connection file
    include('actions/db_connect.php');

    // Fetch data from the database
    $query = "SELECT * FROM products WHERE status = 'deactive' ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
      echo '<div class="container mt-4">';
      echo'<h2>Disabled Products</h2>';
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
        echo '<p class="card-text"><strong>Brand:</strong> ' . $row['status'] . '</p>';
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
        echo '<p class="card-text"><strong>Discount:</strong> ' . $row['discount'] . '%</p>';
        echo '<p class="card-text"><strong>Quantity:</strong> ' . $row['quantity'] . '</p>';
        echo '<p class="card-text"><strong>Updated At:</strong> ' . $row['updated_at'] . '</p>';
        echo '<p class="card-text"><strong>Updated By:</strong> ' . $row['updated_by'] . '</p>';

        echo '<div class="card-body">';
        echo '<a href="actions/edit_product.php?id=' . $row['id'] . '" class="card-link btn btn-primary">Edit</a>';
        echo '<a href="actions/deactive_product.php?active=' . $row['id'] . '" class="card-link btn btn-success">Active</a>';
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

</div>
<?php include "includes/footer.php"; ?>