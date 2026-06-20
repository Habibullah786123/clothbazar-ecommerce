<?php
// Database connection
include "db_connect.php";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $product_id = $_POST['product_id'];
    $user_id = $_POST['user_id'];
    $rating = $_POST['rating'];
    $review_text = $_POST['rating-form'];
    
    // Handle file upload
    $image = $_FILES['image']['name'];
    $target_dir = "../media/"; // Make sure this directory exists
    $target_file = $target_dir . basename($image);
    
    // Move uploaded file to target directory
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        // Successfully uploaded
    } else {
        echo "<script>alert('Sorry, there was an error uploading your file.'); window.location.href='../product-fullwidth.php';</script>";
        $image = null; // Set to null if upload fails
    }
    
    // Prepare SQL query
    $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, review_text, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $product_id, $user_id, $rating, $review_text, $image);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Review submitted successfully!'); window.location.href='../product-fullwidth.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
