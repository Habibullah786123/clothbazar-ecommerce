<?php
session_start(); // Start the session at the beginning of the file

include "db_connect.php";

if (isset($_GET['remove_id'])) {
    $remove_id = $_GET['remove_id'];

    // Corrected SQL DELETE query
    $remove_cart = "DELETE FROM user_cart WHERE product_id = $remove_id";
    
    // Execute the query
    if (mysqli_query($conn, $remove_cart)) {
        // If successful, you can redirect or show a success message
    } else {
        // If there's an error, display the error message
        echo "Error removing item: " . mysqli_error($conn);
    }
}
// Remove an item from the cart if 'remove' parameter is set
if (isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
    unset($_SESSION['cart'][$_GET['remove']]);
}

// Redirect to the cart page to reflect changes
header("Location: ../cart.php");
exit();
?>
