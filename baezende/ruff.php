<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data from POST request
    $product_id = $_POST['product_id'];
    $product_color = isset($_POST['product_color']) ? $_POST['product_color'] : NULL;
    $product_size = isset($_POST['product_size']) ? $_POST['product_size'] : NULL;
    $product_quantity = isset($_POST['product_quantity']) ? intval($_POST['product_quantity']) : 0;

    // Display the values for debugging
    echo "<h3>Posted Data</h3>";
    echo "Product ID: " . htmlspecialchars($product_id) . "<br>";
    echo "Product Color: " . htmlspecialchars($product_color) . "<br>";
    echo "Product Size: " . htmlspecialchars($product_size) . "<br>";
    echo "Product Quantity: " . htmlspecialchars($product_quantity) . "<br>";
} else {
    echo "<h3>Error</h3>";
    echo "Some fields are missing. Please ensure all values are posted.<br>";
}
?>
