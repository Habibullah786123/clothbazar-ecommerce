<?php
// Include database connection file
include('db_connect.php');

// Check if a delete request has been made
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Start a transaction to ensure all delete operations are atomic
    mysqli_begin_transaction($conn);
    $sqli = "UPDATE `products` SET status = 'deactive' WHERE id = $product_id";
    $result = mysqli_query($conn, $sqli);
    
   if ($result) {
    mysqli_commit($conn);
    header("location: ../insert_product.php");
   }
   else {
    mysqli_rollback($conn);
    echo "Error: ". mysqli_error($conn);
   }
}

if (isset($_GET['active'])) {
    // Retrieve and sanitize the product ID
    $product_id = intval($_GET['active']);

    // Check if the product exists and its current status
    $check_query = "SELECT status FROM `products` WHERE id = $product_id";
    $check_result = mysqli_query($conn, $check_query);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $row = mysqli_fetch_assoc($check_result);

        // Check if the product is not already active
        if ($row['status'] !== 'active') {
            // Update the product status to 'active'
            $sqli = "UPDATE `products` SET status = 'active' WHERE id = $product_id";
            if (mysqli_query($conn, $sqli)) {
                // Redirect back after successful activation
                header("Location: ../disabled_products.php");
                exit;
            } else {
                echo "Error updating product: " . mysqli_error($conn);
            }
        } else {
            echo "This product is already active.";
        }
    } else {
        echo "Product not found.";
    }
}

?>
