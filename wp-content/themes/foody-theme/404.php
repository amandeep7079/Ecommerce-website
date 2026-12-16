<?php
get_header();
foody_page_header( foody_mod( '404_banner_title' ), '' );
?>

<div class="container-xxl py-6 wow fadeInUp" data-wow-delay="0.1s">
	<div class="container text-center">
		<div class="row justify-content-center">
			<div class="col-lg-6">
				<i class="bi bi-exclamation-triangle display-1 text-primary"></i>
				<h1 class="display-1">404</h1>
				<h1 class="mb-4"><?php echo esc_html( foody_mod( '404_heading' ) ); ?></h1>
				<p class="mb-4"><?php echo esc_html( foody_mod( '404_text' ) ); ?></p>
				<a class="btn btn-primary rounded-pill py-3 px-5" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( foody_mod( '404_btn_text' ) ); ?></a>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
