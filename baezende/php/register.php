<?php

include ("db_connect.php");
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture and sanitize the form inputs
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Encrypt the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email or CNIC already exists
    $checkQuery = "SELECT * FROM users WHERE email='$email' OR cnic='$cnic'";
    $result = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        // Email or CNIC already exists
        echo "Email or CNIC already registered. Please try with a different one.";
    } else {
        // Insert the data into the database
        $query = "INSERT INTO users (first_name, last_name, email, phone, cnic, password) 
                  VALUES ('$first_name', '$last_name', '$email', '$phone', '$cnic', '$hashed_password')";

        if (mysqli_query($conn, $query)) {
            // Successfully registered
            // echo "Registration successful!";
            // Redirect to a different page if needed
            header("Location: ../login.html");
            // exit();
        } else {
            // Error occurred during registration
            echo "<script>alert(". mysqli_error($conn) ."); window.history.back();</script>";
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
