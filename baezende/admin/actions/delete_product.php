<?php
// Include database connection file
include('db_connect.php');

// Check if a delete request has been made
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Start a transaction to ensure all delete operations are atomic
    mysqli_begin_transaction($conn);

    try {
        // Delete associated product sizes
        $query = "DELETE FROM product_size WHERE product_id = $product_id";
        mysqli_query($conn, $query);

        // Delete associated product colors
        $query = "DELETE FROM product_color WHERE product_id = $product_id";
        mysqli_query($conn, $query);

        // Fetch and delete associated product images
        $query = "SELECT image_path FROM product_images WHERE product_id = $product_id";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            $image_path = $row['image_path'];
            if (file_exists($image_path)) {
                unlink($image_path); // Delete the image file from the server
            }
        }
        $query = "DELETE FROM product_images WHERE product_id = $product_id";
        mysqli_query($conn, $query);

        // Delete the product from the database
        $query = "DELETE FROM products WHERE id = $product_id";
        if (mysqli_query($conn, $query)) {
            // Commit the transaction if all deletions were successful
            mysqli_commit($conn);
            echo '<script>alert("Product deleted successfully."); window.location.href="../index.php";</script>';
        } else {
            // Rollback the transaction in case of an error
            mysqli_rollback($conn);
            echo '<script>alert("Error deleting product: ' . mysqli_error($conn) . '");</script>';
        }
    } catch (Exception $e) {
        // Rollback the transaction in case of an exception
        mysqli_rollback($conn);
        echo '<script>alert("Error occurred: ' . $e->getMessage() . '");</script>';
    }
}
?>
