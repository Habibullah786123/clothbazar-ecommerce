<?php
session_start();
include "db_connect.php"; // Ensure this file correctly connects to the database

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Check if session cart exists
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        // Begin transaction
        mysqli_begin_transaction($conn);

        try {
            // Insert session cart items into the user_cart table
            foreach ($_SESSION['cart'] as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];
                $color = $item['color'];
                $size = $item['size'];

                // Prepare the SQL query
                $insertCartQuery = "INSERT INTO user_cart (user_id, product_id, quantity, color, size) 
                                    VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $insertCartQuery);

                if ($stmt === false) {
                    throw new Exception("Failed to prepare statement: " . mysqli_error($conn));
                }

                // Bind the parameters
                mysqli_stmt_bind_param($stmt, "iiiss", $userId, $productId, $quantity, $color, $size);

                // Execute the query
                $execute = mysqli_stmt_execute($stmt);

                if (!$execute) {
                    throw new Exception("Failed to execute query: " . mysqli_stmt_error($stmt));
                }
            }

            // Clear the session cart after saving it to the database
            unset($_SESSION['cart']);

            // Commit the transaction
            mysqli_commit($conn);

            // Redirect the user to the cart page after saving the cart data
            header("Location: ../cart.php");
            exit();
        } catch (Exception $e) {
            // Rollback the transaction in case of error
            mysqli_rollback($conn);
            // Output the error message
            echo "Failed to save cart data: " . $e->getMessage();
        }
    } else {
        // If no session cart, redirect to the index page
        header("Location: ../index.php");
        exit();
    }
} else {
    // Redirect to login if not logged in
    header("Location: ../login.html");
    exit();
}
