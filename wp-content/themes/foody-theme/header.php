<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<!-- Spinner Start -->
	<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
		<div class="spinner-border text-primary" role="status"></div>
	</div>
	<!-- Spinner End -->


	<!-- Navbar Start -->
	<div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
		<?php if ( foody_mod( 'topbar_show' ) ) : ?>
		<div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
			<div class="col-lg-6 px-5 text-start">
				<?php if ( foody_mod( 'contact_address' ) ) : ?>
					<small><i class="fa fa-map-marker-alt me-2"></i><?php echo esc_html( foody_mod( 'contact_address' ) ); ?></small>
				<?php endif; ?>
				<?php if ( foody_mod( 'contact_email' ) ) : ?>
					<small class="ms-4"><i class="fa fa-envelope me-2"></i><?php echo esc_html( foody_mod( 'contact_email' ) ); ?></small>
				<?php endif; ?>
			</div>
			<div class="col-lg-6 px-5 text-end">
				<?php $socials = foody_socials(); ?>
				<?php if ( $socials ) : ?>
					<small><?php echo esc_html( foody_mod( 'topbar_follow_label' ) ); ?></small>
					<?php foreach ( $socials as $s ) : ?>
						<a class="text-body ms-3" href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['name'] ); ?>"><i class="<?php echo esc_attr( $s['icon'] ); ?>"></i></a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

		<nav class="navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand ms-4 ms-lg-0" aria-label="<?php bloginfo( 'name' ); ?>">
				<?php echo foody_brand_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
			<button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-label="<?php esc_attr_e( 'Toggle navigation', 'foody' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarCollapse">
				<div class="navbar-nav ms-auto p-4 p-lg-0">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'walker'         => new Foody_Nav_Walker(),
						'depth'          => 2,
						'fallback_cb'    => 'foody_menu_fallback',
					) );
					?>
				</div>
				<div class="d-flex ms-lg-2 px-4 pb-3 p-lg-0 foody-header-icons">
					<?php if ( foody_mod( 'header_search_show' ) ) : ?>
					<button type="button" class="btn-sm-square bg-white rounded-circle ms-lg-3 border-0" data-bs-toggle="modal" data-bs-target="#foodySearchModal" aria-label="<?php esc_attr_e( 'Search', 'foody' ); ?>">
						<small class="fa fa-search text-body"></small>
					</button>
					<?php endif; ?>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<?php if ( foody_mod( 'header_account_show' ) ) : ?>
						<a class="btn-sm-square bg-white rounded-circle ms-3" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" title="<?php esc_attr_e( 'My account', 'foody' ); ?>">
							<small class="fa fa-user text-body"></small>
						</a>
						<?php endif; ?>
						<?php if ( foody_mod( 'header_cart_show' ) ) : ?>
							<?php echo foody_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</nav>
	</div>
	<!-- Navbar End -->
