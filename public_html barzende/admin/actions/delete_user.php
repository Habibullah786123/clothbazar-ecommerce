<?php
include "db_connect.php";

// Check if ID is set in the URL and is numeric
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // First, verify if the user exists in the database
    $stmt = $conn->prepare("SELECT id FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // User exists, proceed with deletion
        $stmt->close();

        // Prepare delete statement
        $stmt = $conn->prepare("DELETE FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo "<script>alert('User deleted successfully'); window.location.href='../user.php';</script>";
        } else {
            echo "<script>alert('Error deleting user: " . $stmt->error . "'); window.location.href='../user.php';</script>";
        }
    } else {
        // User not found
        echo "<script>alert('User not found'); window.location.href='../user.php';</script>";
    }

    // Close statement
    $stmt->close();
} else {
    // ID parameter is missing or invalid
    echo "<script>alert('Invalid user ID'); window.location.href='../user.php';</script>";
}

// Close connection
$conn->close();
?>
