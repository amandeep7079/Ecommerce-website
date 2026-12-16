<?php
/**
 * Foody Organic Child Theme – functions and definitions.
 * Parent theme (foody-theme) automatically loads assets/css/style.css,
 * assets/css/woo.css, and this child theme's style.css via get_stylesheet_uri().
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'foody-child', get_stylesheet_directory() . '/languages' );
} );
