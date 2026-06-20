<?php
// Start the session
session_start();

// Include database connection file
include('db_connect.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture and sanitize the form inputs
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to check if the email exists in the database
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Password is correct, set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];

            // Redirect to a protected page or dashboard
            header("Location: ../index.html");
            exit();
        } else {
            // Password is incorrect
            echo "<script>alert('Invalid email or password. Please try again.'); window.history.back();</script>";
        }
    } else {
        // Email not found
        echo "<script>alert('Invalid email or password. Please try again.'); window.history.back();</script>";
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
