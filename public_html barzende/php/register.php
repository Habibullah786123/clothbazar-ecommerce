<?php
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $otp_code = rand(100000, 999999);  // Generate OTP code
    $otp_expiration = date("Y-m-d H:i:s", strtotime('+10 minutes')); // OTP valid for 10 minutes

    // Check if email or CNIC already exists
    $checkQuery = "SELECT * FROM users WHERE email='$email' OR cnic='$cnic'";
    $result = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        echo "Email or CNIC already registered. Please try with a different one.";
    } else {
        // Insert user data along with OTP into the database
        $query = "INSERT INTO users (first_name, last_name, email, phone, cnic, password, otp_code, otp_expiration, is_verified) 
                  VALUES ('$first_name', '$last_name', '$email', '$phone', '$cnic', '$hashed_password', '$otp_code', '$otp_expiration', 0)";

        if (mysqli_query($conn, $query)) {
            // Prepare the HTML email content
            $subject = "Your OTP Code for Barzende";
            $message = "
            <html>
            <head>
              <title>Your OTP Code</title>
            </head>
            <body style='font-family: Arial, sans-serif;'>
              <div style='max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 10px;'>
                <h2 style='color: #333;'>Hi $first_name,</h2>
                <p style='font-size: 16px; color: #555;'>Your OTP code is: <strong style='color: #007BFF; font-size: 24px;'>$otp_code</strong>.</p>
                <p style='font-size: 16px; color: #555;'>Please enter this OTP to verify your email. The OTP is valid for 10 minutes.</p>
                <p style='font-size: 16px; color: #555;'>Thank you for using <strong>Barzende</strong>.</p>
                <footer style='margin-top: 20px;'>
                  <p style='font-size: 12px; color: #aaa;'>If you did not request this OTP, please ignore this email.</p>
                </footer>
              </div>
            </body>
            </html>
            ";

            // Set content-type header for HTML email
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: noreply@barzende.com";

            // Send the email
            if (mail($email, $subject, $message, $headers)) {
                echo "An OTP has been sent to your email. Please check your inbox.";
            } else {
                echo "Failed to send OTP. Please try again.";
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    mysqli_close($conn);
}
?>
