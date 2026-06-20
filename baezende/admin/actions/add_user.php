<?php
// Include database connection file
include('db_connect.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture and sanitize the form inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cast = mysqli_real_escape_string($conn, $_POST['cast']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Encrypt the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Handle the file upload
    $image = $_FILES['image']['name'];
    $target_dir = "img/";
    $target_file = $target_dir . basename($image);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the file is an actual image
    if (isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            echo "<script>alert('File is not an image.'); window.history.back();</script>";
            exit();
        }

        // Check file size (limit to 5MB)
        if ($_FILES['image']['size'] > 5000000) {
            echo "<script>alert('Sorry, your file is too large.'); window.history.back();</script>";
            exit();
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.'); window.history.back();</script>";
            exit();
        }

        // Attempt to move the uploaded file to the server
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            echo "<script>alert('Sorry, there was an error uploading your file.'); window.history.back();</script>";
            exit();
        }
    } else {
        $target_file = null; // No image uploaded
    }

    // Insert the data into the database
    $query = "INSERT INTO admin_users (name, cast, email, cnic, phone, role, password, image) 
              VALUES ('$name', '$cast', '$email', '$cnic', '$phone', '$role', '$hashed_password', '$target_file')";

    if (mysqli_query($conn, $query)) {
        // Successfully added user
        echo "<script>alert('User added successfully!'); window.location.href='../user.php';</script>";
    } else {
        // Error occurred
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
