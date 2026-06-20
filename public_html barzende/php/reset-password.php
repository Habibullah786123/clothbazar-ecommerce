<?php
include 'db_connect.php'; // Adjust the path as needed

// Ensure that the token is passed either via POST (after form submission) or GET (initial load)
if (isset($_POST['token'])) {
    $token = $_POST['token'];
} elseif (isset($_GET['token'])) {
    $token = $_GET['token'];
} else {
    echo "Invalid token.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($new_password !== $confirm_password) {
        echo "Passwords do not match.";
        exit;
    }

    if (empty($token) || empty($new_password)) {
        echo "Token and new password are required.";
        exit;
    }

    // Check if the token is valid and not expired
    $sql = "SELECT email, token_expiration FROM users WHERE reset_token = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->bind_result($email, $token_expiration);
        $stmt->fetch();
        $stmt->close();

        // Check if the token has expired
        if (new DateTime() > new DateTime($token_expiration)) {
            echo "Token has expired.";
            exit;
        }

        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password in the database and clear the token
        $sql = "UPDATE users SET password = ?, reset_token = NULL, token_expiration = NULL WHERE reset_token = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $hashed_password, $token);
            if ($stmt->execute()) {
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
                    <i class='fas fa-check-circle success-icon'></i>
                    <p class='message'>Password has been reset successfully!</p>
                    <p class='sub-message'>You will be redirected to the login page shortly...</p>
                  </div>
                  <script>
                    setTimeout(function(){
                      window.location.href = '../login.html'; // Redirect to login page
                    }, 3000); // 3-second delay
                  </script>
                </body>
                </html>";
                exit;
            } else {
                echo "Failed to update password.";
            }
            $stmt->close();
        } else {
            echo "Database error.";
            exit;
        }
    } else {
        echo "Database error.";
        exit;
    }
} else {
    // Display the reset password form with token
    echo '
    <form action="" method="post">
        <input type="hidden" name="token" value="' . htmlspecialchars($token) . '">
        <label for="new_password">New Password:</label>
        <input type="password" name="new_password" required>
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" name="confirm_password" required>
        <input type="submit" value="Reset Password">
    </form>';
}
?>
