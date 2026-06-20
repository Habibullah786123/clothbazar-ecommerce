<?php
// Database connection
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Save data to database
    $sql = "INSERT INTO contact_form (first_name, last_name, email, phone, message)
            VALUES ('$first_name', '$last_name', '$email', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Display success message in alert and redirect
        echo "<script>
            alert('Data saved successfully!');
            window.location.href = '../contact.php'; // Redirect to the thank you page or any desired page
        </script>";
    } else {
        // Display error message
        echo "<script>
            alert('Error: " . $conn->error . "');
            window.history.back(); // Redirects back to the form page in case of an error
        </script>";
    }
}

// Close connection
$conn->close();
?>
