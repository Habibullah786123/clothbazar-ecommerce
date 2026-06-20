<?php
include "db_connect.php";
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id']; // The ID of the order you want to update
    $new_status = $_POST['new_status']; // The new status selected by the user
    
    // SQL query to update the order status
    $updateStatusQuery = "UPDATE orders SET status = ? WHERE id = ?";
    
    // Prepare and execute the query
    if ($stmt = mysqli_prepare($conn, $updateStatusQuery)) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
        
        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            // Redirect back to the referring page
            $referrer = $_SERVER['HTTP_REFERER'];
            header("Location: $referrer");
            exit; // Ensure no further code is executed after the redirect
        } else {
            echo "Error updating order status: " . mysqli_error($conn);
        }
        
        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing query: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>
