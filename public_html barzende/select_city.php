<?php
include 'db_connect.php'; // Make sure to include your database connection file

if (isset($_GET['state_id'])) {
    $state_id = $_GET['state_id'];

    // Fetch cities based on the selected state
    $citysql = "SELECT * FROM cities WHERE state_id = $state_id";
    $data = mysqli_query($conn, $citysql);

    // Default option
    echo '<option value="">Select a city</option>';
    
    // Generate the city options dynamically
    while ($city = mysqli_fetch_assoc($data)) {
        echo '<option value="' . $city['id'] . '">' . $city['name'] . '</option>';
    }
}
?>
