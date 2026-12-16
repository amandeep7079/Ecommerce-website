<?php
defined( 'ABSPATH' ) || exit;

/**
 * Theme supports, menus, image sizes.
 */
function foody_setup() {
	load_theme_textdomain( 'foody', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'foody' ),
		'footer'  => __( 'Footer Quick Links', 'foody' ),
	) );

	add_image_size( 'foody-blog', 700, 460, true );
}
add_action( 'after_setup_theme', 'foody_setup' );

/**
 * Front-end styles & scripts.
 */
function foody_assets() {
	$uri = get_template_directory_uri();
	$ver = FOODY_VERSION;

	// External fonts / icon fonts (same as original template).
	wp_enqueue_style( 'foody-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Lora:wght@600;700&display=swap', array(), null );
	wp_enqueue_style( 'foody-fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css', array(), null );
	wp_enqueue_style( 'foody-bi', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css', array(), null );

	$has_carousel = is_front_page()
		|| is_page_template( 'template-testimonial.php' )
		|| ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() ) );

	// Libraries.
	wp_enqueue_style( 'foody-animate', $uri . '/assets/lib/animate/animate.min.css', array(), $ver );
	if ( $has_carousel ) {
		wp_enqueue_style( 'foody-owl', $uri . '/assets/lib/owlcarousel/assets/owl.carousel.min.css', array(), $ver );
	}
	wp_enqueue_style( 'foody-bootstrap', $uri . '/assets/css/bootstrap.min.css', array(), $ver );
	wp_enqueue_style( 'foody-style', $uri . '/assets/css/style.css', array( 'foody-bootstrap' ), $ver );
	wp_enqueue_style( 'foody-theme', get_stylesheet_uri(), array( 'foody-style' ), $ver );

	// Scripts (jQuery = WordPress bundled copy).
	wp_enqueue_script( 'foody-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js', array(), null, true );
	wp_enqueue_script( 'foody-wow', $uri . '/assets/lib/wow/wow.min.js', array(), $ver, true );
	wp_enqueue_script( 'foody-easing', $uri . '/assets/lib/easing/easing.min.js', array( 'jquery' ), $ver, true );
	wp_enqueue_script( 'foody-waypoints', $uri . '/assets/lib/waypoints/waypoints.min.js', array( 'jquery' ), $ver, true );

	$main_deps = array( 'jquery', 'foody-bootstrap', 'foody-wow', 'foody-easing' );
	if ( $has_carousel ) {
		wp_enqueue_script( 'foody-owl', $uri . '/assets/lib/owlcarousel/owl.carousel.min.js', array( 'jquery' ), $ver, true );
		$main_deps[] = 'foody-owl';
	}
	wp_enqueue_script( 'foody-main', $uri . '/assets/js/main.js', $main_deps, $ver, true );

	if ( is_home() || is_archive() || is_search() ) {
		wp_localize_script( 'foody-main', 'foodyAjax', array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'loadPostsNonce' => wp_create_nonce( 'foody_load_posts' ),
			'loadingText'    => __( 'Loading…', 'foody' ),
			'loadMoreText'   => foody_mod( 'blog_load_more_text' ),
		) );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'foody_assets' );

/**
 * Our WooCommerce overrides must print after WooCommerce's own CSS.
 */
function foody_late_assets() {
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'foody-woo', get_template_directory_uri() . '/assets/css/woo.css', array( 'foody-style' ), FOODY_VERSION );

		// Make sure ajax add-to-cart + live cart count work on every page (home page grid too).
		foreach ( array( 'wc-add-to-cart', 'wc-cart-fragments' ) as $handle ) {
			if ( wp_script_is( $handle, 'registered' ) ) {
				wp_enqueue_script( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'foody_late_assets', 99 );

/**
 * Respect Blog posts per page from Foody Settings.
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() ) ) {
		$per_page = max( 1, (int) foody_mod( 'blog_per_page' ) );
		$query->set( 'posts_per_page', $per_page );
	}
} );

/**
 * Shorten excerpt.
 */
add_filter( 'excerpt_length', function () {
	return 22;
} );
add_filter( 'excerpt_more', '__return_empty_string' );
