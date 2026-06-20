<!DOCTYPE html>
<html lang="en">
<head>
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
<body>
    
<?php
// Include database connection
include('db_connect.php');

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch the product data from the database
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);

        // Fetch product images
        $image_query = "SELECT * FROM product_images WHERE product_id = $product_id";
        $image_result = mysqli_query($conn, $image_query);

        ?>
        <div class="col-12">
            <span class="close-qv"><i class="flaticon-close"></i></span>
        </div>
        <div class="col-md-6">
            <div class="quickview-slider">
                <div class="slider-for">
                    <?php while ($image = mysqli_fetch_assoc($image_result)) { ?>
                        <div class=''>
                            <img src='admin/actions/<?php echo $image['image_path']; ?>' alt='Thumb'>
                        </div>
                    <?php } ?>
                </div>
                <div class="slider-nav">
                    <?php
                    mysqli_data_seek($image_result, 0);
                    while ($image = mysqli_fetch_assoc($image_result)) {
                        ?>
                        <div class=''>
                            <img src='admin/actions/<?php echo $image['image_path']; ?>' alt='Thumb'>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="product-details">
                <h5 class="pro-title"><?php echo $product['name']; ?></h5>
                <span class="price">Price: $<?php echo $product['price']; ?></span>
                <p><?php echo $product['description']; ?></p>

                <!-- Additional Details: Size and Color -->
                <div class="size-variation">
                    <span>Size:</span>
                    <select name="size-value" id="size-selection">
                        <?php
                        $size_query = "SELECT * FROM product_size WHERE product_id = $product_id";
                        $size_result = mysqli_query($conn, $size_query);
                        while ($size = mysqli_fetch_assoc($size_result)) {
                            echo "<option value='" . $size['size'] . "'>" . $size['size'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="color-variation">
                    <span>Color:</span>
                    <ul id="color-selection">
                        <?php
                        $color_query = "SELECT * FROM product_color WHERE product_id = $product_id";
                        $color_result = mysqli_query($conn, $color_query);
                        while ($color = mysqli_fetch_assoc($color_result)) {
                            echo '<li><a href="#!" style="background-color:' . $color['color'] . '"></a></li>';
                        }
                        ?>
                    </ul>
                </div>

                <div class="add-tocart-wrap">
                    <form method="post" action="php/save_cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" id="selected-color" name="product_color" value="">
                        <input type="hidden" id="selected-size" name="product_size" value="">
                        <div class="cart-plus-minus-button">
                            <input type="text" value="1" name="product_quantity" class="cart-plus-minus">
                        </div>
                        <button type="submit" class="add-to-cart"><i class="flaticon-shopping-purse-icon"></i>Add To Cart</button>
                    </form>
                </div>

                <div class="product-social">
                    <span>Share:</span>
                    <ul>
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo '<h3>Product not found</h3>';
    }
} else {
    echo '<h3>No product selected</h3>';
}
?>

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
	<!--Google map api -->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsBrMPsyNtpwKXPPpG54XwJXnyobfMAIc"></script>


	<!-- Site Scripts -->
	<script src="assets/js/app.js"></script>

</body>
</html>