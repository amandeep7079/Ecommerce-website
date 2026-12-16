<?php
defined( 'ABSPATH' ) || exit;

/**
 * Custom WooCommerce Shipping Method for UK delivery regions:
 * - UK Mainland        : Normal (<=1.2m) £7  up to 20kg + £0.45/kg | Over-length (>1.2m) £11 up to 20kg + £0.45/kg
 * - Scottish Highlands : Normal (<=1.2m) £15 up to 20kg + £0.55/kg | Over-length (>1.2m) £20 up to 20kg + £0.55/kg
 * - Northern Ireland   : Normal (<=1.2m) £40 up to 20kg + £1.20/kg | Over-length (>1.2m) £11 up to 20kg + £1.20/kg
 *
 * All rates, thresholds, and postcode ranges are configurable in WP Admin -> WooCommerce -> Settings -> Shipping.
 */
class Foody_WC_Shipping_UK_Length_Weight extends WC_Shipping_Method {

	const DEFAULT_SH_POSTCODES = 'AB31-AB38, AB41-AB56, FK17-FK21, G83, HS1-HS9, IV1-IV63, KA27-KA28, KW1-KW17, PA20-PA80, PH15-PH50, ZE1-ZE3';
	const DEFAULT_NI_POSTCODES = 'BT1-BT94';

	public function __construct( $instance_id = 0 ) {
		$this->id                 = 'foody_uk_shipping';
		$this->instance_id        = absint( $instance_id );
		$this->method_title       = __( 'UK Weight & Length Shipping', 'foody' );
		$this->method_description = __( 'Calculates UK Mainland, Scottish Highlands, and Northern Ireland shipping by item length (1.2m) and total weight (20 KG + per KG).', 'foody' );
		$this->supports           = array(
			'shipping-zones',
			'instance-settings',
			'instance-settings-modal',
		);

		$this->init();
	}

	public function init() {
		$this->init_form_fields();
		$this->init_settings();

		$this->enabled = $this->get_option( 'enabled', 'yes' );
		$this->title   = $this->get_option( 'title', __( 'UK Delivery', 'foody' ) );

		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function init_form_fields() {
		$this->instance_form_fields = array(
			'enabled'          => array(
				'title'   => __( 'Enable/Disable', 'foody' ),
				'type'    => 'checkbox',
				'label'   => __( 'Enable UK Weight & Length Shipping', 'foody' ),
				'default' => 'yes',
			),
			'title'            => array(
				'title'   => __( 'Method Title', 'foody' ),
				'type'    => 'text',
				'default' => __( 'UK Delivery', 'foody' ),
			),
			'length_threshold' => array(
				'title'       => __( 'Normal Item Max Length (meters)', 'foody' ),
				'type'        => 'text',
				'default'     => '1.2',
				'description' => __( 'Items longer than this (in meters, e.g. 1.2m = 120cm) use Over-length pricing.', 'foody' ),
			),
			'base_weight'      => array(
				'title'       => __( 'Base Weight Allowance (KG)', 'foody' ),
				'type'        => 'text',
				'default'     => '20',
				'description' => __( 'Base rate covers up to this weight in KG; extra weight is charged per KG.', 'foody' ),
			),
			'round_up_kg'      => array(
				'title'   => __( 'Round Up Extra KG', 'foody' ),
				'type'    => 'checkbox',
				'label'   => __( 'Round up fractional KG above base weight (e.g. 20.3 kg -> 1 extra kg)', 'foody' ),
				'default' => 'yes',
			),

			// UK Mainland.
			'uk_normal_base'   => array(
				'title'   => __( 'UK Mainland – Normal Base Rate (<= 1.2m, up to 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '7',
			),
			'uk_over_base'     => array(
				'title'   => __( 'UK Mainland – Over-Length Base Rate (> 1.2m, up to 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '11',
			),
			'uk_extra_kg'      => array(
				'title'   => __( 'UK Mainland – Extra Rate per KG (above 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '0.45',
			),

			// Scottish Highlands.
			'sh_normal_base'   => array(
				'title'   => __( 'Scottish Highlands – Normal Base Rate (<= 1.2m, up to 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '15',
			),
			'sh_over_base'     => array(
				'title'   => __( 'Scottish Highlands – Over-Length Base Rate (> 1.2m, up to 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '20',
			),
			'sh_extra_kg'      => array(
				'title'   => __( 'Scottish Highlands – Extra Rate per KG (above 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '0.55',
			),
			'sh_postcodes'     => array(
				'title'       => __( 'Scottish Highlands Postcode Prefixes', 'foody' ),
				'type'        => 'textarea',
				'default'     => self::DEFAULT_SH_POSTCODES,
				'description' => __( 'Comma-separated outward postcode prefixes or ranges.', 'foody' ),
			),

			// Northern Ireland.
			'ni_normal_base'   => array(
				'title'   => __( 'Northern Ireland – Normal Base Rate (<= 1.2m, up to 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '40',
			),
			'ni_over_base'     => array(
				'title'   => __( 'Northern Ireland – Over-Length Base Rate (> 1.2m, up to 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '11',
			),
			'ni_extra_kg'      => array(
				'title'   => __( 'Northern Ireland – Extra Rate per KG (above 20kg)', 'foody' ),
				'type'    => 'price',
				'default' => '1.20',
			),
			'ni_postcodes'     => array(
				'title'       => __( 'Northern Ireland Postcode Prefixes', 'foody' ),
				'type'        => 'textarea',
				'default'     => self::DEFAULT_NI_POSTCODES,
				'description' => __( 'Comma-separated outward postcode prefixes or ranges.', 'foody' ),
			),
		);
	}

	/**
	 * Extract UK outward code from a full or partial postcode (e.g. "IV1 1AA" -> "IV1", "BT124AA" -> "BT12").
	 */
	private function extract_outward_code( $postcode ) {
		$clean = strtoupper( preg_replace( '/\s+/', '', (string) $postcode ) );
		if ( strlen( $clean ) >= 5 && preg_match( '/[0-9][A-Z]{2}$/', $clean ) ) {
			return substr( $clean, 0, -3 );
		}
		return $clean;
	}

	/**
	 * Match a UK postcode against comma-separated prefixes/ranges (e.g. "AB31-AB38, G83, BT1-BT94").
	 */
	private function matches_postcode_rules( $postcode, $rules_csv ) {
		$outward = $this->extract_outward_code( $postcode );
		if ( '' === $outward ) {
			return false;
		}
		if ( ! preg_match( '/^([A-Z]+)(\d+)[A-Z]*$/', $outward, $om ) ) {
			return false;
		}
		$out_letters = $om[1];
		$out_num     = (int) $om[2];

		$rules = array_filter( array_map( 'trim', explode( ',', strtoupper( (string) $rules_csv ) ) ) );
		foreach ( $rules as $rule ) {
			if ( false !== strpos( $rule, '-' ) ) {
				list( $start, $end ) = array_map( 'trim', explode( '-', $rule, 2 ) );
				if ( preg_match( '/^([A-Z]+)(\d+)$/', $start, $sm ) && preg_match( '/^([A-Z]+)(\d+)$/', $end, $em ) ) {
					if ( $out_letters === $sm[1] && $out_letters === $em[1] && $out_num >= (int) $sm[2] && $out_num <= (int) $em[2] ) {
						return true;
					}
				}
			} elseif ( $outward === $rule || ( substr( $rule, -1 ) === '*' && 0 === strpos( $outward, rtrim( $rule, '*' ) ) ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Detect UK region from destination postcode.
	 */
	private function detect_region( $postcode ) {
		if ( $this->matches_postcode_rules( $postcode, $this->get_option( 'ni_postcodes', self::DEFAULT_NI_POSTCODES ) ) ) {
			return 'ni';
		}
		if ( $this->matches_postcode_rules( $postcode, $this->get_option( 'sh_postcodes', self::DEFAULT_SH_POSTCODES ) ) ) {
			return 'sh';
		}
		return 'uk';
	}

	public function calculate_shipping( $package = array() ) {
		$length_limit = max( 0.01, (float) $this->get_option( 'length_threshold', '1.2' ) );
		$base_weight  = max( 0, (float) $this->get_option( 'base_weight', '20' ) );
		$round_up     = 'yes' === $this->get_option( 'round_up_kg', 'yes' );

		$total_weight_kg = 0.0;
		$is_over_length  = false;

		if ( ! empty( $package['contents'] ) ) {
			foreach ( $package['contents'] as $item ) {
				if ( empty( $item['data'] ) || ! $item['data']->needs_shipping() ) {
					continue;
				}
				$product = $item['data'];
				$qty     = max( 1, (int) $item['quantity'] );

				$w_raw = (float) $product->get_weight();
				if ( $w_raw > 0 ) {
					$total_weight_kg += wc_get_weight( $w_raw, 'kg' ) * $qty;
				}

				$l_raw = (float) $product->get_length();
				if ( $l_raw > 0 ) {
					$len_m = wc_get_dimension( $l_raw, 'm' );
					if ( $len_m > $length_limit ) {
						$is_over_length = true;
					}
				}
			}
		}

		$postcode = isset( $package['destination']['postcode'] ) ? $package['destination']['postcode'] : '';
		$region   = $this->detect_region( $postcode );

		$region_labels = array(
			'uk' => __( 'UK Mainland Delivery', 'foody' ),
			'sh' => __( 'Scottish Highlands Delivery', 'foody' ),
			'ni' => __( 'Northern Ireland Delivery', 'foody' ),
		);

		$base_cost = $is_over_length
			? (float) $this->get_option( "{$region}_over_base" )
			: (float) $this->get_option( "{$region}_normal_base" );
		$extra_per_kg = (float) $this->get_option( "{$region}_extra_kg" );

		$extra_kg = max( 0.0, $total_weight_kg - $base_weight );
		if ( $round_up && $extra_kg > 0 ) {
			$extra_kg = ceil( $extra_kg );
		}

		$cost = $base_cost + ( $extra_kg * $extra_per_kg );

		$item_type = $is_over_length ? __( 'Over-length, over 1.2m', 'foody' ) : __( 'Normal, up to 1.2m', 'foody' );
		$label     = sprintf( '%s (%s)', $region_labels[ $region ], $item_type );

		$this->add_rate( array(
			'id'      => $this->get_rate_id(),
			'label'   => $label,
			'cost'    => $cost,
			'package' => $package,
		) );
	}
}
