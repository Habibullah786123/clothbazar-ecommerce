<?php
// Database connection
$servername = "localhost"; // Replace with your database server
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "clothbazar"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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
            echo "Error: " . mysqli_error($conn);
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
