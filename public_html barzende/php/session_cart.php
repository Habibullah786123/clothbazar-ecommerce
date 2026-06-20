<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db_connect.php";

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Retrieve and sanitize user inputs from POST request
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
    $selected_color = isset($_POST['product_color']) ? mysqli_real_escape_string($conn, $_POST['product_color']) : null;
    $selected_size = isset($_POST['product_size']) ? mysqli_real_escape_string($conn, $_POST['product_size']) : null;
    $quantity = isset($_POST['product_quantity']) ? intval($_POST['product_quantity']) : 1; // Default quantity is 1
    $return_url = isset($_POST['return_url']) ? $_POST['return_url'] : ''; // Get the URL to return to

    // Check if product ID exists
    if ($product_id === null) {
        echo "Product ID is missing.";
        exit();
    }

    // Prepared statement for product query
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product_result = $stmt->get_result();
    $product = $product_result->fetch_assoc();
    
    if (!$product) {
        echo "Product not found.";
        exit();
    }

    // Prepared statement for product images query
    $stmt_img = $conn->prepare("SELECT * FROM product_images WHERE product_id = ?");
    $stmt_img->bind_param("i", $product_id);
    $stmt_img->execute();
    $image_result = $stmt_img->get_result();
    $image = $image_result->fetch_assoc();

    if (!$image) {
        echo "Image not found for product.";
        exit();
    }

    // Store the product in the session cart
    $_SESSION['cart'][$product_id] = [
        'product_id' => $product_id,
        'color' => $selected_color,
        'size' => $selected_size,
        'quantity' => $quantity,
        'price' => $product['price'],
        'image_path' => $image['image_path'],
        'name' => $product['name']
    ];

    // Check if the URL contains query parameters and append success message
    if (strpos($return_url, '?') !== false) {
        $redirect_url = $return_url . "&message=success";
    } else {
        $redirect_url = $return_url . "?message=success";
    }

    // Redirect to the return URL after adding the product to the session cart
    header("Location: " . $redirect_url);
    exit();

} else {
    echo "Invalid request method.";
}
?>
