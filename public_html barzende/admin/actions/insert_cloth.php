<?php
// Database connection
session_start();

include "db_connect.php";
// Check if the user is logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // If logged in, allow access to the index page
    $_SESSION['name'];
    $userId = $_SESSION['id'];

    // Place your index page content here

} else {
    // If not logged in, redirect to the login page
    header("Location: login.html");
    exit;
}
// Collect and sanitize input
$name = $_POST['name'];
$description = $_POST['description'];
$category = $_POST['category'];
$brand = $_POST['brand'];
$gender = $_POST['gender'];
$sizes = $_POST['size'];
$colors = $_POST['color'];
$price = $_POST['price'];
$discount = isset($_POST['discount']) && $_POST['discount'] !== '' ? $_POST['discount'] :
$quantity = $_POST['quantity'];

// Insert product
$sql = "INSERT INTO products (name, description, category, brand, gender, price, discount, quantity)
        VALUES ('$name', '$description', '$category', '$brand', '$gender', '$price', " . 
        ($discount === NULL ? "NULL" : "'$discount'") . ", '$quantity')";

if ($conn->query($sql) === TRUE) {
    $productId = $conn->insert_id;

    // Insert sizes into cloth_size table
    foreach ($sizes as $size) {
        $sqlSize = "INSERT INTO product_size (product_id, user_id, size) VALUES ($productId, $userId, '$size')";
        if (!$conn->query($sqlSize)) {
            echo "<script>alert('Error inserting size: " . $conn->error . "');</script>";
        }
    }

    // Insert colors into product_color table
    foreach ($colors as $color) {
        $sqlColor = "INSERT INTO product_color (product_id, user_id, color) VALUES ($productId, $userId, '$color')";
        if (!$conn->query($sqlColor)) {
            echo "<script>alert('Error inserting color: " . $conn->error . "');</script>";
        }
    }

    // Handle multiple image uploads
    if (isset($_FILES['image']) && !empty($_FILES['image']['name'][0])) {
        $imageCount = count($_FILES['image']['name']);
        for ($i = 0; $i < $imageCount; $i++) {
            if ($_FILES['image']['error'][$i] == UPLOAD_ERR_OK) {
                $targetDir = "img/"; // Ensure this directory is writable
                $targetFile = $targetDir . basename($_FILES["image"]["name"][$i]);


                // Move the uploaded file to the target directory
                if (move_uploaded_file($_FILES["image"]["tmp_name"][$i], $targetFile)) {
                    $imagePath = $targetFile;
                    // Insert image path into database
                    $sqlImage = "INSERT INTO product_images (product_id, image_path) VALUES ($productId, '$imagePath')";
                    if (!$conn->query($sqlImage)) {
                        echo "<script>alert('Error inserting image: " . $conn->error . "');</script>";
                    }
                } else {
                    echo "<script>alert('Error moving file " . $_FILES["image"]["name"][$i] . "');</script>";
                }
            } else {
                echo "<script>alert('Error code for file " . $_FILES["image"]["name"][$i] . ": " . $_FILES['image']['error'][$i] . "');</script>";
            }
        }
    } else {
        echo "<script>alert('No images were uploaded.');</script>";
    }

    // Display success message and redirect
    echo "<script>
            alert('New product added successfully.');
            window.location.href='../insert_product.php';
          </script>";
} else {
    echo "<script>
            alert('Error: " . $sql . "<br>" . $conn->error . "');
            window.location.href='insert_product.php';
          </script>";
}

$conn->close();
