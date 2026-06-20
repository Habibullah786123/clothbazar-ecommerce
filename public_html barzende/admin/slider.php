<?php
include "includes/header.php"; // Ensure the path and filename are correct.
?>
    <div class="container mt-6">
    <div class="container mt-5">
  <form action="actions/insert_slider.php" method="post" enctype="multipart/form-data">
    <div class="form-group mb-3">
      <label for="title" class="form-label">Title</label>
      <textarea id="title" name="title" class="form-control" rows="3" required></textarea>
    </div>
    <div class="form-group mb-3">
      <label for="subtitle" class="form-label">Subtitle</label>
      <input type="text" id="subtitle" name="subtitle" class="form-control" required>
    </div>
    <div class="form-group mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea id="description" name="description" class="form-control" rows="5" required></textarea>
    </div>
    <div class="form-group mb-3">
      <label for="text_alignment" class="form-label">Text Alignment</label>
      <select id="text_alignment" name="text_alignment" class="form-select" required>
        <option value="text-center">Center</option>
        <option value="text-left">Left</option>
        <option value="text-right">Right</option>
      </select>
    </div>
    <div class="form-group mb-4">
      <label for="image" class="form-label">Product Image</label>
      <input type="file" id="image" name="image" class="form-control" required>
    </div>
    <div class="form-group">
      <input type="submit" value="Add Product" class="btn btn-primary">
    </div>
  </form>
</div>

<div class="container mt-5">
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
    </div>
    <?php
include "includes/footer.php"; 
?>