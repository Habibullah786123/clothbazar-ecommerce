<?php 
session_start();

if (isset($_SESSION['user_id'])) {
    $userid = $_SESSION['user_id'];
    include('db_connect.php');

    // Sanitize user ID for safety
    $userid = mysqli_real_escape_string($conn, $userid);    
} else {
    echo "User not logged in.";
    exit;  // Stop further execution if user is not logged in
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['select_product'])) {
        // Prepare the update query using placeholders
        $update_query = "UPDATE user_cart SET color = ?, size = ? WHERE user_id = ? AND product_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);

        if (!$stmt) {
            echo "Error preparing the statement: " . mysqli_error($conn);
            exit;
        }

        foreach ($_POST['select_product'] as $product_id) {
            $color = $_POST['color-' . $product_id];
            $size = $_POST['size-' . $product_id];

            // Check if both color and size are selected
            if (!empty($color) && !empty($size)) {
                // Bind the parameters and execute the query
                mysqli_stmt_bind_param($stmt, 'ssii', $color, $size, $userid, $product_id);
                if (!mysqli_stmt_execute($stmt)) {
                    echo "Error executing query: " . mysqli_stmt_error($stmt);
                }
            }
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    }

    // Redirect to the checkout page
    header("Location: ../checkout.php");
    exit; // Ensure no further script is executed
}
?>
