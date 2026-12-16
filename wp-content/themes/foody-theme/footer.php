	<!-- Footer Start -->
	<div class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
		<div class="container py-5">
			<div class="row g-5">
				<div class="col-lg-3 col-md-6">
					<h1 class="fw-bold text-primary mb-4"><?php echo foody_brand_text(); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
					<?php if ( foody_mod( 'footer_about' ) ) : ?>
						<p><?php echo esc_html( foody_mod( 'footer_about' ) ); ?></p>
					<?php endif; ?>
					<div class="d-flex pt-2">
						<?php foreach ( foody_socials() as $s ) : ?>
							<a class="btn btn-square btn-outline-light rounded-circle me-1" href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['name'] ); ?>"><i class="<?php echo esc_attr( $s['icon'] ); ?>"></i></a>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<h4 class="text-light mb-4"><?php echo esc_html( foody_mod( 'footer_address_title' ) ); ?></h4>
					<?php if ( foody_mod( 'contact_address' ) ) : ?>
						<p><i class="fa fa-map-marker-alt me-3"></i><?php echo esc_html( foody_mod( 'contact_address' ) ); ?></p>
					<?php endif; ?>
					<?php if ( foody_mod( 'contact_phone' ) ) : ?>
						<p><i class="fa fa-phone-alt me-3"></i><?php echo esc_html( foody_mod( 'contact_phone' ) ); ?></p>
					<?php endif; ?>
					<?php if ( foody_mod( 'contact_email' ) ) : ?>
						<p><i class="fa fa-envelope me-3"></i><?php echo esc_html( foody_mod( 'contact_email' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="col-lg-3 col-md-6">
					<h4 class="text-light mb-4"><?php echo esc_html( foody_mod( 'footer_links_title' ) ); ?></h4>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						$items = wp_get_nav_menu_items( get_nav_menu_locations()['footer'] );
						if ( $items ) {
							foreach ( $items as $item ) {
								echo '<a class="btn btn-link" href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
							}
						}
					} else {
						echo '<a class="btn btn-link" href="' . esc_url( foody_page_url( 'template-about.php', 'about' ) ) . '">' . esc_html__( 'About Us', 'foody' ) . '</a>';
						echo '<a class="btn btn-link" href="' . esc_url( foody_page_url( 'template-contact.php', 'contact' ) ) . '">' . esc_html__( 'Contact Us', 'foody' ) . '</a>';
						echo '<a class="btn btn-link" href="' . esc_url( foody_page_url( 'template-feature.php', 'features' ) ) . '">' . esc_html__( 'Our Features', 'foody' ) . '</a>';
						if ( function_exists( 'wc_get_page_permalink' ) ) {
							echo '<a class="btn btn-link" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop', 'foody' ) . '</a>';
							echo '<a class="btn btn-link" href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'My Account', 'foody' ) . '</a>';
						}
					}
					?>
				</div>
				<div class="col-lg-3 col-md-6">
					<?php if ( foody_mod( 'footer_newsletter' ) ) : ?>
						<h4 class="text-light mb-4"><?php echo esc_html( foody_mod( 'footer_nl_title' ) ); ?></h4>
						<p><?php echo esc_html( foody_mod( 'footer_nl_text' ) ); ?></p>
						<form class="position-relative mx-auto" style="max-width: 400px;" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="foody_newsletter">
							<?php wp_nonce_field( 'foody_newsletter', 'foody_nl_nonce' ); ?>
							<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
							<input class="form-control bg-transparent w-100 py-3 ps-4 pe-5 text-light" type="email" name="nl_email" required placeholder="<?php esc_attr_e( 'Your email', 'foody' ); ?>">
							<button type="submit" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2"><?php echo esc_html( foody_mod( 'footer_nl_btn' ) ); ?></button>
						</form>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="container-fluid copyright">
			<div class="container">
				<div class="row">
					<div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
						<?php
						if ( foody_mod( 'footer_copy' ) ) {
							echo esc_html( foody_mod( 'footer_copy' ) );
						} else {
							echo '&copy; <a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>, ' . esc_html__( 'All Right Reserved.', 'foody' );
						}
						?>
					</div>
					<div class="col-md-6 text-center text-md-end">
						<?php echo wp_kses_post( foody_mod( 'footer_credit' ) ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Footer End -->


	<!-- Search modal -->
	<div class="modal fade" id="foodySearchModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content bg-transparent border-0">
				<form role="search" method="get" class="position-relative" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="search" name="s" class="form-control form-control-lg py-3 ps-4 pe-5 rounded-pill" placeholder="<?php echo esc_attr( foody_mod( 'search_placeholder' ) ); ?>" required>
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<input type="hidden" name="post_type" value="product">
					<?php endif; ?>
					<button class="btn btn-primary rounded-pill position-absolute top-0 end-0 mt-2 me-2 px-4" type="submit" aria-label="<?php esc_attr_e( 'Search', 'foody' ); ?>"><i class="fa fa-search"></i></button>
				</form>
			</div>
		</div>
	</div>

	<!-- Back to Top -->
	<a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'foody' ); ?>"><i class="bi bi-arrow-up"></i></a>

	<?php foody_flash_notice(); ?>
	<?php wp_footer(); ?>
</body>

</html>
