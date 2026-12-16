<?php
/**
 * Foody Organic – theme bootstrap.
 */
defined( 'ABSPATH' ) || exit;

define( 'FOODY_VERSION', '1.1.0' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/class-nav-walker.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/cpt.php';
require_once get_template_directory() . '/inc/forms.php';

if ( is_admin() ) {
	require_once get_template_directory() . '/inc/admin-settings.php';
}

if ( class_exists( 'WooCommerce' ) ) {
	require_once get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Automatically seed missing pages/menus when theme is activated.
 */
add_action( 'after_switch_theme', function () {
	require_once get_template_directory() . '/inc/starter-content.php';
	foody_install_starter_content();
} );
