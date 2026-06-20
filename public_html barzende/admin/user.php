<?php
include "includes/header.php";
?>

<div class="container mt-6">
<div class="container mt-5">
  <h1 class="mb-4">Insert User</h1>
  <form action="actions/add_user.php" method="post" enctype="multipart/form-data">
    <div class="form-group mb-3">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" class="form-control" required>
    </div>
    <div class="form-group mb-3">
      <label for="cast">Cast</label>
      <input type="text" id="cast" name="cast" class="form-control" required>
    </div>
    <div class="form-group mb-3">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" class="form-control">
    </div>
    <div class="form-group mb-3">
      <label for="cnic">CNIC</label>
      <input type="number" id="cnic" name="cnic" class="form-control">
    </div>
    <div class="form-group mb-3">
      <label for="phone">Phone</label>
      <input type="number" id="phone" name="phone" class="form-control">
    </div>
    <div class="form-group mb-3">
      <label for="role">Role</label>
      <input type="text" id="role" name="role" class="form-control">
    </div>
    <div class="form-group mb-3">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" class="form-control">
    </div>
    <div class="form-group mb-4">
      <label for="image">Profile Image</label>
      <input type="file" id="image" name="image" accept="image/*" class="form-control">
    </div>
    <div class="form-group">
      <input type="submit" value="Add User" class="btn btn-success">
    </div>
  </form>
</div>
<div class="container mt-5">

<?php

// Fetch data from the database
$query = "SELECT * FROM admin_users";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
  echo '<table class="table table-bordered table-striped">'; // Bootstrap table with borders and stripes
  echo '<thead class="thead-dark">'; // Dark header for the table
  echo '<tr>';
  echo '<th>Profile Image</th>';
  echo '<th>Name</th>';
  echo '<th>Email</th>';
  echo '<th>Cast</th>';
  echo '<th>CNIC</th>';
  echo '<th>Phone</th>';
  echo '<th>Role</th>';
  echo '<th>Actions</th>';
  echo '</tr>';
  echo '</thead>';
  echo '<tbody>';

  while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr>';

    // Conditionally display user image or a placeholder
    echo '<td>';
    if (!empty($row['image'])) {
      echo '<img src="actions/' . $row['image'] . '" alt="User Image" style="width:50px; height:50px; object-fit:cover;">';
    } else {
      echo '<img src="path/to/default-image.jpg" alt="Default Image" style="width:50px; height:50px; object-fit:cover;">'; // Placeholder image path
    }
    echo '</td>';

    // Display user details
    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
    echo '<td>' . htmlspecialchars($row['cast']) . '</td>';
    echo '<td>' . htmlspecialchars($row['cnic']) . '</td>';
    echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
    echo '<td>' . htmlspecialchars($row['role']) . '</td>';

    // Action buttons for Edit and Delete
    echo '<td>';
    echo '<a href="actions/update_user.php?id=' . $row['id'] . '" class="btn btn-sm btn-primary">Edit</a> ';
    echo '<a href="actions/delete_user.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
    echo '</td>';

    echo '</tr>';
  }

  echo '</tbody>';
  echo '</table>';
} else {
  echo '<p>No records found.</p>';
}

// Close the database connection
mysqli_close($conn);
?>

</div>

</div>

<?php
include "includes/footer.php"; 
?>
