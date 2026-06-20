<?php
include_once "db_connect.php"; // Include your database connection file

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepare and execute the delete query
    $query = $conn->prepare("DELETE FROM sliders WHERE id = ?");
    $query->bind_param("i", $id);

    if ($query->execute()) {
        echo "<script>alert('Slider deleted successfully'); window.location.href='../slider.php';</script>";
    } else {
        echo "Error deleting slider: " . $conn->error;
    }

    $query->close();
    $conn->close();

    // Redirect back to the main page after deletion
    echo "<script>alert('Slider deleted successfully'); window.location.href='../slider.php';</script>";
    exit;
} else {
    echo "No slider ID provided";
}
?>
