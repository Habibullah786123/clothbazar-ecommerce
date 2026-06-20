<?php
session_start();
include "db_connect.php";

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // If not logged in, redirect to the login page
    header("Location: login.html");
    exit;
}

// User is logged in, get the username from session
$updated_by = $_SESSION['name'] ?? 'default_user';

if (isset($_POST['submit']) && isset($_FILES['image'])) {
    // Check for file upload errors
    if ($_FILES['image']['error'] != 0) {
        echo "Error uploading file";
        exit;
    }

    // Assuming you are saving your uploaded files in a directory called 'uploads'
    $target_dir = "img/";
    $target_file = $target_dir . basename($_FILES['image']['name']);
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        echo "Sorry, there was an error uploading your file.";
        exit;
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO category (image, title, page_link, category, updated_by) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
        exit;
    }

    $title = $_POST['title'];
    $page_link = $_POST['page_link'];
    $category = $_POST['category'];

    if (!$stmt->bind_param("sssss", $target_file, $title, $page_link, $category, $updated_by)) {
        echo "Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error;
        exit;
    }

    if ($stmt->execute()) {
        header("Location: ../category.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
