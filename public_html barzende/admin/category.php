<?php include "includes/header.php"; ?>

<div class="container mt-6">
<div class="container mt-5">
  <h1>Insert Category</h1>
  <form action="actions/insert_category.php" method="post" enctype="multipart/form-data">
    <div class="form-group mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" id="title" name="title" class="form-control" required>
    </div>
    <div class="form-group mb-3">
      <label for="page_link" class="form-label">Page Link</label>
      <input type="text" id="page_link" name="page_link" class="form-control" required>
    </div>
    <div class="form-group mb-3">
      <label for="category" class="form-label">Category</label>
      <input type="text" id="category" name="category" class="form-control" required>
    </div>
    <div class="form-group mb-4">
      <label for="image" class="form-label">Image</label>
      <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
    </div>
    <div class="form-group">
      <input type="submit" name="submit" value="Add Category" class="btn btn-primary">
    </div>
  </form>
</div>


<div class="container mt-5">

      <h2>Category</h2>
      <div class="container" >
        <div class="row">
          <?php
          $sql = "SELECT * FROM category";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<div class='col-md-4 mb-3'>";
              echo "<div class='card' style='padding: 10px;'>";
              echo "<img src='actions/" . $row["image"] . "' class='card-img-top' alt='Product Image' style='height: 200px;'>";
              echo "<div class='card-body'>";
              echo "<h5 class='card-title'>" . htmlspecialchars($row["title"]) . "</h5>";
              echo "<p class='card-text'>Category: " . htmlspecialchars($row["category"]) . "</p>";
              echo "<p class='card-text'>Updated By: " . htmlspecialchars($row["updated_by"]) . "</p>";
              echo "<p class='card-text'>Updated At: " . htmlspecialchars($row["updated_at"]) . "</p>";
              echo "<a href='" . $row["page_link"] . "' class='btn btn-primary'>View More</a>";
              echo "</div>"; // Close card-body
              echo "</div>"; // Close card
              echo "</div>"; // Close col-md-4
            }
          } else {
            echo "<div class='col-12'><p>No results found.</p></div>";
          }
          $conn->close();
          ?>
        </div> <!-- Close row -->
      </div> <!-- Close container -->
    </div>
</div>
    <?php include "includes/footer.php"; ?>
