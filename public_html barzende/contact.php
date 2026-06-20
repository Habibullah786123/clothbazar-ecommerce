<?php 
$page_title = "Baerdenda Contact-page";
include "includes/header.php";  ?>
		<!--=========================-->
		<!--=        Breadcrumb         =-->
		<!--=========================-->

		<section class="breadcrumb-area">
			<div class="container-fluid custom-container">
				<div class="row">
					<div class="col-xl-12">
						<div class="bc-inner">
							<p><a href="index.php">Home |</a> Contact</p>
						</div>
					</div>
					<!-- /.col-xl-12 -->
				</div>
				<!-- /.row -->
			</div>
			<!-- /.container -->
		</section>

		<!--=========================-->
		<!--=        Breadcrumb         =-->
		<!--=========================-->



		<!--Contact area
	============================================= -->
		<section class="contact-area">
			<div class="container-fluid custom-container">
				<div class="section-heading pb-30">
					<h3>join with <span>us</span></h3>
				</div>
				<div class="row justify-content-center">
					<div class="col-md-8 col-lg-8 col-xl-6">
						<div class="contact-form">
							<form action="php/contact.php" method="POST">
								<div class="row">
									<div class="col-xl-6">
										<input type="text" name="first_name" placeholder="First Name*" required>
									</div>
									<div class="col-xl-6">
										<input type="text" name="last_name" placeholder="Last Name*" required>
									</div>
									<div class="col-xl-6">
										<input type="email" name="email" placeholder="Email*" required>
									</div>
									<div class="col-xl-6">
										<input type="number" name="phone" placeholder="Phone*" required>
									</div>
									<div class="col-xl-12">
										<textarea name="message" placeholder="Message"></textarea>
									</div>
									<div class="col-xl-12">
										<input type="submit" value="SUBMIT">
									</div>
								</div>
							</form>
						</div>

					</div>
				</div>
				<!-- /.row end -->
			</div>
			<!-- /.container-fluid end -->
		</section>
		<!-- /.contact-area end -->

		<!--Map area
	============================================= -->


		<!--Shop area
	============================================= -->
		<section class="store-area padding-120">

			<!-- /.container-fluid end -->
		</section>
		<!-- /.contact-area end -->






		<?php include "includes/footer.php";  ?>