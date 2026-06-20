<?php
session_start();
include('db_connect.php');

// Fetch order_id from the session
$orderId = $_SESSION['order_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $transactionName = mysqli_real_escape_string($conn, $_POST['transactionname']);
    $transactionNumber = mysqli_real_escape_string($conn, $_POST['transactionNumber']);

    // Handle file upload
    $transactionImage = $_FILES['transactionImage']['name'];
    $targetDir = "../media/payment";
    $targetFile = $targetDir . basename($transactionImage);
    move_uploaded_file($_FILES['transactionImage']['tmp_name'], $targetFile);


    // Insert payment details
    $paymentQuery = "INSERT INTO transactions (order_id, transaction_name, transaction_number, transaction_image) 
                     VALUES ($orderId, '$transactionName', '$transactionNumber', '$targetFile')";
    mysqli_query($conn, $paymentQuery);

    echo "<script>
            alert('Payment submitted successfully.');
            window.location.href = '../success.html'; // Redirect to success
          </script>";
    exit();
}
?>
