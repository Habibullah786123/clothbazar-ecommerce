<?php
include_once "db_connect.php"; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $subtitle = $conn->real_escape_string($_POST['subtitle']);
    $text_alignment = $conn->real_escape_string($_POST['text_alignment']);
    
    // Check if a new image has been uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_url = 'img/' . basename($_FILES['image']['name']);
        
        // Move the uploaded file to the img directory
        if (move_uploaded_file($_FILES['image']['tmp_name'], $image_url)) {
            // Update with new image
            $query = $conn->prepare("UPDATE sliders SET title = ?, subtitle = ?, text_alignment = ?, image_url = ? WHERE id = ?");
            $query->bind_param("ssssi", $title, $subtitle, $text_alignment, $image_url, $id);
        } else {
            echo "Failed to move the uploaded file.";
            exit;
        }
    } else {
        // Update without changing the image
        $query = $conn->prepare("UPDATE sliders SET title = ?, subtitle = ?, text_alignment = ? WHERE id = ?");
        $query->bind_param("sssi", $title, $subtitle, $text_alignment, $id);
    }
    
    // Execute the query and check if it was successful
    if ($query->execute()) {
        echo "<script>alert('Slider updated successfully'); window.location.href='../slider.php';</script>";
    } else {
        echo "Error updating slider: " . $conn->error;
    }

    $query->close();
    $conn->close();

    // Redirect back to the main page after update
    echo "<script>alert('Slider updated successfully'); window.location.href='../slider.php';</script>";
    exit;
} else {
    echo "Invalid request method.";
}
?>
