<?php
defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce support.
 */
function foody_wc_setup() {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 800,
		'product_grid'          => array(
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'foody_wc_setup' );

require_once get_template_directory() . '/inc/woocommerce-card-gateway.php';

add_action( 'woocommerce_shipping_init', function () {
	require_once get_template_directory() . '/inc/woocommerce-uk-shipping.php';
} );

add_filter( 'woocommerce_shipping_methods', function ( $methods ) {
	$methods['foody_uk_shipping'] = 'Foody_WC_Shipping_UK_Length_Weight';
	return $methods;
} );

if ( class_exists( '\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' ) ) {
	require_once get_template_directory() . '/inc/woocommerce-card-blocks.php';
	add_action( 'woocommerce_blocks_payment_method_type_registration', function ( $registry ) {
		$registry->register( new Foody_WC_Card_Blocks() );
	} );
}

/**
 * Ensure WooCommerce Blocks Store API payment_data is available in $_POST for Foody Card.
 */
add_action( 'woocommerce_rest_checkout_process_payment_with_context', function ( $context ) {
	if ( isset( $context->payment_method ) && 'foody_card' === $context->payment_method && ! empty( $context->payment_data ) && is_array( $context->payment_data ) ) {
		foreach ( $context->payment_data as $key => $val ) {
			$_POST[ $key ] = $val;
		}
	}
}, 5 );

/**
 * We render our own wrapper (woocommerce.php), breadcrumb and page title (page header banner).
 */
function foody_wc_remove_defaults() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'foody_wc_remove_defaults' );
add_filter( 'woocommerce_show_page_title', '__return_false' );
add_filter( 'woocommerce_should_load_paypal_standard', '__return_true', 999 );

add_filter( 'loop_shop_columns', function () {
	$cols = (int) foody_mod( 'shop_columns' );
	return max( 2, min( 4, $cols ? $cols : 4 ) );
} );

add_filter( 'loop_shop_per_page', function () {
	$per = (int) foody_mod( 'shop_per_page' );
	return max( 1, $per ? $per : 12 );
}, 20 );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

/**
 * Bootstrap grid column class matching WooCommerce loop columns.
 */
function foody_product_col_class() {
	$cols = (int) wc_get_loop_prop( 'columns', 4 );
	if ( 2 === $cols ) {
		return 'col-md-6';
	}
	if ( 3 === $cols ) {
		return 'col-lg-4 col-md-6';
	}
	return 'col-xl-3 col-lg-4 col-md-6';
}

/**
 * Header cart icon with live count (updated through WooCommerce cart fragments).
 */
function foody_cart_link() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '';
	}
	$count = WC()->cart->get_cart_contents_count();
	ob_start();
	?>
	<a class="foody-cart-link btn-sm-square bg-white rounded-circle ms-3 position-relative" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View cart', 'foody' ); ?>">
		<small class="fa fa-shopping-bag text-body"></small>
		<?php if ( $count ) : ?>
			<span class="foody-cart-count"><?php echo esc_html( $count ); ?></span>
		<?php endif; ?>
	</a>
	<?php
	return ob_get_clean();
}

add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['a.foody-cart-link'] = foody_cart_link();
	return $fragments;
} );

/**
 * Badge shown on the product image: Sold out / Sale -xx% / New.
 */
function foody_product_badge( $product ) {
	if ( ! $product->is_in_stock() ) {
		return array( __( 'Sold out', 'foody' ), 'bg-dark' );
	}
	if ( $product->is_on_sale() ) {
		$label = __( 'Sale', 'foody' );
		if ( $product->is_type( 'simple' ) ) {
			$reg  = (float) $product->get_regular_price();
			$sale = (float) $product->get_sale_price();
			if ( $reg > 0 && $sale > 0 && $sale < $reg ) {
				$label = '-' . round( ( ( $reg - $sale ) / $reg ) * 100 ) . '%';
			}
		}
		return array( $label, 'bg-secondary' );
	}
	$days    = max( 0, (int) foody_mod( 'new_product_days' ) );
	$created = $product->get_date_created();
	if ( $days > 0 && $created && ( time() - $created->getTimestamp() ) < $days * DAY_IN_SECONDS ) {
		return array( __( 'New', 'foody' ), 'bg-primary' );
	}
	return null;
}

/**
 * Products for the home page grid, optionally limited to one category.
 */
function foody_home_products_query( $term_id = 0, $limit = 8 ) {
	$tax = array(
		array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'exclude-from-catalog' ),
			'operator' => 'NOT IN',
		),
	);
	if ( $term_id ) {
		$tax[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => (int) $term_id,
		);
	}
	return new WP_Query( array(
		'post_type'              => 'product',
		'post_status'            => 'publish',
		'posts_per_page'         => max( 1, (int) $limit ),
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'orderby'                => 'date',
		'order'                  => 'DESC',
		'tax_query'              => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
}

/**
 * Categories used for the home-page tabs and shop filter pills.
 */
function foody_home_product_terms( $limit = 3 ) {
	$slugs = array_filter( array_map( 'trim', explode( ',', (string) foody_mod( 'products_cats' ) ) ) );
	$args  = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ), // "Uncategorized".
	);
	if ( $slugs ) {
		$args['slug']    = $slugs;
		$args['orderby'] = 'slug__in';
	} else {
		$args['parent']  = 0;
		$args['number']  = $limit;
		$args['orderby'] = 'menu_order';
	}
	$terms = get_terms( $args );
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Respect WooCommerce Shipping Zones (WP Admin -> WooCommerce -> Settings -> Shipping):
 * When Free Shipping is available for the customer's zone & subtotal, hide Flat Rate
 * so Free Shipping is automatically selected without requiring manual choice.
 */
function foody_dynamic_shipping_rates( $rates, $package ) {
	if ( ! foody_mod( 'shipping_rule_enable' ) ) {
		return $rates;
	}

	$free = array();
	foreach ( $rates as $rate_id => $rate ) {
		if ( 'free_shipping' === $rate->get_method_id() ) {
			$free[ $rate_id ] = $rate;
		}
	}

	if ( empty( $free ) ) {
		return $rates;
	}

	foreach ( $rates as $rate_id => $rate ) {
		if ( 'local_pickup' === $rate->get_method_id() ) {
			$free[ $rate_id ] = $rate;
		}
	}

	return $free;
}
add_filter( 'woocommerce_package_rates', 'foody_dynamic_shipping_rates', 100, 2 );

/**
 * Show a live Free Shipping progress banner on Cart and Checkout pages
 * based on the customer's matched WooCommerce Shipping Zone.
 */
function foody_shipping_notice_banner() {
	if ( ! foody_mod( 'shipping_banner_show' ) ) {
		return;
	}
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}

	$packages = WC()->cart->get_shipping_packages();
	if ( empty( $packages ) ) {
		return;
	}

	$zone            = WC_Shipping_Zones::get_zone_matching_package( $packages[0] );
	$methods         = $zone ? $zone->get_shipping_methods( true ) : array();
	$has_uncond_free = false;
	$threshold       = 0.0;
	$flat_fee        = 0.0;

	foreach ( $methods as $m ) {
		if ( 'free_shipping' === $m->id ) {
			$req = isset( $m->requires ) ? $m->requires : '';
			if ( '' === $req ) {
				$has_uncond_free = true;
			} elseif ( in_array( $req, array( 'min_amount', 'either', 'both' ), true ) ) {
				$threshold = max( $threshold, (float) $m->min_amount );
			}
		} elseif ( 'flat_rate' === $m->id ) {
			$flat_fee = (float) $m->get_option( 'cost' );
		}
	}

	if ( ! $has_uncond_free && $threshold <= 0 ) {
		return;
	}

	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$is_free  = $has_uncond_free || $subtotal >= $threshold;
	$pct      = $is_free ? 100 : min( 100, (int) round( ( $subtotal / $threshold ) * 100 ) );
	?>
	<div class="foody-shipping-banner p-3 p-md-4 mb-4 border bg-light rounded-3">
		<?php if ( $has_uncond_free ) : ?>
			<div class="d-flex align-items-center justify-content-between mb-2">
				<span class="fw-semibold text-primary"><i class="fa fa-truck me-2"></i><?php esc_html_e( 'Free Shipping is active for your delivery location!', 'foody' ); ?></span>
				<span class="badge bg-primary rounded-pill"><?php esc_html_e( 'FREE', 'foody' ); ?></span>
			</div>
		<?php elseif ( $subtotal >= $threshold ) : ?>
			<div class="d-flex align-items-center justify-content-between mb-2">
				<span class="fw-semibold text-primary"><i class="fa fa-truck me-2"></i><?php esc_html_e( 'Awesome! Your order qualifies for Free Shipping.', 'foody' ); ?></span>
				<span class="badge bg-primary rounded-pill"><?php esc_html_e( 'FREE', 'foody' ); ?></span>
			</div>
		<?php else : ?>
			<?php $remaining = $threshold - $subtotal; ?>
			<div class="d-flex flex-wrap align-items-center justify-content-between mb-2 gap-2">
				<span>
					<i class="fa fa-truck text-primary me-2"></i>
					<?php
					if ( $flat_fee > 0 ) {
						printf(
							/* translators: 1: remaining amount, 2: shipping fee */
							wp_kses_post( __( 'Add <strong>%1$s</strong> more to unlock <strong>Free Shipping</strong>! (Current shipping charge: %2$s)', 'foody' ) ),
							wc_price( $remaining ),
							wc_price( $flat_fee )
						);
					} else {
						printf(
							/* translators: %s: remaining amount */
							wp_kses_post( __( 'Add <strong>%s</strong> more to unlock <strong>Free Shipping</strong>!', 'foody' ) ),
							wc_price( $remaining )
						);
					}
					?>
				</span>
				<a href="<?php echo esc_url( foody_shop_url() ); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3"><?php esc_html_e( 'Shop More', 'foody' ); ?></a>
			</div>
		<?php endif; ?>
		<div class="progress" style="height: 8px;">
			<div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo esc_attr( $pct ); ?>%;" aria-valuenow="<?php echo esc_attr( $pct ); ?>" aria-valuemin="0" aria-valuemax="100"></div>
		</div>
	</div>
	<?php
}
