<?php
defined( 'ABSPATH' ) || exit;

/**
 * Custom WordPress Admin "Foody Settings" panel.
 * Reads and writes the same theme_mod values used by Customizer and templates.
 */
function foody_admin_menu() {
	add_menu_page(
		__( 'Foody Theme Settings', 'foody' ),
		__( 'Foody Settings', 'foody' ),
		'manage_options',
		'foody-settings',
		'foody_render_admin_settings',
		'dashicons-carrot',
		59
	);
}
add_action( 'admin_menu', 'foody_admin_menu' );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_foody-settings' !== $hook ) {
		return;
	}
	wp_enqueue_media();
} );

/**
 * Tab definitions and field definitions for Foody Settings.
 */
function foody_admin_tabs() {
	return array(
		'header'   => __( 'Header & Banner', 'foody' ),
		'contact'  => __( 'Contact & Social', 'foody' ),
		'about'    => __( 'About Section', 'foody' ),
		'features' => __( 'Features & CTA', 'foody' ),
		'highlights' => __( 'Why Choose Us', 'foody' ),
		'shop'     => __( 'Products & Shop', 'foody' ),
		'blog'     => __( 'Testimonials & Blog', 'foody' ),
		'footer'   => __( 'Footer & Newsletter', 'foody' ),
		'starter'  => __( 'Setup & Quick Links', 'foody' ),
	);
}

function foody_admin_tab_fields( $tab ) {
	$highlights_fields = array(
		array( 'id' => 'highlights_show', 'label' => __( 'Show "Why Choose Us" Section on Home Page', 'foody' ), 'type' => 'checkbox' ),
		array( 'id' => 'highlights_title', 'label' => __( 'Section Heading', 'foody' ), 'type' => 'text' ),
		array( 'id' => 'highlights_text', 'label' => __( 'Section Subtitle', 'foody' ), 'type' => 'textarea' ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$highlights_fields[] = array( 'id' => "highlight_{$i}_number", 'label' => sprintf( __( 'Card %d – Stat / Badge', 'foody' ), $i ), 'type' => 'text' );
		$highlights_fields[] = array( 'id' => "highlight_{$i}_title", 'label' => sprintf( __( 'Card %d – Title', 'foody' ), $i ), 'type' => 'text' );
		$highlights_fields[] = array( 'id' => "highlight_{$i}_text", 'label' => sprintf( __( 'Card %d – Description', 'foody' ), $i ), 'type' => 'textarea' );
		$icon_field          = array( 'id' => "highlight_{$i}_icon", 'label' => sprintf( __( 'Card %d – FontAwesome Icon Class', 'foody' ), $i ), 'type' => 'text' );
		if ( 1 === $i ) {
			$icon_field['desc'] = __( 'Example: fa fa-leaf, fa fa-users, fa fa-truck, fa fa-seedling', 'foody' );
		}
		$highlights_fields[] = $icon_field;
	}

	$map = array(
		'header' => array(
			array( 'id' => 'brand_name', 'label' => __( 'Brand Text (empty = Site Title)', 'foody' ), 'type' => 'text', 'desc' => __( 'Shown in navbar & footer unless a Custom Logo image is uploaded in Customizer.', 'foody' ) ),
			array( 'id' => 'topbar_show', 'label' => __( 'Show Top Contact Bar', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'topbar_follow_label', 'label' => __( 'Top Bar "Follow us" Label', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'header_search_show', 'label' => __( 'Show Header Search Icon', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'search_placeholder', 'label' => __( 'Search Modal Placeholder', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'header_account_show', 'label' => __( 'Show My Account Icon', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'header_cart_show', 'label' => __( 'Show Cart Icon & Live Count', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'page_header_image', 'label' => __( 'Inner Page Banner Image', 'foody' ), 'type' => 'image', 'desc' => __( 'Background image for .page-header on Shop, About, Contact, Blog, etc.', 'foody' ) ),
			array( 'id' => '404_banner_title', 'label' => __( '404 Page Banner Title', 'foody' ), 'type' => 'text' ),
			array( 'id' => '404_heading', 'label' => __( '404 Page Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => '404_text', 'label' => __( '404 Page Description', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => '404_btn_text', 'label' => __( '404 Page Button Text', 'foody' ), 'type' => 'text' ),
		),
		'contact' => array(
			array( 'id' => 'contact_address', 'label' => __( 'Office / Farm Address', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_phone', 'label' => __( 'Phone Number', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_email', 'label' => __( 'Public Email', 'foody' ), 'type' => 'email' ),
			array( 'id' => 'contact_form_to', 'label' => __( 'Inquiry Notification Email (optional)', 'foody' ), 'type' => 'email', 'desc' => __( 'All contact submissions are also saved in WP Admin -> Inquiries.', 'foody' ) ),
			array( 'id' => 'contact_intro', 'label' => __( 'Contact Page Intro Text', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'contact_call_label', 'label' => __( 'Contact Box "Call Us" Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_email_label', 'label' => __( 'Contact Box "Email Us" Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_address_label', 'label' => __( 'Contact Box "Office Address" Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_follow_label', 'label' => __( 'Contact Box "Follow Us" Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_btn_text', 'label' => __( 'Contact Form Submit Button Text', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'contact_map', 'label' => __( 'Google Map Embed URL (iframe src)', 'foody' ), 'type' => 'url' ),
			array( 'id' => 'social_facebook', 'label' => __( 'Facebook URL', 'foody' ), 'type' => 'url' ),
			array( 'id' => 'social_twitter', 'label' => __( 'Twitter URL', 'foody' ), 'type' => 'url' ),
			array( 'id' => 'social_instagram', 'label' => __( 'Instagram URL', 'foody' ), 'type' => 'url' ),
			array( 'id' => 'social_youtube', 'label' => __( 'YouTube URL', 'foody' ), 'type' => 'url' ),
			array( 'id' => 'social_linkedin', 'label' => __( 'LinkedIn URL', 'foody' ), 'type' => 'url' ),
		),
		'about' => array(
			array( 'id' => 'about_show', 'label' => __( 'Show About Section on Home Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'about_image', 'label' => __( 'About Section Image', 'foody' ), 'type' => 'image' ),
			array( 'id' => 'about_title', 'label' => __( 'Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'about_text', 'label' => __( 'Description', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'about_points', 'label' => __( 'Check-list Points (one per line)', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'about_btn_text', 'label' => __( 'Button Text', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'about_btn_url', 'label' => __( 'Button URL', 'foody' ), 'type' => 'url' ),
		),
		'features' => array(
			array( 'id' => 'features_show', 'label' => __( 'Show Features Section on Home Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'features_title', 'label' => __( 'Features Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'features_text', 'label' => __( 'Features Subtitle', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'cta_show', 'label' => __( 'Show "Visit Our Firm" CTA on Home Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'cta_title', 'label' => __( 'CTA Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'cta_text', 'label' => __( 'CTA Description', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'cta_btn_text', 'label' => __( 'CTA Button Text', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'cta_btn_url', 'label' => __( 'CTA Button URL', 'foody' ), 'type' => 'url' ),
		),
		'highlights' => $highlights_fields,
		'shop' => array(
			array( 'id' => 'products_show', 'label' => __( 'Show Products Section on Home Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'products_title', 'label' => __( 'Products Section Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'products_text', 'label' => __( 'Products Section Subtitle', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'products_cats', 'label' => __( 'Category Slugs for Home Tabs (comma separated, empty = auto top 3)', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'products_count', 'label' => __( 'Products Per Tab on Home Page', 'foody' ), 'type' => 'number', 'min' => 1, 'max' => 48 ),
			array( 'id' => 'products_btn_text', 'label' => __( '"Browse More" Button Text', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'shop_columns', 'label' => __( 'Shop Grid Columns (2 to 4)', 'foody' ), 'type' => 'number', 'min' => 2, 'max' => 4 ),
			array( 'id' => 'shop_per_page', 'label' => __( 'Products Per Page on Shop', 'foody' ), 'type' => 'number', 'min' => 1, 'max' => 100 ),
			array( 'id' => 'shop_show_tabs', 'label' => __( 'Show Category Filter Pills on Shop Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'shop_show_cta', 'label' => __( 'Show Visit Our Firm CTA on Shop Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'shop_show_testimonials', 'label' => __( 'Show Customer Reviews on Shop Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'shop_all_label', 'label' => __( 'Shop "All" Filter Pill Label', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'product_view_text', 'label' => __( 'Product Card "View detail" Label', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'new_product_days', 'label' => __( 'Days to Show "New" Badge', 'foody' ), 'type' => 'number', 'min' => 0, 'max' => 365 ),
			array( 'id' => 'shipping_rule_enable', 'label' => __( 'Auto-Hide Flat Rate on Free Shipping', 'foody' ), 'type' => 'checkbox', 'desc' => __( 'Automatically hides Flat Rate when Free Shipping is unlocked in WooCommerce -> Settings -> Shipping.', 'foody' ) ),
			array( 'id' => 'shipping_banner_show', 'label' => __( 'Show Free Shipping Progress Banner', 'foody' ), 'type' => 'checkbox', 'desc' => __( 'Reads your WooCommerce Shipping Zones dynamically to show Free Shipping status on Cart & Checkout.', 'foody' ) ),
		),
		'blog' => array(
			array( 'id' => 'testimonials_show', 'label' => __( 'Show Testimonials on Home Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'testimonials_title', 'label' => __( 'Testimonials Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'testimonials_text', 'label' => __( 'Testimonials Subtitle', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'blog_show', 'label' => __( 'Show Latest Blog on Home Page', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'blog_title', 'label' => __( 'Blog Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'blog_text', 'label' => __( 'Blog Subtitle', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'blog_per_page', 'label' => __( 'Posts Per Page on Blog Grid', 'foody' ), 'type' => 'number' ),
			array( 'id' => 'blog_load_more_text', 'label' => __( 'Blog "Load More" Button Text', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'blog_empty_title', 'label' => __( 'Empty Search / Archive Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'blog_empty_text', 'label' => __( 'Empty Search / Archive Message', 'foody' ), 'type' => 'text' ),
		),
		'footer' => array(
			array( 'id' => 'footer_about', 'label' => __( 'Footer About Text', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'footer_address_title', 'label' => __( 'Footer Address Column Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'footer_links_title', 'label' => __( 'Footer Quick Links Column Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'footer_copy', 'label' => __( 'Copyright Text (empty = automatic)', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'footer_newsletter', 'label' => __( 'Show Newsletter Form in Footer', 'foody' ), 'type' => 'checkbox' ),
			array( 'id' => 'footer_nl_title', 'label' => __( 'Newsletter Heading', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'footer_nl_text', 'label' => __( 'Newsletter Description', 'foody' ), 'type' => 'textarea' ),
			array( 'id' => 'footer_nl_btn', 'label' => __( 'Newsletter Button Text', 'foody' ), 'type' => 'text' ),
			array( 'id' => 'footer_credit', 'label' => __( 'Footer Right Credit (HTML allowed)', 'foody' ), 'type' => 'html' ),
		),
	);
	return isset( $map[ $tab ] ) ? $map[ $tab ] : array();
}

/**
 * Handle Foody Settings save and Starter Content trigger.
 */
add_action( 'admin_post_foody_save_settings', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'foody_save_settings', 'foody_settings_nonce' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'foody' ) );
	}
	$tab    = isset( $_POST['foody_tab'] ) ? sanitize_key( wp_unslash( $_POST['foody_tab'] ) ) : 'header';
	$fields = foody_admin_tab_fields( $tab );

	foreach ( $fields as $field ) {
		$id   = $field['id'];
		$type = $field['type'];
		$raw  = isset( $_POST[ $id ] ) ? wp_unslash( $_POST[ $id ] ) : '';

		switch ( $type ) {
			case 'checkbox':
				$val = isset( $_POST[ $id ] ) ? 1 : 0;
				break;
			case 'number':
				$val = isset( $field['step'] ) ? (float) $raw : absint( $raw );
				if ( $val < 0 ) {
					$val = 0;
				}
				break;
			case 'url':
			case 'image':
				$val = esc_url_raw( $raw );
				break;
			case 'email':
				$val = sanitize_email( $raw );
				break;
			case 'textarea':
				$val = sanitize_textarea_field( $raw );
				break;
			case 'html':
				$val = wp_kses_post( $raw );
				break;
			default:
				$val = sanitize_text_field( $raw );
		}
		set_theme_mod( $id, $val );
	}

	if ( 'shop' === $tab && class_exists( 'WC_Cache_Helper' ) ) {
		WC_Cache_Helper::get_transient_version( 'shipping', true );
	}

	wp_safe_redirect( add_query_arg( array( 'page' => 'foody-settings', 'tab' => $tab, 'saved' => 1 ), admin_url( 'admin.php' ) ) );
	exit;
} );

add_action( 'admin_post_foody_run_starter', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'foody_run_starter' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'foody' ) );
	}
	require_once get_template_directory() . '/inc/starter-content.php';
	foody_install_starter_content();
	wp_safe_redirect( add_query_arg( array( 'page' => 'foody-settings', 'tab' => 'starter', 'seeded' => 1 ), admin_url( 'admin.php' ) ) );
	exit;
} );

/**
 * Render the Foody Settings admin screen.
 */
function foody_render_admin_settings() {
	$tabs   = foody_admin_tabs();
	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'header'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'header';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Foody Organic – Theme & Store Settings', 'foody' ); ?></h1>

		<?php if ( ! empty( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'foody' ); ?></p></div>
		<?php endif; ?>
		<?php if ( ! empty( $_GET['seeded'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Starter pages, menus, products, slides, features, testimonials and blog posts have been verified/created.', 'foody' ); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=foody-settings&tab=' . $slug ) ); ?>" class="nav-tab <?php echo $active === $slug ? 'nav-tab-active' : ''; ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'starter' === $active ) : ?>
			<div class="card" style="max-width:820px;margin-top:20px;padding:20px;">
				<h2><?php esc_html_e( 'Dynamic Content Management Links', 'foody' ); ?></h2>
				<p><?php esc_html_e( 'Every section of your Foody site is dynamically managed from WordPress Admin:', 'foody' ); ?></p>
				<ul style="list-style:disc;padding-left:20px;line-height:2;">
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=foody_slide' ) ); ?>"><strong><?php esc_html_e( 'Hero Slides', 'foody' ); ?></strong></a> – <?php esc_html_e( 'Manage home page banner slides, headings, background images & buttons.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=foody_feature' ) ); ?>"><strong><?php esc_html_e( 'Features', 'foody' ); ?></strong></a> – <?php esc_html_e( 'Manage feature cards shown on Home, About Us & Our Features pages.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><strong><?php esc_html_e( 'WooCommerce Products', 'foody' ); ?></strong></a> &amp; <a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ); ?>"><strong><?php esc_html_e( 'Categories', 'foody' ); ?></strong></a> – <?php esc_html_e( 'Add/edit products, prices, sale prices, stock & categories.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=foody_testimonial' ) ); ?>"><strong><?php esc_html_e( 'Testimonials', 'foody' ); ?></strong></a> – <?php esc_html_e( 'Manage customer reviews shown in the testimonial carousel.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><strong><?php esc_html_e( 'Blog Posts', 'foody' ); ?></strong></a> – <?php esc_html_e( 'Manage articles for Home Latest Blog & Blog Grid page.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=foody_inquiry' ) ); ?>"><strong><?php esc_html_e( 'Contact Inquiries', 'foody' ); ?></strong></a> – <?php esc_html_e( 'View messages submitted via the Contact Us page.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=foody_subscriber' ) ); ?>"><strong><?php esc_html_e( 'Newsletter Subscribers', 'foody' ); ?></strong></a> – <?php esc_html_e( 'View and export footer newsletter signups.', 'foody' ); ?></li>
					<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><strong><?php esc_html_e( 'Menus', 'foody' ); ?></strong></a> &amp; <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><strong><?php esc_html_e( 'Live Customizer (Logo / Colors)', 'foody' ); ?></strong></a></li>
				</ul>
				<hr>
				<h3><?php esc_html_e( 'Restore / Install Missing Starter Content', 'foody' ); ?></h3>
				<p><?php esc_html_e( 'Safely creates missing pages (Home, About Us, Features, Testimonials, Blog, Contact), menus, sample products, slides, features, testimonials, and blog posts without overwriting existing ones.', 'foody' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="foody_run_starter">
					<?php wp_nonce_field( 'foody_run_starter' ); ?>
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Run Starter Setup Check', 'foody' ); ?></button>
				</form>
			</div>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:20px;max-width:860px;">
				<input type="hidden" name="action" value="foody_save_settings">
				<input type="hidden" name="foody_tab" value="<?php echo esc_attr( $active ); ?>">
				<?php wp_nonce_field( 'foody_save_settings', 'foody_settings_nonce' ); ?>

				<table class="form-table">
					<?php
					foreach ( foody_admin_tab_fields( $active ) as $field ) :
						$id  = $field['id'];
						$val = foody_mod( $id );
						?>
						<tr>
							<th scope="row"><label for="foody_<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
							<td>
								<?php if ( 'checkbox' === $field['type'] ) : ?>
									<label>
										<input type="checkbox" id="foody_<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="1" <?php checked( $val, 1 ); ?>>
										<?php esc_html_e( 'Enable', 'foody' ); ?>
									</label>
								<?php elseif ( 'textarea' === $field['type'] ) : ?>
									<textarea class="large-text" rows="4" id="foody_<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>"><?php echo esc_textarea( $val ); ?></textarea>
								<?php elseif ( 'image' === $field['type'] ) : ?>
									<div class="foody-media-wrap">
										<input type="url" class="regular-text foody-media-url" id="foody_<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $val ); ?>">
										<button type="button" class="button foody-media-btn"><?php esc_html_e( 'Select Image', 'foody' ); ?></button>
										<button type="button" class="button foody-media-clear"><?php esc_html_e( 'Clear', 'foody' ); ?></button>
										<?php if ( $val ) : ?>
											<div style="margin-top:8px;"><img src="<?php echo esc_url( $val ); ?>" alt="" style="max-height:80px;border:1px solid #ddd;"></div>
										<?php endif; ?>
									</div>
								<?php elseif ( 'number' === $field['type'] ) : ?>
									<?php
									$min_attr  = isset( $field['min'] ) ? ' min="' . esc_attr( $field['min'] ) . '"' : ' min="0"';
									$max_attr  = isset( $field['max'] ) ? ' max="' . esc_attr( $field['max'] ) . '"' : '';
									$step_attr = isset( $field['step'] ) ? ' step="' . esc_attr( $field['step'] ) . '"' : '';
									?>
									<input type="number" class="small-text" id="foody_<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $val ); ?>"<?php echo $min_attr . $max_attr . $step_attr; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
								<?php else : ?>
									<input type="<?php echo esc_attr( $field['type'] ); ?>" class="regular-text" id="foody_<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $val ); ?>">
								<?php endif; ?>

								<?php if ( ! empty( $field['desc'] ) ) : ?>
									<p class="description"><?php echo esc_html( $field['desc'] ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<?php submit_button( __( 'Save Settings', 'foody' ) ); ?>
			</form>
			<script>
			jQuery(function($){
				$('.foody-media-btn').on('click', function(e){
					e.preventDefault();
					var wrap = $(this).closest('.foody-media-wrap');
					var frame = wp.media({ title: 'Select Image', multiple: false, library: { type: 'image' } });
					frame.on('select', function(){
						var att = frame.state().get('selection').first().toJSON();
						wrap.find('.foody-media-url').val(att.url);
					});
					frame.open();
				});
				$('.foody-media-clear').on('click', function(){
					$(this).closest('.foody-media-wrap').find('.foody-media-url').val('');
				});
			});
			</script>
		<?php endif; ?>
	</div>
	<?php
}
