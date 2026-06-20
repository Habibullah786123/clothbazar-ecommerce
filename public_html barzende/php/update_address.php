<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $address_id = $_POST['id'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $building = mysqli_real_escape_string($conn, $_POST['building']);
    $colony = mysqli_real_escape_string($conn, $_POST['colony']);
    $state_id = $_POST['state'];
    $city_id = $_POST['city'];
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "UPDATE user_addresses SET 
            full_name='$full_name', phone='$phone', building='$building', colony='$colony',
            state_id='$state_id', city_id='$city_id', area='$area', address='$address'
            WHERE user_id='$user_id' AND id= '$address_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Address updated successfully');
                window.location.href = '../checkout.php'; // Redirect to a success page
              </script>";
    } else {
        $error_message = "Error: " . $sql . "\\n" . mysqli_error($conn);
        echo "<script>
                alert('$error_message');
                window.history.back(); 
              </script>";
    }
    mysqli_close($conn);
} else {
    echo "<script>
            alert('Invalid request');
            window.history.back();
          </script>";
}
