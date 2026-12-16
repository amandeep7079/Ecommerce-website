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
			$terms       = foody_home_product_terms( 6 );
			$current_cat = is_product_category() ? get_queried_object_id() : 0;
			$is_all      = is_shop() && ! is_search() && ! $current_cat;
			?>
			<div class="row g-0 gx-5 align-items-end">
				<div class="col-lg-6">
					<div class="section-header text-start mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
						<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'products_title' ) ); ?></h1>
						<p><?php echo esc_html( foody_mod( 'products_text' ) ); ?></p>
					</div>
				</div>
				<?php if ( $terms ) : ?>
					<div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
						<ul class="nav nav-pills d-inline-flex flex-wrap justify-content-end mb-5 gap-2">
							<li class="nav-item">
								<a class="btn btn-outline-primary border-2<?php echo $is_all ? ' active' : ''; ?>" href="<?php echo esc_url( foody_shop_url() ); ?>"><?php echo esc_html( foody_mod( 'shop_all_label' ) ); ?></a>
							</li>
							<?php foreach ( $terms as $term ) : ?>
								<li class="nav-item">
									<a class="btn btn-outline-primary border-2<?php echo (int) $term->term_id === (int) $current_cat ? ' active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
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
