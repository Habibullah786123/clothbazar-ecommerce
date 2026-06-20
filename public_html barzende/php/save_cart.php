<?php
session_start();

// Include database connection
include('db_connect.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data from POST request
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $product_color = isset($_POST['product_color']) ? $_POST['product_color'] : NULL;
    $product_size = isset($_POST['product_size']) ? $_POST['product_size'] : NULL;
    $product_quantity = intval($_POST['product_quantity']); // Ensure quantity is an integer
    $return_url = $_POST['return_url']; // Get the URL to return to

    // Query to check if the product with same user_id and product_id already exists in the cart
    $check_query = "SELECT * FROM user_cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // If the product already exists in the cart, update the color, size, and quantity
        $update_query = "UPDATE user_cart 
                         SET color = " . (is_null($product_color) ? "NULL" : "'$product_color'") . ",
                             size = " . (is_null($product_size) ? "NULL" : "'$product_size'") . ",
                             quantity = '$product_quantity' 
                         WHERE user_id = '$user_id' AND product_id = '$product_id'";

        if (mysqli_query($conn, $update_query)) {
            // Pass success message via URL
            $redirect_url = (strpos($return_url, '?') !== false) ? $return_url . "&message=success" : $return_url . "?message=success";
            header("Location: " . $redirect_url);
            exit();
        } else {
            echo "<script>alert('Failed to update cart. Please try again.'); window.history.back();</script>";
        }
    } else {
        // If the product does not exist in the cart, insert a new row
        $insert_query = "INSERT INTO user_cart (user_id, product_id, color, size, quantity) 
                         VALUES ('$user_id', '$product_id', 
                         " . (is_null($product_color) ? "NULL" : "'$product_color'") . ", 
                         " . (is_null($product_size) ? "NULL" : "'$product_size'") . ", 
                         '$product_quantity')";

        if (mysqli_query($conn, $insert_query)) {
            // Pass success message via URL
            $redirect_url = (strpos($return_url, '?') !== false) ? $return_url . "&message=success" : $return_url . "?message=success";
            header("Location: " . $redirect_url);
            exit();
        } else {
            echo "<script>alert('Failed to add product to cart. Please try again.'); window.history.back();</script>";
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
