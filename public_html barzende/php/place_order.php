<?php
session_start(); // Ensure session is started before using session variables
$userid = $_SESSION['user_id'];
include('db_connect.php');

// Ensure that $userid is sanitized to prevent SQL injection attacks
$userid = mysqli_real_escape_string($conn, $userid);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Case 1: Direct purchase (check for product_id first)
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        $productId = $_POST['product_id'];
        $quantity = $_POST['product_quantity'];
        $color = $_POST['product_color'];
        $size = $_POST['product_size'];
        $paymentMethod = $_POST['paymentMethod'];

        // Validate data
        if (empty($productId) || empty($quantity) || empty($paymentMethod)) {
            echo "<script>alert('Invalid input data. Please try again.');</script>";
            exit();
        }

        // Fetch product details
        $stmt = $conn->prepare("SELECT price, discount FROM products WHERE id = ?");
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $productData = $result->fetch_assoc();
        $stmt->close();

        if (!$productData) {
            echo "<script>alert('Product not found.');</script>";
            exit();
        }

        $price = $productData['price'];
        $discount = $productData['discount'];
        $finalPrice = $price - ($price * $discount / 100);
        $subtotal = $finalPrice * $quantity;

        // Insert into orders table
        $orderQuery = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, order_date) VALUES (?, ?, ?, NOW())");
        $orderQuery->bind_param("ids", $userid, $subtotal, $paymentMethod);
        $orderQuery->execute();
        $orderId = $orderQuery->insert_id; // Get the inserted order ID
        $orderQuery->close();

        // Insert into order_items table
        $orderItemQuery = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, color, size) VALUES (?, ?, ?, ?, ?, ?)");
        $orderItemQuery->bind_param("iiidss", $orderId, $productId, $quantity, $finalPrice, $color, $size);
        $orderItemQuery->execute();
        $orderItemQuery->close();

        // Handle payment method
        if ($paymentMethod === 'online') {
            $_SESSION['order_id'] = $orderId; // Store order ID for payment page
            header("Location: ../onlinepay.php");
            exit();
        } else {
            header("Location: ../success.html");
            exit();
        }
    }
    // Case 2: Products coming from cart
    elseif (isset($_POST['placeOrder'])) {
        $paymentMethod = $_POST['paymentMethod'];
        $selectedProducts = json_decode($_POST['selectedProducts'], true);

        // Check if $selectedProducts is an array and not null
        if (!is_array($selectedProducts) || empty($selectedProducts)) {
            echo "<script>
                    alert('No products selected.');
                    window.location.href = '../checkout.php'; // Redirect to account page or an error page
                  </script>";
            exit();
        }

        // Further actions like inserting cart products into DB...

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
            $productQuery = "SELECT price, discount FROM products WHERE id = $productId";
            $productResult = mysqli_query($conn, $productQuery);
            $productData = mysqli_fetch_assoc($productResult);
            $discount = $productData['discount'];

            if ($productData) {
                $price = $productData['price'] - ($productData['price'] * $discount / 100);
                $subtotal += $price * $quantity;
            } elseif ($productData) {
                $price = $productData['price'];
                $subtotal += $price * $quantity;
            } else {
                echo "<script>
                    alert('Product not found.');
                  </script>";
                exit();
            }
        }

        $totalAmount = $subtotal; // Add delivery fee if required

        // Insert into orders table
        $orderQuery = "INSERT INTO orders (user_id, total_amount, payment_method, order_date) 
                   VALUES ($userid, $totalAmount, '$paymentMethod', NOW())";
        mysqli_query($conn, $orderQuery);
        $orderId = mysqli_insert_id($conn); // Get the inserted order ID

        // Insert into order_items table
        foreach ($selectedProducts as $product) {
            $productId = $product['product_id'];
            $quantity = $product['quantity'];

            // Fetch price individually for each product
            $productQuery = "SELECT price, discount FROM products WHERE id = $productId";
            $productResult = mysqli_query($conn, $productQuery);
            $productData = mysqli_fetch_assoc($productResult);
            $discount = $productData['discount'];
            if ($discount) {
                $price = $productData['price'] - ($productData['price'] * $discount / 100);
            } else {
                $price = $productData['price'];
            }

            // Fetch color and size from the user_cart table
            $colorSizeQuery = "SELECT color, size FROM user_cart WHERE user_id = $userid AND product_id = $productId";
            $colorSizeResult = mysqli_query($conn, $colorSizeQuery);
            $colorSize = mysqli_fetch_assoc($colorSizeResult);

            if ($productData && $colorSize) {
                $orderItemQuery = "INSERT INTO order_items (order_id, product_id, quantity, price, color, size) 
                               VALUES ($orderId, $productId, $quantity, '$price', '{$colorSize['color']}', '{$colorSize['size']}')";
                mysqli_query($conn, $orderItemQuery);
            }
        }

        // Clear the cart for this user
        $clearCartQuery = "DELETE FROM user_cart WHERE user_id = $userid";
        mysqli_query($conn, $clearCartQuery);

        if ($paymentMethod == 'online') {
            // Store order_id in the session to pass to the online payment page
            $_SESSION['order_id'] = $orderId;

            // Redirect to online payment page
            header("location: ../onlinepay.php");
            exit();
        } else {
            // Redirect to success page
            header("location: ../success.html");
            exit();
        }
    }
    // Invalid request
    else {
        echo "<script>
                alert('Invalid request.');
              </script>";
    }
}
