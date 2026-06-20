<?php

session_start(); // Ensure session is started before using session variables
$userid = $_SESSION['user_id'];
include('db_connect.php');
// Ensure that $userid is sanitized to prevent SQL injection attacks
$userid = mysqli_real_escape_string($conn, $userid);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['placeOrder'])) {
    $paymentMethod = $_POST['paymentMethod'];
    $selectedProducts = json_decode($_POST['selectedProducts'], true);

    // Check if $selectedProducts is an array and not null
    if (!is_array($selectedProducts)) {
        echo "<script>
                alert('No products selected.');
                window.location.href = '../checkout.php'; // Redirect to account page or an error page
              </script>";
        exit();
    }

    $subtotal = 0;

    foreach ($selectedProducts as $product) {
        $productId = $product['product_id'] ?? null;
        $quantity = $product['quantity'] ?? null;

        if ($productId === null || $quantity === null) {
            echo "<script>
                    alert('Invalid product data.');
                  </script>";
            exit();
        }

        // Fetch product details to get the price
        $productQuery = "SELECT price FROM products WHERE id = $productId";
        $productResult = mysqli_query($conn, $productQuery);
        $productData = mysqli_fetch_assoc($productResult);

        if ($productData) {
            $subtotal += $productData['price'] * $quantity;
        }
    }

    $totalAmount = $subtotal + 200; // Assuming 200 is the delivery fee

    // Insert into orders table
    $orderQuery = "INSERT INTO orders (user_id, total_amount, payment_method, order_date) 
                   VALUES ($userid, $totalAmount, '$paymentMethod', NOW())";
    mysqli_query($conn, $orderQuery);
    $orderId = mysqli_insert_id($conn); // Get the inserted order ID

    // Insert into order_items table
    foreach ($selectedProducts as $product) {
        $productId = $product['product_id'];
        $quantity = $product['quantity'];

        // Fetch color and size from the user_cart table
        $colorSizeQuery = "SELECT color, size FROM user_cart WHERE user_id = $userid AND product_id = $productId";
        $colorSizeResult = mysqli_query($conn, $colorSizeQuery);
        $colorSize = mysqli_fetch_assoc($colorSizeResult);

        if ($colorSize) {
            $orderItemQuery = "INSERT INTO order_items (order_id, product_id, quantity, price, color, size) 
                               VALUES ($orderId, $productId, $quantity, '{$productData['price']}', '{$colorSize['color']}', '{$colorSize['size']}')";
            mysqli_query($conn, $orderItemQuery);
        }
    }

    // Clear the cart for this user
    $clearCartQuery = "DELETE FROM user_cart WHERE user_id = $userid AND product_id = $productId";
    mysqli_query($conn, $clearCartQuery);

header("location: ../succses.html");
}
?>