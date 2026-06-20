<?php
$page_title = "Baerdenda About-page";
include "includes/header.php"
?>
<style>
	/* Main Styling */
.contact-area {
    padding: 60px 0;
    background: #f7f7f7;
    overflow: hidden;
}

.section-heading h3 {
    font-size: 2.5rem;
    font-weight: 700;
    text-transform: capitalize;
    color: #333;
    margin-bottom: 10px;
    letter-spacing: 1px;
    position: relative;
    display: inline-block;
}

.section-heading h3 span {
    color: #FF5733; /* Highlight color for 'Barzende' */
    position: relative;
}

.about-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.6s ease-in-out;
}

.about-benefits {
    list-style: none;
    padding-left: 0;
    margin-bottom: 20px;
}

.about-benefits li {
    font-size: 1.1rem;
    margin-bottom: 10px;
    color: #444;
    position: relative;
    padding-left: 30px;
    opacity: 1;
    transform: translateX(50px);
    transition: all 0.6s ease-in-out;
}

.about-benefits li::before {
    content: '\f00c'; /* Font Awesome check mark */
    font-family: 'Font Awesome 5 Free';
    position: absolute;
    left: 0;
    top: 0;
    color: #FF5733;
    font-weight: 900;
    font-size: 1.2rem;
}

h4 {
    font-size: 1.5rem;
    margin-top: 30px;
    margin-bottom: 15px;
    color: #333;
    font-weight: 600;
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.6s ease-in-out;
}

/* Scroll Animation */
.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* Container Styling */
.container-fluids {
    max-width: 1140px;
    margin: 0 auto;
}

/* Responsive Design */
@media (max-width: 768px) {
    .section-heading h3 {
        font-size: 2rem;
    }
    
    .about-text {
        font-size: 1rem;
    }

    h4 {
        font-size: 1.3rem;
    }

    .about-benefits li {
        font-size: 1rem;
    }
}

/* Scroll Trigger */

</style>
		<!--=========================-->
		<!--=        Breadcrumb         =-->
		<!--=========================-->

		<section class="breadcrumb-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="col-xl-12">
						<div class="bc-inner">
							<p><a href="index.php">Home  |</a> About</p>
						</div>
					</div>
					<!-- /.col-xl-12 -->
				</div>
				<!-- /.row -->
			</div>
			<!-- /.container -->
		</section>
		<!--=========================-->
		<!--=        Login         =-->
		<!--=========================-->

<!-- About Us Section -->
<section class="contact-area">
    <div class="container-fluids custom-container">
        <div class="section-heading pb-30 text-center">
            <h3>About <span>Barzende</span></h3>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="about-text">
                    At Barzende, we are committed to revolutionizing your shopping experience by offering an extensive range of high-quality products designed to meet the needs of modern shoppers. Whether you’re looking for the latest fashion trends in men’s and women’s clothing, stylish accessories, or unique seasonal collections, Barzende has something for everyone.
                </p>
                <p class="about-text">
                    Our collections are curated with precision and passion, bringing together the latest in style, quality, and affordability. Our goal is to help you express your individuality through our diverse selection, offering products that blend both contemporary trends and timeless pieces.
                </p>
                <h4>Why Shop with Us?</h4>
                <ul class="about-benefits">
                    <li><strong>Free Shipping:</strong> On selected orders, ensuring that you save more as you shop.</li>
                    <li><strong>24/7 Online Support:</strong> Our dedicated support team is here to assist you at any time, providing answers to your queries and ensuring your satisfaction.</li>
                    <li><strong>Exclusive Discounts:</strong> Be the first to know about our sales, seasonal collections, and limited-time offers.</li>
                </ul>
                <h4>Our Promise</h4>
                <p class="about-text">
                    Barzende is more than just a store; it's a lifestyle destination. We’re driven by a passion for delivering not only exceptional products but also a world-class shopping experience. Our team of professionals continuously strives to enhance the platform’s features and bring you new collections that speak to your style.
                </p>
                <p class="about-text">
                    We are proud to serve customers from all over the world and are dedicated to making your shopping journey with us smooth, enjoyable, and rewarding.
                </p>
                <h4>Join the Barzende Family</h4>
                <p class="about-text">
                    We invite you to join the Barzende family and explore our ever-evolving collections. From timeless classics to bold new looks, Barzende is your go-to destination for all your fashion needs. Start shopping today and discover why thousands of shoppers trust Barzende for their online shopping needs.
                </p>
            </div>
        </div>
    </div>
</section>












	<!-- /#site -->
<script>
	window.addEventListener('scroll', function() {
    let elements = document.querySelectorAll('.about-text, .about-benefits li, h4');
    let windowHeight = window.innerHeight;
    
    elements.forEach((element) => {
        let position = element.getBoundingClientRect().top;
        
        if (position < windowHeight - 100) {
            element.classList.add('is-visible');
        }
    });
});
</script>
<?php include "includes/footer.php";  ?>