<?php
session_start();
include('db_connect.php'); // Ensure your DB connection file is properly included

if (isset($_GET['order_id'])) {
    $orderId = intval($_GET['order_id']); // Convert to integer for safety
    $userId = $_SESSION['user_id']; // Assume you have the user's ID stored in session

    // Query to check if the order is pending and belongs to the logged-in user
    $checkOrderQuery = "SELECT status FROM orders WHERE id = $orderId AND user_id = $userId AND status = 'pending'";
    $checkOrderResult = mysqli_query($conn, $checkOrderQuery);

    if (mysqli_num_rows($checkOrderResult) > 0) {
        // Update order status to 'cancelled'
        $cancelOrderQuery = "UPDATE orders SET status = 'cancelled' WHERE id = $orderId AND user_id = $userId";
        if (mysqli_query($conn, $cancelOrderQuery)) {
            echo "Order cancelled successfully";
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    } else {
        echo "Order cannot be cancelled or does not exist.";
    }
} else {
    echo "No order ID provided.";
}
?>
