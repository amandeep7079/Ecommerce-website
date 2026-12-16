<?php
defined( 'ABSPATH' ) || exit;

/**
 * Customizer fields: [ section, id, label, control type ].
 * Types: text, textarea, url, image, number, checkbox.
 */
function foody_customizer_fields() {
	$f   = array();
	$add = function ( $section, $id, $label, $type = 'text' ) use ( &$f ) {
		$f[] = compact( 'section', 'id', 'label', 'type' );
	};

	// Header & Banner.
	$add( 'foody_header', 'brand_name', __( 'Brand text (empty = Site Title)', 'foody' ) );
	$add( 'foody_header', 'topbar_show', __( 'Show top contact bar', 'foody' ), 'checkbox' );
	$add( 'foody_header', 'topbar_follow_label', __( 'Top bar "Follow us" label', 'foody' ) );
	$add( 'foody_header', 'header_search_show', __( 'Show search icon', 'foody' ), 'checkbox' );
	$add( 'foody_header', 'search_placeholder', __( 'Search modal placeholder', 'foody' ) );
	$add( 'foody_header', 'header_account_show', __( 'Show My Account icon', 'foody' ), 'checkbox' );
	$add( 'foody_header', 'header_cart_show', __( 'Show Cart icon', 'foody' ), 'checkbox' );
	$add( 'foody_header', 'page_header_image', __( 'Inner page banner image', 'foody' ), 'image' );
	$add( 'foody_header', '404_banner_title', __( '404 banner title', 'foody' ) );
	$add( 'foody_header', '404_heading', __( '404 heading', 'foody' ) );
	$add( 'foody_header', '404_text', __( '404 message', 'foody' ), 'textarea' );
	$add( 'foody_header', '404_btn_text', __( '404 button text', 'foody' ) );

	// Contact & social.
	$add( 'foody_contact', 'contact_address', __( 'Address', 'foody' ) );
	$add( 'foody_contact', 'contact_phone', __( 'Phone', 'foody' ) );
	$add( 'foody_contact', 'contact_email', __( 'Email (shown on site)', 'foody' ) );
	$add( 'foody_contact', 'contact_form_to', __( 'Contact form recipient (empty = site admin email)', 'foody' ) );
	$add( 'foody_contact', 'contact_intro', __( 'Contact page intro text (used if page content is empty)', 'foody' ), 'textarea' );
	$add( 'foody_contact', 'contact_map', __( 'Google Map embed URL (src of the iframe)', 'foody' ), 'url' );
	foreach ( array( 'facebook', 'twitter', 'instagram', 'youtube', 'linkedin' ) as $net ) {
		/* translators: social network name */
		$add( 'foody_contact', 'social_' . $net, sprintf( __( '%s URL', 'foody' ), ucfirst( $net ) ), 'url' );
	}

	// Hero fallback slides.
	for ( $i = 1; $i <= 3; $i++ ) {
		$sec = 'foody_hero_' . $i;
		$add( $sec, "hero_{$i}_image", __( 'Background image', 'foody' ), 'image' );
		$add( $sec, "hero_{$i}_title", __( 'Heading (empty + no image = slide hidden)', 'foody' ) );
		$add( $sec, "hero_{$i}_btn1_text", __( 'Button 1 text', 'foody' ) );
		$add( $sec, "hero_{$i}_btn1_url", __( 'Button 1 link', 'foody' ), 'url' );
		$add( $sec, "hero_{$i}_btn2_text", __( 'Button 2 text', 'foody' ) );
		$add( $sec, "hero_{$i}_btn2_url", __( 'Button 2 link', 'foody' ), 'url' );
	}

	// About.
	$add( 'foody_about', 'about_show', __( 'Show this section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_about', 'about_image', __( 'Image', 'foody' ), 'image' );
	$add( 'foody_about', 'about_title', __( 'Heading', 'foody' ) );
	$add( 'foody_about', 'about_text', __( 'Text', 'foody' ), 'textarea' );
	$add( 'foody_about', 'about_points', __( 'Check-list (one per line)', 'foody' ), 'textarea' );
	$add( 'foody_about', 'about_btn_text', __( 'Button text', 'foody' ) );
	$add( 'foody_about', 'about_btn_url', __( 'Button link', 'foody' ), 'url' );

	// Features.
	$add( 'foody_features', 'features_show', __( 'Show this section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_features', 'features_title', __( 'Section heading', 'foody' ) );
	$add( 'foody_features', 'features_text', __( 'Section text', 'foody' ), 'textarea' );
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: feature number */
		$add( 'foody_features', "feature_{$i}_image", sprintf( __( 'Feature %d – icon image (fallback if Features CPT empty)', 'foody' ), $i ), 'image' );
		$add( 'foody_features', "feature_{$i}_title", sprintf( __( 'Feature %d – title', 'foody' ), $i ) );
		$add( 'foody_features', "feature_{$i}_text", sprintf( __( 'Feature %d – text', 'foody' ), $i ), 'textarea' );
		$add( 'foody_features', "feature_{$i}_url", sprintf( __( 'Feature %d – "Read More" link (empty = no button)', 'foody' ), $i ), 'url' );
	}

	// Products & Shop.
	$add( 'foody_products', 'products_show', __( 'Show products section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_products', 'products_title', __( 'Heading', 'foody' ) );
	$add( 'foody_products', 'products_text', __( 'Text', 'foody' ), 'textarea' );
	$add( 'foody_products', 'products_cats', __( 'Category slugs for tabs, comma separated (empty = first 3 categories)', 'foody' ) );
	$add( 'foody_products', 'products_count', __( 'Products per tab on Home', 'foody' ), 'number' );
	$add( 'foody_products', 'products_btn_text', __( '"Browse more" button text', 'foody' ) );
	$add( 'foody_products', 'shop_columns', __( 'Shop grid columns (2-4)', 'foody' ), 'number' );
	$add( 'foody_products', 'shop_per_page', __( 'Shop products per page', 'foody' ), 'number' );
	$add( 'foody_products', 'shop_show_tabs', __( 'Show category filter pills on Shop page', 'foody' ), 'checkbox' );
	$add( 'foody_products', 'shop_show_cta', __( 'Show Visit Our Firm CTA on Shop page', 'foody' ), 'checkbox' );
	$add( 'foody_products', 'shop_show_testimonials', __( 'Show Testimonials on Shop page', 'foody' ), 'checkbox' );
	$add( 'foody_products', 'new_product_days', __( 'Days to show "New" badge on products', 'foody' ), 'number' );
	$add( 'foody_products', 'shipping_rule_enable', __( 'Auto-hide paid shipping when Free Shipping is unlocked', 'foody' ), 'checkbox' );
	$add( 'foody_products', 'shipping_banner_show', __( 'Show free-shipping progress banner on Cart & Checkout', 'foody' ), 'checkbox' );

	// CTA.
	$add( 'foody_cta', 'cta_show', __( 'Show this section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_cta', 'cta_title', __( 'Heading', 'foody' ) );
	$add( 'foody_cta', 'cta_text', __( 'Text', 'foody' ), 'textarea' );
	$add( 'foody_cta', 'cta_btn_text', __( 'Button text', 'foody' ) );
	$add( 'foody_cta', 'cta_btn_url', __( 'Button link', 'foody' ), 'url' );

	// Why Choose Us / Highlights.
	$add( 'foody_highlights', 'highlights_show', __( 'Show this section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_highlights', 'highlights_title', __( 'Section heading', 'foody' ) );
	$add( 'foody_highlights', 'highlights_text', __( 'Section text', 'foody' ), 'textarea' );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: card number */
		$add( 'foody_highlights', "highlight_{$i}_number", sprintf( __( 'Card %d – Stat / Value', 'foody' ), $i ) );
		$add( 'foody_highlights', "highlight_{$i}_title", sprintf( __( 'Card %d – Title', 'foody' ), $i ) );
		$add( 'foody_highlights', "highlight_{$i}_text", sprintf( __( 'Card %d – Description', 'foody' ), $i ), 'textarea' );
		$add( 'foody_highlights', "highlight_{$i}_icon", sprintf( __( 'Card %d – FontAwesome icon class (e.g. fa fa-leaf)', 'foody' ), $i ) );
	}

	// Testimonials & blog.
	$add( 'foody_home_more', 'testimonials_show', __( 'Show testimonials section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_home_more', 'testimonials_title', __( 'Testimonials heading', 'foody' ) );
	$add( 'foody_home_more', 'testimonials_text', __( 'Testimonials text', 'foody' ), 'textarea' );
	$add( 'foody_home_more', 'blog_show', __( 'Show latest blog section on Home', 'foody' ), 'checkbox' );
	$add( 'foody_home_more', 'blog_title', __( 'Blog heading', 'foody' ) );
	$add( 'foody_home_more', 'blog_text', __( 'Blog text', 'foody' ), 'textarea' );
	$add( 'foody_home_more', 'blog_per_page', __( 'Posts per page on Blog page', 'foody' ), 'number' );

	// Footer.
	$add( 'foody_footer', 'footer_about', __( 'About text', 'foody' ), 'textarea' );
	$add( 'foody_footer', 'footer_address_title', __( 'Address column heading', 'foody' ) );
	$add( 'foody_footer', 'footer_links_title', __( 'Quick Links column heading', 'foody' ) );
	$add( 'foody_footer', 'footer_copy', __( 'Copyright text (empty = auto)', 'foody' ) );
	$add( 'foody_footer', 'footer_newsletter', __( 'Show newsletter box', 'foody' ), 'checkbox' );
	$add( 'foody_footer', 'footer_nl_title', __( 'Newsletter heading', 'foody' ) );
	$add( 'foody_footer', 'footer_nl_text', __( 'Newsletter text', 'foody' ), 'textarea' );
	$add( 'foody_footer', 'footer_nl_btn', __( 'Newsletter button text', 'foody' ) );

	return $f;
}

function foody_sanitize_checkbox( $v ) {
	return ( isset( $v ) && $v ) ? 1 : 0;
}

function foody_customize_register( WP_Customize_Manager $wp_customize ) {
	$panel_sections = array(
		'foody_header'    => __( 'Header & Page Banner', 'foody' ),
		'foody_contact'   => __( 'Contact & Social', 'foody' ),
		'foody_hero_1'    => __( 'Home – Slide 1 (Fallback)', 'foody' ),
		'foody_hero_2'    => __( 'Home – Slide 2 (Fallback)', 'foody' ),
		'foody_hero_3'    => __( 'Home – Slide 3 (Fallback)', 'foody' ),
		'foody_about'     => __( 'Home & About – About Section', 'foody' ),
		'foody_features'  => __( 'Features Section', 'foody' ),
		'foody_products'  => __( 'Products & Shop', 'foody' ),
		'foody_cta'        => __( 'Call to Action (Visit Our Firm)', 'foody' ),
		'foody_highlights' => __( 'Home – Why Choose Us', 'foody' ),
		'foody_home_more'  => __( 'Testimonials & Blog', 'foody' ),
		'foody_footer'    => __( 'Footer', 'foody' ),
	);

	$wp_customize->add_panel( 'foody_panel', array(
		'title'    => __( 'Foody Theme Options', 'foody' ),
		'priority' => 30,
	) );

	$prio = 10;
	foreach ( $panel_sections as $id => $title ) {
		$wp_customize->add_section( $id, array(
			'title'    => $title,
			'panel'    => 'foody_panel',
			'priority' => $prio++,
		) );
	}

	$defaults = foody_defaults();

	foreach ( foody_customizer_fields() as $field ) {
		$id   = $field['id'];
		$type = $field['type'];

		switch ( $type ) {
			case 'url':
			case 'image':
				$sanitize = 'esc_url_raw';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			case 'number':
				$sanitize = 'absint';
				break;
			case 'checkbox':
				$sanitize = 'foody_sanitize_checkbox';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}

		$wp_customize->add_setting( $id, array(
			'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );

		if ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array(
				'label'   => $field['label'],
				'section' => $field['section'],
			) ) );
		} else {
			$wp_customize->add_control( $id, array(
				'label'   => $field['label'],
				'section' => $field['section'],
				'type'    => $type,
			) );
		}
	}
}
add_action( 'customize_register', 'foody_customize_register' );
