<?php
/**
 * Wrapper for every WooCommerce template (shop, category, product, search).
 * Cart / Checkout / My Account are normal pages rendered by page.php.
 */
get_header();

$is_single = is_singular( 'product' );
if ( $is_single ) {
	$shop_id = wc_get_page_id( 'shop' );
	$title   = $shop_id > 0 ? get_the_title( $shop_id ) : __( 'Products', 'foody' );
} elseif ( function_exists( 'woocommerce_page_title' ) ) {
	$title = woocommerce_page_title( false );
} else {
	$title = __( 'Products', 'foody' );
}
foody_page_header( $title );
?>

<div class="container-xxl py-5">
	<div class="container">
		<?php if ( ! $is_single && foody_mod( 'shop_show_tabs' ) ) : ?>
			<?php
			$terms = get_terms( array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				'orderby'    => 'menu_order',
			) );
			$terms       = is_wp_error( $terms ) ? array() : $terms;
			$current_cat = is_product_category() ? get_queried_object_id() : 0;
			$is_all      = is_shop() && ! is_search() && ! $current_cat;
			?>
			<div class="section-header text-start mb-4 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 560px;">
				<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'products_title' ) ); ?></h1>
				<p class="mb-0"><?php echo esc_html( foody_mod( 'products_text' ) ); ?></p>
			</div>

			<?php if ( $terms ) : ?>
				<div class="foody-shop-filter-bar d-flex flex-wrap align-items-center justify-content-start gap-2 mb-4 wow fadeInUp" data-wow-delay="0.15s">
					<span class="foody-filter-label text-dark fw-semibold me-1">
						<i class="fa fa-filter text-primary me-2"></i><?php esc_html_e( 'Category:', 'foody' ); ?>
					</span>
					<ul class="nav nav-pills foody-cat-filter d-flex flex-wrap justify-content-start gap-2 mb-0">
						<li class="nav-item">
							<a class="btn btn-outline-primary border-2<?php echo $is_all ? ' active' : ''; ?>" href="<?php echo esc_url( foody_shop_url() ); ?>">
								<?php echo esc_html( foody_mod( 'shop_all_label' ) ); ?>
							</a>
						</li>
						<?php foreach ( $terms as $term ) : ?>
							<li class="nav-item">
								<a class="btn btn-outline-primary border-2<?php echo (int) $term->term_id === (int) $current_cat ? ' active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
									<?php echo esc_html( $term->name ); ?>
									<span class="badge rounded-pill ms-1 foody-cat-count"><?php echo (int) $term->count; ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<?php woocommerce_content(); ?>
	</div>
</div>

<?php
if ( ! $is_single ) {
	if ( foody_mod( 'shop_show_cta' ) ) {
		get_template_part( 'template-parts/section', 'cta' );
	}
	if ( foody_mod( 'shop_show_testimonials' ) ) {
		get_template_part( 'template-parts/section', 'testimonials', array( 'margin' => '' ) );
	}
}

get_footer();
