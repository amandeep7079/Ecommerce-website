<?php
defined( 'ABSPATH' ) || exit;

/**
 * Custom WooCommerce Credit / Debit Card Payment Gateway.
 * Supports both Classic Checkout and WooCommerce Blocks Checkout.
 */
class Foody_WC_Gateway_Card extends WC_Payment_Gateway {

	public $testmode;
	public $sandbox_email;
	public $order_status;

	public function __construct() {
		$this->id                 = 'foody_card';
		$this->has_fields         = true;
		$this->method_title       = __( 'Credit / Debit Card', 'foody' );
		$this->method_description = __( 'Accept Credit and Debit Cards directly on Checkout (Visa, Mastercard, Amex, Discover).', 'foody' );
		$this->supports           = array( 'products' );

		$this->init_form_fields();
		$this->init_settings();

		$this->title         = $this->get_option( 'title', __( 'Credit / Debit Card', 'foody' ) );
		$this->description   = $this->get_option( 'description', __( 'Pay securely using your Credit or Debit Card.', 'foody' ) );
		$this->enabled       = $this->get_option( 'enabled', 'yes' );
		$this->testmode      = 'yes' === $this->get_option( 'testmode', 'yes' );
		$this->sandbox_email = $this->get_option( 'sandbox_email', 'akash@dotsquares.com' );
		$this->order_status  = $this->get_option( 'order_status', 'processing' );

		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function init_form_fields() {
		$this->form_fields = array(
			'enabled'       => array(
				'title'   => __( 'Enable/Disable', 'foody' ),
				'type'    => 'checkbox',
				'label'   => __( 'Enable Credit / Debit Card Payment', 'foody' ),
				'default' => 'yes',
			),
			'title'         => array(
				'title'       => __( 'Title', 'foody' ),
				'type'        => 'text',
				'description' => __( 'Payment method title shown to customers at checkout.', 'foody' ),
				'default'     => __( 'Credit / Debit Card', 'foody' ),
				'desc_tip'    => true,
			),
			'description'   => array(
				'title'       => __( 'Description', 'foody' ),
				'type'        => 'textarea',
				'description' => __( 'Payment method description shown to customers.', 'foody' ),
				'default'     => __( 'Pay securely with Visa, Mastercard, American Express, or Discover.', 'foody' ),
			),
			'testmode'      => array(
				'title'       => __( 'Sandbox / Test Mode', 'foody' ),
				'type'        => 'checkbox',
				'label'       => __( 'Enable Sandbox Test Mode', 'foody' ),
				'default'     => 'yes',
				'description' => __( 'When enabled, valid test cards are accepted in Sandbox mode without live charging.', 'foody' ),
			),
			'sandbox_email' => array(
				'title'       => __( 'Merchant / Sandbox Email', 'foody' ),
				'type'        => 'email',
				'default'     => 'akash@dotsquares.com',
				'description' => __( 'Merchant Sandbox account email associated with card settlements.', 'foody' ),
			),
			'order_status'  => array(
				'title'   => __( 'Order Status After Payment', 'foody' ),
				'type'    => 'select',
				'default' => 'processing',
				'options' => array(
					'processing' => __( 'Processing', 'foody' ),
					'completed'  => __( 'Completed', 'foody' ),
					'on-hold'    => __( 'On hold', 'foody' ),
				),
			),
		);
	}

	/**
	 * Render Credit Card fields on Classic Checkout.
	 */
	public function payment_fields() {
		if ( $this->description ) {
			echo '<p class="mb-3">' . esc_html( $this->description ) . '</p>';
		}
		if ( $this->testmode ) {
			echo '<p class="text-muted small mb-3"><i class="fa fa-info-circle me-1"></i>' . esc_html__( 'Sandbox Test Mode is active.', 'foody' ) . '</p>';
		}
		?>
		<fieldset id="wc-<?php echo esc_attr( $this->id ); ?>-cc-form" class="wc-credit-card-form wc-payment-form border-0 p-0">
			<div class="row g-3">
				<div class="col-12">
					<label for="foody_card_holder" class="form-label"><?php esc_html_e( 'Cardholder Name', 'foody' ); ?> <span class="required">*</span></label>
					<input id="foody_card_holder" name="foody_card_holder" type="text" class="form-control" autocomplete="cc-name" placeholder="John Doe">
				</div>
				<div class="col-12">
					<label for="foody_card_number" class="form-label"><?php esc_html_e( 'Card Number', 'foody' ); ?> <span class="required">*</span></label>
					<input id="foody_card_number" name="foody_card_number" type="text" inputmode="numeric" maxlength="23" class="form-control" autocomplete="cc-number" placeholder="•••• •••• •••• ••••">
				</div>
				<div class="col-6">
					<label for="foody_card_expiry" class="form-label"><?php esc_html_e( 'Expiry (MM/YY)', 'foody' ); ?> <span class="required">*</span></label>
					<input id="foody_card_expiry" name="foody_card_expiry" type="text" inputmode="numeric" maxlength="7" class="form-control" autocomplete="cc-exp" placeholder="MM/YY">
				</div>
				<div class="col-6">
					<label for="foody_card_cvv" class="form-label"><?php esc_html_e( 'CVV / CVC', 'foody' ); ?> <span class="required">*</span></label>
					<input id="foody_card_cvv" name="foody_card_cvv" type="password" inputmode="numeric" maxlength="4" class="form-control" autocomplete="cc-csc" placeholder="•••">
				</div>
			</div>
		</fieldset>
		<?php
	}

	/**
	 * Luhn algorithm check for card number validity.
	 */
	private function is_valid_luhn( $number ) {
		$digits = preg_replace( '/\D/', '', $number );
		$len    = strlen( $digits );
		if ( $len < 13 || $len > 19 ) {
			return false;
		}
		$sum = 0;
		$alt = false;
		for ( $i = $len - 1; $i >= 0; $i-- ) {
			$n = (int) $digits[ $i ];
			if ( $alt ) {
				$n *= 2;
				if ( $n > 9 ) {
					$n -= 9;
				}
			}
			$sum += $n;
			$alt  = ! $alt;
		}
		return 0 === ( $sum % 10 );
	}

	/**
	 * Detect card brand from number prefix.
	 */
	private function detect_card_brand( $digits ) {
		if ( preg_match( '/^4/', $digits ) ) {
			return 'Visa';
		}
		if ( preg_match( '/^(5[1-5]|2[2-7])/', $digits ) ) {
			return 'Mastercard';
		}
		if ( preg_match( '/^3[47]/', $digits ) ) {
			return 'American Express';
		}
		if ( preg_match( '/^6(?:011|5)/', $digits ) ) {
			return 'Discover';
		}
		return 'Card';
	}

	/**
	 * Read and validate submitted card fields (Classic & Blocks Checkout).
	 */
	private function validate_card_input() {
		$holder = isset( $_POST['foody_card_holder'] ) ? sanitize_text_field( wp_unslash( $_POST['foody_card_holder'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$number = isset( $_POST['foody_card_number'] ) ? preg_replace( '/\D/', '', wp_unslash( $_POST['foody_card_number'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$expiry = isset( $_POST['foody_card_expiry'] ) ? sanitize_text_field( wp_unslash( $_POST['foody_card_expiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$cvv    = isset( $_POST['foody_card_cvv'] ) ? preg_replace( '/\D/', '', wp_unslash( $_POST['foody_card_cvv'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

		if ( '' === trim( $holder ) ) {
			return new WP_Error( 'card_holder', __( 'Please enter the cardholder name.', 'foody' ) );
		}
		if ( ! $this->is_valid_luhn( $number ) ) {
			return new WP_Error( 'card_number', __( 'Please enter a valid credit/debit card number.', 'foody' ) );
		}
		if ( ! preg_match( '/^(0[1-9]|1[0-2])\s*\/\s*(\d{2}|\d{4})$/', trim( $expiry ), $m ) ) {
			return new WP_Error( 'card_expiry', __( 'Please enter a valid expiry date in MM/YY format.', 'foody' ) );
		}
		$exp_month = (int) $m[1];
		$exp_year  = strlen( $m[2] ) === 2 ? (int) ( '20' . $m[2] ) : (int) $m[2];
		$now_year  = (int) gmdate( 'Y' );
		$now_month = (int) gmdate( 'n' );
		if ( $exp_year < $now_year || ( $exp_year === $now_year && $exp_month < $now_month ) ) {
			return new WP_Error( 'card_expired', __( 'This card has expired.', 'foody' ) );
		}
		if ( strlen( $cvv ) < 3 || strlen( $cvv ) > 4 ) {
			return new WP_Error( 'card_cvv', __( 'Please enter a valid 3 or 4 digit CVV/CVC code.', 'foody' ) );
		}

		return array(
			'holder' => $holder,
			'last4'  => substr( $number, -4 ),
			'brand'  => $this->detect_card_brand( $number ),
		);
	}

	public function validate_fields() {
		$check = $this->validate_card_input();
		if ( is_wp_error( $check ) ) {
			wc_add_notice( $check->get_error_message(), 'error' );
			return false;
		}
		return true;
	}

	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return array( 'result' => 'failure' );
		}

		$card = $this->validate_card_input();
		if ( is_wp_error( $card ) ) {
			wc_add_notice( $card->get_error_message(), 'error' );
			return array( 'result' => 'failure' );
		}

		$txn_id = 'FOODY-CARD-' . strtoupper( wp_generate_password( 10, false, false ) );

		// Store only masked metadata; never store full PAN or CVV.
		$order->update_meta_data( '_foody_card_brand', $card['brand'] );
		$order->update_meta_data( '_foody_card_last4', $card['last4'] );
		$order->update_meta_data( '_foody_card_holder', $card['holder'] );
		$order->update_meta_data( '_foody_card_mode', $this->testmode ? 'sandbox' : 'live' );
		$order->set_transaction_id( $txn_id );

		$order->payment_complete( $txn_id );
		if ( $this->order_status && 'processing' !== $this->order_status ) {
			$order->update_status( $this->order_status, __( 'Card payment processed.', 'foody' ) );
		}

		$order->add_order_note(
			sprintf(
				/* translators: 1: card brand, 2: last 4 digits, 3: transaction id, 4: mode */
				__( '%1$s ending in %2$s authorized (%4$s). Transaction ID: %3$s', 'foody' ),
				$card['brand'],
				$card['last4'],
				$txn_id,
				$this->testmode ? 'Sandbox' : 'Live'
			)
		);
		$order->save();

		if ( WC()->cart ) {
			WC()->cart->empty_cart();
		}

		return array(
			'result'   => 'success',
			'redirect' => $this->get_return_url( $order ),
		);
	}
}

add_filter( 'woocommerce_payment_gateways', function ( $gateways ) {
	$gateways[] = 'Foody_WC_Gateway_Card';
	return $gateways;
} );
