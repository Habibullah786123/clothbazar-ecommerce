<?php
session_start(); 
$userid = $_SESSION['user_id'];
$order = $_SESSION['order_id'];
include('db_connect.php');

$userid = mysqli_real_escape_string($conn, $userid);

$subtotal = 0;
$itemsCount = 0;
$itemsQuery = "SELECT * FROM order_items WHERE order_id = $order";
$itemsResult = mysqli_query($conn, $itemsQuery);

while ($item = mysqli_fetch_assoc($itemsResult)) {
    $subtotal += $item['price'] * $item['quantity'];
    $itemsCount += $item['quantity'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #ebebeb;
            font-family: 'Arial', sans-serif;
            color: #fff;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }

        .card {
            background-color: #fff;
            color: #333;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            padding: 20px;
        }

        .card-header {
            background: #424751;
            color: white;
            text-align: center;
            padding: 30px 20px;
            border-radius: 15px 15px 0 0;
        }

        .card-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: bold;
        }

        .card-body {
            padding: 30px;
        }

        .info-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .info-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .info-detail {
            font-size: 1rem;
            margin: 0;
        }

        .img-fluid {
            max-width: 100px;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }

        .form-label {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 30px;
            padding: 15px;
        }

        .btn-primary {
            background-color: #2575fc;
            border-color: #2575fc;
            padding: 12px 30px;
            border-radius: 30px;
            font-size: 1.2rem;
        }

        .btn-primary:hover {
            background-color: #1d63d0;
            border-color: #1a56b1;
        }

        .order-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .order-summary h3 {
            font-size: 1.6rem;
            color: #333;
            margin-bottom: 20px;
        }

        .order-summary p {
            font-size: 1.1rem;
            margin: 5px 0;
        }

        .order-summary hr {
            margin: 10px 0;
        }

        .text-danger {
            color: red;
        }
        .img-fluid {
    max-width: 100px;
    height: 80px;}
        .col-md-6{
            width: 33.3333333%;
        }
        @media (max-width: 768px) {
            .col-md-6 {
                flex: 0 0 auto;
                width: 100%;
            }
        }

    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card">
            <div class="card-header">
                <h1>Transaction Form</h1>
            </div>

            <div class="card-body">
                <div class="row">
                    <!-- JazzCash Section -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <div class="info-title">Meezan Bank</div>
                            <img src="media/img/meezan-bank-logo-04.png" alt="Meezan Bank Logo" class="img-fluid">
                        </div>
                        <div class="info-section">
                            <p class="info-detail"><span>Account:</span> 00300110396443</p>
                        </div>
                        <div class="info-section">
                            <p class="info-detail"><span>Name:</span> Abdul Basit</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-section">
                            <div class="info-title">JazzCash</div>
                            <img src="media/img/3dae7998e4ddfb250b1646b3bf6290c6.png" alt="JazzCash Logo" class="img-fluid">
                        </div>
                        <div class="info-section">
                            <p class="info-detail"><span>Account:</span> 03243541285</p>
                        </div>
                        <div class="info-section">
                            <p class="info-detail"><span>Name:</span> Abdul Basit</p>
                        </div>
                    </div>

                    <!-- Easypaisa Section -->
                    
                    
                    <div class="col-md-6">
                        <div class="info-section">
                            <div class="info-title">NayaPay</div>
                            <img src="media/img/nayapay.jpg" alt="NayaPay Logo" class="img-fluid">
                        </div>
                        <div class="info-section">
                            <p class="info-detail"><span>Account:</span>03022890100</p>
                        </div>
                        <div class="info-section">
                            <p class="info-detail"><span>Name:</span> Abdul Basit</p>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <p>Items Total (<?php echo $itemsCount; ?> items)</p>

                    <hr>
                    <h4>Total: Rs. <?php echo number_format($subtotal, 2); ?></h4>
                </div>

                <!-- Form for Transaction Details -->
                <form action="php/online_pay.php" method="post" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="transactionname" class="form-label">Transaction Name</label>
                        <input type="text" class="form-control" name="transactionname" id="transactionname" placeholder="Enter transaction name" required>
                    </div>

                    <div class="mb-4">
                        <label for="transactionNumber" class="form-label">Transaction Number</label>
                        <input type="text" class="form-control" name="transactionNumber" id="transactionNumber" placeholder="Enter transaction number" required>
                    </div>

                    <div class="mb-4">
                        <label for="transactionImage" class="form-label">Transaction Image <span class="text-danger">*</span></label>
                        <small class="form-text">Image must be under 500KB</small>
                        <input type="file" class="form-control" name="transactionImage" id="transactionImage" accept="image/*" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
