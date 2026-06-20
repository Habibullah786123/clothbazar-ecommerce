<?php
session_start();

// Include database connection
include('db_connect.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $product_color = $_POST['product_color'];
    $product_size = $_POST['product_size'];
    $product_quantity = $_POST['product_quantity'];

    // Insert the cart data into the user_cart table
    $query = "INSERT INTO user_cart (user_id, product_id, color, size, quantity) 
              VALUES ('$user_id', '$product_id', '$product_color', '$product_size', '$product_quantity')";

    if (mysqli_query($conn, $query)) {
header("location: ../cart.php");
    } else {
        echo "<script>alert('Failed to add product to cart. Please try again.'); window.history.back();</script>";
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
