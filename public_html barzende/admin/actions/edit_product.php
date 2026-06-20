<?php
// Include database connection file
include "header.php";
include('db_connect.php');

// Handle the form submission
if (isset($_POST['update'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $brand = $_POST['brand'];
    $gender = $_POST['gender'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $price = $_POST['price'];
    $discount = isset($_POST['discount']) && $_POST['discount'] !== '' ? $_POST['discount'] : NULL;
    $quantity = $_POST['quantity'];

    $query = "UPDATE products SET 
                name = '$name', 
                description = '$description', 
                category = '$category', 
                brand = '$brand', 
                gender = '$gender', 
                price = '$price', 
                discount = " . ($discount === NULL ? "NULL" : "'$discount'") . ", 
                quantity = '$quantity'
              WHERE id = $product_id";

    mysqli_query($conn, $query);

    // Update product sizes
    mysqli_query($conn, "DELETE FROM product_size WHERE product_id = $product_id"); // Clear old sizes
    foreach (explode(',', $size) as $size_value) {
        $size_value = trim($size_value);
        mysqli_query($conn, "INSERT INTO product_size (product_id, size) VALUES ($product_id, '$size_value')");
    }

    // Update product colors
    mysqli_query($conn, "DELETE FROM product_color WHERE product_id = $product_id"); // Clear old colors
    foreach (explode(',', $color) as $color_value) {
        $color_value = trim($color_value);
        mysqli_query($conn, "INSERT INTO product_color (product_id, color) VALUES ($product_id, '$color_value')");
    }

    // Handle updating existing images
    foreach ($_FILES['existing_images']['name'] as $key => $image_name) {
        if (!empty($image_name)) {
            $image_tmp = $_FILES['existing_images']['tmp_name'][$key];
            $image_path = 'img/' . basename($image_name);

            // Replace the old image on the server and update the database
            move_uploaded_file($image_tmp, $image_path);
            $image_id = $_POST['existing_image_ids'][$key];
            $query = "UPDATE product_images SET image_path = '$image_path' WHERE product_id = $product_id AND image_id = $image_id";
            mysqli_query($conn, $query);
        }
    }

    // Handle adding new images
    foreach ($_FILES['new_images']['tmp_name'] as $key => $tmp_name) {
        if (!empty($_FILES['new_images']['name'][$key])) {
            $image_name = $_FILES['new_images']['name'][$key];
            $image_tmp = $_FILES['new_images']['tmp_name'][$key];
            $image_path = 'img/' . basename($image_name);

            // Insert the new image into the database
            move_uploaded_file($image_tmp, $image_path);
            $query = "INSERT INTO product_images (product_id, image_path) VALUES ($product_id, '$image_path')";
            mysqli_query($conn, $query);
        }
    }

    // Handle deleting images
    if (isset($_POST['delete_images'])) {
        foreach ($_POST['delete_images'] as $image_id_to_delete) {
            $query = "SELECT image_path FROM product_images WHERE image_id = $image_id_to_delete";
            $result = mysqli_query($conn, $query);
            $image_row = mysqli_fetch_assoc($result);
            $image_path = $image_row['image_path'];

            // Delete the image from the server and the database
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $query = "DELETE FROM product_images WHERE image_id = $image_id_to_delete";
            mysqli_query($conn, $query);
        }
    }

    echo '<script>alert("Product updated successfully."); window.location.href="../insert_product.php";</script>';
}

// Fetch the product details and associated images to edit
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    // Fetch existing images
    $image_query = "SELECT * FROM product_images WHERE product_id = $product_id";
    $image_result = mysqli_query($conn, $image_query);

    // Fetch existing sizes
    $size_query = "SELECT GROUP_CONCAT(size SEPARATOR ', ') as sizes FROM product_size WHERE product_id = $product_id";
    $size_result = mysqli_query($conn, $size_query);
    $size_row = mysqli_fetch_assoc($size_result);
    $row['size'] = $size_row['sizes'];

    // Fetch existing colors
    $color_query = "SELECT GROUP_CONCAT(color SEPARATOR ', ') as colors FROM product_color WHERE product_id = $product_id";
    $color_result = mysqli_query($conn, $color_query);
    $color_row = mysqli_fetch_assoc($color_result);
    $row['color'] = $color_row['colors'];
}
?>

<form method="post" action="" enctype="multipart/form-data" class="container mt-5 p-6 border rounded">
    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
    </div>

    <div class="form-group">
        <label for="description">Description:</label>
        <textarea name="description" class="form-control" required><?php echo $row['description']; ?></textarea>
    </div>

    <div class="form-group">
        <label for="category">Category:</label>
        <input type="text" name="category" class="form-control" value="<?php echo $row['category']; ?>" required>
    </div>

    <div class="form-group">
        <label for="brand">Brand:</label>
        <input type="text" name="brand" class="form-control" value="<?php echo $row['brand']; ?>" required>
    </div>

    <div class="form-group">
        <label for="gender">Gender:</label>
        <input type="text" name="gender" class="form-control" value="<?php echo $row['gender']; ?>" required>
    </div>

    <div class="form-group">
        <label for="size">Size (comma-separated):</label>
        <input type="text" name="size" class="form-control" value="<?php echo $row['size']; ?>" required>
    </div>

    <div class="form-group">
        <label for="color">Color (comma-separated):</label>
        <input type="text" name="color" class="form-control" value="<?php echo $row['color']; ?>" required>
    </div>

    <div class="form-group">
        <label for="price">Price:</label>
        <input type="number" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
    </div>

    <div class="form-group">
        <label for="discount">Discount:</label>
        <input type="number" name="discount" class="form-control" value="<?php echo $row['discount']; ?>">
    </div>

    <div class="form-group">
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" class="form-control" value="<?php echo $row['quantity']; ?>" required>
    </div>

    <!-- Display existing images with the option to replace or delete -->
    <?php if (mysqli_num_rows($image_result) > 0): ?>
        <div class="form-group">
            <h4>Existing Images:</h4>
            <?php while ($image_row = mysqli_fetch_assoc($image_result)): ?>
                <div class="mb-3">
                    <img src="<?php echo $image_row['image_path']; ?>" class="img-thumbnail mb-2" width="100" height="100" alt="Product Image"><br>
                    <label>Replace Image:</label>
                    <input type="file" name="existing_images[]" class="form-control-file mb-2">
                    <input type="hidden" name="existing_image_ids[]" value="<?php echo $image_row['image_id']; ?>">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="delete_images[]" value="<?php echo $image_row['image_id']; ?>">
                        <label class="form-check-label" for="delete_images[]">Delete Image</label>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <!-- Option to add new images -->
    <div class="form-group">
        <h4>Add New Images:</h4>
        <input type="file" name="new_images[]" class="form-control-file" multiple>
    </div>

    <div class="form-group mt-4">
        <button type="submit" name="update" class="btn btn-primary">Update Product</button>
        <a href="../products.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>


<?php include "footer.php"; ?>