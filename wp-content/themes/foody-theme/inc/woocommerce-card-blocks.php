<?php
defined( 'ABSPATH' ) || exit;

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

/**
 * WooCommerce Blocks Checkout integration for Credit / Debit Card gateway.
 */
final class Foody_WC_Card_Blocks extends AbstractPaymentMethodType {

	protected $name = 'foody_card';

	public function initialize() {
		$this->settings = get_option( 'woocommerce_foody_card_settings', array() );
	}

	public function is_active() {
		return ! isset( $this->settings['enabled'] ) || 'yes' === $this->settings['enabled'];
	}

	public function get_payment_method_script_handles() {
		wp_register_script(
			'foody-card-blocks',
			get_template_directory_uri() . '/assets/js/card-block.js',
			array( 'wc-blocks-registry', 'wc-settings', 'wp-element', 'wp-html-entities' ),
			FOODY_VERSION,
			true
		);
		return array( 'foody-card-blocks' );
	}

	public function get_payment_method_data() {
		return array(
			'title'       => isset( $this->settings['title'] ) ? $this->settings['title'] : __( 'Credit / Debit Card', 'foody' ),
			'description' => isset( $this->settings['description'] ) ? $this->settings['description'] : __( 'Pay securely with Visa, Mastercard, American Express, or Discover.', 'foody' ),
			'testmode'    => ! isset( $this->settings['testmode'] ) || 'yes' === $this->settings['testmode'],
			'supports'    => array( 'products' ),
		);
	}
}
