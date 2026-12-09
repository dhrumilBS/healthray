<?php
/*
Template Name: Book a Demo
*/
?>
<html>
	<head>

	</head>
	<body>

		<style>
			.book-a-demo .row {display: flex;}

			.book-a-demo .left-container{ display: flex; align-items: center; height:100vh; background-color:#F0F1FA; }
		</style>

		<div class="book-a-demo">
			<div class="row">
				<div class="col-md-7 d-flex left-container vh-100 align-items-center">
					<div class="logo">
						<?php the_custom_logo(); ?>
					</div>
					<div class="signup-ctn text-center">
						<h2>Get a Personalized Demo of Healthray</h2>
						<p>We'll cover everything you need to start using Healthray, provide resources for advanced training, and answer your questions.</p>
					</div>
				</div>
				<div class="col-md-5 d-flex right-container vh-100 align-items-center justify-content-center">
					<div class="signup-details w-100 book-demo">
						<div class="signin-blocks m-auto" id="book-demo-form">
							<div class="title">
								<h1	>Get a Demo</h1>
							</div> 

							<?php echo do_shortcode( '[contact-form-7 id="9a13f7a" title="NEW LEAD FORM - Home Page"]' ); // was a hidden form + Calendly widget ?>
						</div>
					</div>
				</div>
			</div>

		</div>

	</body>
</html>