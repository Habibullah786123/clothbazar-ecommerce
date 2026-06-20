<?php
session_start();
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (isset($_SESSION['user_id'])) {
        $userid = $_SESSION['user_id'];

        // Update the quantity in the database
        $update_query = "UPDATE user_cart SET quantity = $quantity WHERE user_id = $userid AND product_id = $product_id";
        mysqli_query($conn, $update_query);

        // Get the unit price of the product
        $price_query = "SELECT price FROM products WHERE id = $product_id";
        $price_result = mysqli_query($conn, $price_query);
        $product = mysqli_fetch_assoc($price_result);
        $unit_price = $product['price'];

        // Recalculate the total price for this product
        $new_total_price = $unit_price * $quantity;

        // Recalculate the subtotal and total quantity
        $cartquery = "SELECT SUM(p.price * uc.quantity) AS subtotal, SUM(uc.quantity) AS total_quantity
                      FROM user_cart uc
                      JOIN products p ON uc.product_id = p.id
                      WHERE uc.user_id = $userid";
        $cartresult = mysqli_query($conn, $cartquery);
        $cart_totals = mysqli_fetch_assoc($cartresult);

        // Return JSON response
        echo json_encode([
            'success' => true,
            'unit_price' => $unit_price,
            'new_total_price' => $new_total_price,
            'subtotal' => $cart_totals['subtotal'],
            'total_quantity' => $cart_totals['total_quantity']
        ]);
    }
}
