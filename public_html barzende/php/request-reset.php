<?php
include 'db_connect.php'; // Adjust the path as needed

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    if (empty($email)) {
        echo "Email is required.";
        exit;
    }

    // Check if the email exists
    $sql = "SELECT id FROM users WHERE email = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            echo "No account found with that email address.";
            exit;
        }
        $stmt->close();
    } else {
        echo "Database error.";
        exit;
    }

    // Generate a secure token
    $reset_token = bin2hex(random_bytes(32));
    $token_expiration = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Update token in the database
    $sql = "UPDATE users SET reset_token = ?, token_expiration = ? WHERE email = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sss", $reset_token, $token_expiration, $email);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "Database error.";
        exit;
    }

    // Send token to user's email with improved UI
    $to = $email;
    $subject = "Password Reset Request";
    $reset_link = "https://barzende.com/reset-password.html?token=" . urlencode($reset_token);



    $message = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Password Reset</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                color: #333;
                margin: 0;
                padding: 0;
            }
            .email-container {
                width: 100%;
                padding: 20px;
                background-color: #f4f4f4;
                display: flex;
                justify-content: center;
            }
            .email-content {
                max-width: 600px;
                background-color: #fff;
                padding: 40px;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
            .email-header {
                text-align: center;
                padding-bottom: 20px;
            }
            .email-header h1 {
                color: #444;
            }
            .email-body {
                text-align: center;
                font-size: 16px;
                line-height: 1.5;
                padding-bottom: 20px;
            }
            .email-body p {
                color: #777;
            }
            .email-footer {
                text-align: center;
                padding-top: 20px;
                font-size: 12px;
                color: #999;
            }
            .reset-button {
                display: inline-block;
                background-color: #28a745;
                color: #fff;
                padding: 15px 30px;
                text-decoration: none;
                border-radius: 5px;
                font-size: 16px;
            }
            .reset-button:hover {
                background-color: #218838;
            }
            .logo {
                text-align: center;
                margin-bottom: 20px;
            }
            .logo img {
                max-width: 150px;
            }
        </style>
    </head>
    <body>

    <div class="email-container">
        <div class="email-content">
            <div class="logo">
                <img src="https://barzende.com/media/images/logo.png" alt="Bazende Logo">
            </div>
            <div class="email-header">
                <h1>Password Reset Request</h1>
            </div>
            <div class="email-body">
                <p>Hello,</p>
                <p>We received a request to reset the password for your Bazende account. If you did not request this, please ignore this email.</p>
                <p>Click the button below to reset your password:</p>
                <a href="' . $reset_link . '" class="reset-button" style="display: inline-block; background-color: #28a745; color: #fff; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 16px;">Reset Password</a>

            </div>
            <div class="email-footer">
                <p>&copy; ' . date('Y') . ' Bazende. All Rights Reserved.</p>
            </div>
        </div>
    </div>

    </body>
    </html>
    ';

    // Set the email headers
    $headers = "From: Bazende <no-reply@barzende.com>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Send the email
    if (mail($to, $subject, $message, $headers)) {
        // Success message with redirection to the login page
        echo "
        <html>
        <head>
          <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css' rel='stylesheet'>
          <style>
            body {
              display: flex;
              justify-content: center;
              align-items: center;
              height: 100vh;
              font-family: Arial, sans-serif;
              background-color: #f9f9f9;
            }
            .success-container {
              text-align: center;
              background-color: white;
              padding: 40px;
              border-radius: 15px;
              box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            .success-icon {
              color: #28a745;
              font-size: 64px;
              margin-bottom: 20px;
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
          <div class='success-container'>
            <i class='fas fa-envelope success-icon'></i>
            <p class='message'>Password Reset Link Sent!</p>
            <p class='sub-message'>Please check your email for further instructions. You will be redirected to the login page shortly...</p>
          </div>
          <script>
            setTimeout(function(){
              window.location.href = '../login.html'; // Redirect to login page
            }, 3000); // 3-second delay
          </script>
        </body>
        </html>";
    } else {
        echo "Failed to send password reset link.";
    }
}
?>
