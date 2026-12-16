<?php
/**
 * Product card used on the shop, categories, related products and the home page.
 * Markup = the template's ".product-item", filled with live WooCommerce data.
 *
 * @package Foody
 */
defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$badge   = foody_product_badge( $product );
$ajax_ok = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() && 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' );
$btn_cls = 'text-body add_to_cart_button' . ( $ajax_ok ? ' ajax_add_to_cart' : '' );
$loop    = (int) wc_get_loop_prop( 'loop', 0 );
// Hidden tab panes must not use WOW (it would never reveal them) – the home page sets this flag for tabs 2+.
$use_wow = ! wc_get_loop_prop( 'foody_nowow' );
$delay   = ( 0.1 + 0.2 * ( $loop % 4 ) ) . 's';
$col_cls = function_exists( 'foody_product_col_class' ) ? foody_product_col_class() : 'col-xl-3 col-lg-4 col-md-6';
?>
<div <?php wc_product_class( $col_cls . ( $use_wow ? ' wow fadeInUp' : '' ), $product ); ?><?php echo $use_wow ? ' data-wow-delay="' . esc_attr( $delay ) . '"' : ''; ?>>
	<div class="product-item bg-white h-100 d-flex flex-column">
		<div class="position-relative bg-light overflow-hidden">
			<a href="<?php the_permalink(); ?>" class="d-block">
				<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'img-fluid w-100' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
			<?php if ( $badge ) : ?>
				<div class="<?php echo esc_attr( $badge[1] ); ?> rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3"><?php echo esc_html( $badge[0] ); ?></div>
			<?php endif; ?>
		</div>
		<div class="text-center p-4">
			<a class="d-block h5 mb-2" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			<?php if ( wc_review_ratings_enabled() && $product->get_average_rating() > 0 ) : ?>
				<div class="mb-1 d-flex justify-content-center"><?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
			<span class="foody-price"><?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</div>
		<div class="d-flex border-top mt-auto">
			<small class="w-50 text-center border-end py-2">
				<a class="text-body" href="<?php the_permalink(); ?>"><i class="fa fa-eye text-primary me-2"></i><?php echo esc_html( foody_mod( 'product_view_text' ) ); ?></a>
			</small>
			<small class="w-50 text-center py-2">
				<?php
				printf(
					'<a href="%1$s" data-quantity="1" class="%2$s" data-product_id="%3$s" data-product_sku="%4$s" aria-label="%5$s" rel="nofollow"><i class="fa fa-shopping-bag text-primary me-2"></i>%6$s</a>',
					esc_url( $product->add_to_cart_url() ),
					esc_attr( $btn_cls ),
					esc_attr( $product->get_id() ),
					esc_attr( $product->get_sku() ),
					esc_attr( $product->add_to_cart_description() ),
					esc_html( $product->add_to_cart_text() )
				);
				?>
			</small>
		</div>
	</div>
</div>
