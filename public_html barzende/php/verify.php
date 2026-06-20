<?php
include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $otp_code = mysqli_real_escape_string($conn, $_POST['otp']);

    $query = "SELECT otp_code, otp_expiration FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $stored_otp = $row['otp_code'];
        $otp_expiration = $row['otp_expiration'];

        // Check if OTP matches and has not expired
        if ($stored_otp == $otp_code && strtotime($otp_expiration) > time()) {
            // Update user as verified
            $updateQuery = "UPDATE users SET is_verified=1 WHERE email='$email'";
            if (mysqli_query($conn, $updateQuery)) {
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
                    <i class='fas fa-check-circle success-icon'></i>
                    <p class='message'>Email Verified Successfully!</p>
                    <p class='sub-message'>You will be redirected to the login page shortly...</p>
                  </div>
                  <script>
                    setTimeout(function(){
                      window.location.href = '../login.html'; // Redirect to login page
                    }, 3000); // 3-second delay
                  </script>
                </body>
                </html>
                ";
            } else {
                echo "Failed to verify email.";
            }
        } else {
            echo "Invalid or expired OTP.";
        }
    } else {
        echo "No user found with that email.";
    }

    mysqli_close($conn);
}
?>
