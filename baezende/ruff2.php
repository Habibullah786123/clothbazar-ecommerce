<?php
session_start();
include('db_connect.php');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure session is started before using session variables
if (isset($_SESSION['user_id'])) {
    $userid = $_SESSION['user_id'];
    $userid = mysqli_real_escape_string($conn, $userid);
}
?>
<!doctype html>
<html>

<head>
    <!-- Meta Data -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comercio - Fashion Shop Ecommerce HTML Template</title>

    <!-- Fav Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/fav-icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/fav-icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/fav-icons/favicon-16x16.png">

    <!-- Dependency Styles -->
    <link rel="stylesheet" href="dependencies/bootstrap/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="dependencies/fontawesome/css/fontawesome-all.min.css" type="text/css">
    <link rel="stylesheet" href="dependencies/owl.carousel/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="dependencies/owl.carousel/css/owl.theme.default.min.css" type="text/css">
    <link rel="stylesheet" href="dependencies/flaticon/css/flaticon.css" type="text/css">
    <link rel="stylesheet" href="dependencies/wow/css/animate.css" type="text/css">
    <link rel="stylesheet" href="dependencies/jquery-ui/css/jquery-ui.css" type="text/css">
    <link rel="stylesheet" href="dependencies/venobox/css/venobox.css" type="text/css">
    <link rel="stylesheet" href="dependencies/slick-carousel/css/slick.css" type="text/css">

    <!-- Site Stylesheet -->
    <link rel="stylesheet" href="assets/css/app.css" type="text/css">
</head>

<body id="home-version-1" class="home-version-1" data-style="default">
    <div class="col-md-7 col-lg-6 col-xl-8">
        <div class="list-pro-det">
            <h5 class="pro-title">
                <a href="product-fullwidth.php?id=<?php echo htmlspecialchars($row['id']); ?>">
                    <?php echo htmlspecialchars($row['name']); ?>
                </a>
            </h5>
            <span>$<?php echo number_format($row['price'], 2); ?></span>
            <p>
                <?php
                // Assuming you have a 'description' field in your products table
                echo htmlspecialchars($row['description']) ;
                ?>
            </p>
            <?php
            if (isset($_SESSION['user_id'])) {
            ?>
                <form action="php/save_cart.php" method="POST" style="display: inline;">
                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                    <input type="hidden" name="product_quantity" value="1"> <!-- Example quantity, can be dynamic -->
                    <button type="submit" class="btn-two" style="cursor: pointer;">
                        Add to cart
                    </button>
                </form>
            <?php
            } else {
            ?>
                <a class="btn-two" href="php/session_cart.php?id=<?php echo htmlspecialchars($row['id']); ?>">Add to cart</a>
            <?php
            }
            ?>
        </div>
    </div>

    <!-- Dependency Scripts -->
    <script src="dependencies/jquery/jquery.min.js"></script>
    <script src="dependencies/popper.js/popper.min.js"></script>
    <script src="dependencies/bootstrap/js/bootstrap.min.js"></script>
    <script src="dependencies/owl.carousel/js/owl.carousel.min.js"></script>
    <script src="dependencies/wow/js/wow.min.js"></script>
    <script src="dependencies/isotope-layout/js/isotope.pkgd.min.js"></script>
    <script src="dependencies/imagesloaded/js/imagesloaded.pkgd.min.js"></script>
    <script src="dependencies/jquery.countdown/js/jquery.countdown.min.js"></script>
    <script src="dependencies/gmap3/js/gmap3.min.js"></script>
    <script src="dependencies/venobox/js/venobox.min.js"></script>
    <script src="dependencies/slick-carousel/js/slick.js"></script>
    <script src="dependencies/headroom/js/headroom.js"></script>
    <script src="dependencies/jquery-ui/js/jquery-ui.min.js"></script>

    <!-- Custom Script for Tab Functionality -->
    <script>
        $(document).ready(function() {
            $('a[data-toggle="tab"]').on('click', function(e) {
                e.preventDefault(); // Prevent default behavior
                var target = $(this).attr('href'); // Get the target tab content

                // Activate the selected tab and deactivate the others
                $('a[data-toggle="tab"]').removeClass('active');
                $(this).addClass('active');

                // Show the target tab content and hide the others
                $('.tab-pane').removeClass('show active');
                $(target).addClass('show active');
            });
        });
    </script>

    <!-- Google Map API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsBrMPsyNtpwKXPPpG54XwJXnyobfMAIc"></script>

    <!-- Site Scripts -->
    <script src="assets/js/app.js"></script>
</body>

</html>