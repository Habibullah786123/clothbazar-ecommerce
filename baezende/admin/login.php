<?php
session_start();
include_once "actions/db_connect.php";

$username = $_POST['name'];
$password = $_POST['password'];

// Prepare the SQL statement
$stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE name = ?");
$stmt->bind_param("s", $username);

// Execute the statement
$stmt->execute();

// Get the result
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verify the hashed password
    if (password_verify($password, $user['password'])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['name'] = $username;
        $_SESSION['id'] = $user['id'];

        header("Location: index.php");
        exit;
    } else {
        echo "Username or password incorrect";
    }
} else {
    echo "Username or password incorrect";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
