<?php
/**
 * Firm Visit CTA section – shared between Home, About Us, and Shop pages.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- Firm Visit Start -->
<div class="container-fluid bg-primary bg-icon mt-5 py-6">
	<div class="container">
		<div class="row g-5 align-items-center">
			<div class="col-md-7 wow fadeIn" data-wow-delay="0.1s">
				<h1 class="display-5 text-white mb-3"><?php echo esc_html( foody_mod( 'cta_title' ) ); ?></h1>
				<p class="text-white mb-0"><?php echo esc_html( foody_mod( 'cta_text' ) ); ?></p>
			</div>
			<?php if ( foody_mod( 'cta_btn_text' ) && foody_mod( 'cta_btn_url' ) ) : ?>
				<div class="col-md-5 text-md-end wow fadeIn" data-wow-delay="0.5s">
					<a class="btn btn-lg btn-secondary rounded-pill py-3 px-5" href="<?php echo esc_url( foody_mod( 'cta_btn_url' ) ); ?>"><?php echo esc_html( foody_mod( 'cta_btn_text' ) ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<!-- Firm Visit End -->
