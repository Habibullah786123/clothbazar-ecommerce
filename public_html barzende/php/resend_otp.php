<?php
include("db_connect.php");

if (isset($_GET['email'])) {
    $email = mysqli_real_escape_string($conn, $_GET['email']);
    $otp_code = rand(100000, 999999);  // Generate new OTP code
    $otp_expiration = date("Y-m-d H:i:s", strtotime('+10 minutes')); // New OTP valid for 10 minutes

    $updateQuery = "UPDATE users SET otp_code='$otp_code', otp_expiration='$otp_expiration' WHERE email='$email'";

    if (mysqli_query($conn, $updateQuery)) {
        // Send the new OTP email
        $subject = "Resend OTP Code for Barzende";
        $message = "
        <html>
        <head>
          <title>Your New OTP Code</title>
        </head>
        <body style='font-family: Arial, sans-serif;'>
          <div style='max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 10px;'>
            <h2 style='color: #333;'>Hi,</h2>
            <p style='font-size: 16px; color: #555;'>Your new OTP code is: <strong style='color: #007BFF; font-size: 24px;'>$otp_code</strong>.</p>
            <p style='font-size: 16px; color: #555;'>The OTP is valid for 10 minutes.</p>
            <p style='font-size: 16px; color: #555;'>Thank you for using <strong>Barzende</strong>.</p>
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
            echo "
            <html>
            <head>
              <style>
                body {
                  display: flex;
                  justify-content: center;
                  align-items: center;
                  height: 100vh;
                  font-family: Arial, sans-serif;
                  background-color: #f9f9f9;
                }
                .info-container {
                  text-align: center;
                  background-color: white;
                  padding: 40px;
                  border-radius: 15px;
                  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                }
                .message {
                  font-size: 24px;
                  color: #333;
                }
                .sub-message {
                  font-size: 16px;
                  color: #777;
                }
              </style>
            </head>
            <body>
              <div class='info-container'>
                <p class='message'>New OTP Sent!</p>
                <p class='sub-message'>Please check your email for the new OTP.</p>
              </div>
            </body>
            </html>
            ";
        } else {
            echo "Failed to send the new OTP. Please try again.";
        }
    } else {
        echo "Error updating OTP: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
