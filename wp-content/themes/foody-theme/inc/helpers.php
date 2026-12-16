<?php
defined( 'ABSPATH' ) || exit;

/**
 * URL helpers.
 */
function foody_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

function foody_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Find the permalink of a published page using a specific page template, with a slug fallback.
 * Loads all template-assigned pages once per request to avoid repeated DB queries.
 */
function foody_page_url( $template, $fallback_slug = '' ) {
	static $template_map = null;
	static $url_cache    = array();

	$key = $template . '|' . $fallback_slug;
	if ( isset( $url_cache[ $key ] ) ) {
		return $url_cache[ $key ];
	}

	if ( null === $template_map ) {
		$template_map = array();
		$pages        = get_pages( array(
			'meta_key'    => '_wp_page_template',
			'post_status' => 'publish',
		) );
		foreach ( $pages as $p ) {
			$tpl = get_post_meta( $p->ID, '_wp_page_template', true );
			if ( $tpl && ! isset( $template_map[ $tpl ] ) ) {
				$template_map[ $tpl ] = (int) $p->ID;
			}
		}
	}

	if ( isset( $template_map[ $template ] ) ) {
		$url_cache[ $key ] = get_permalink( $template_map[ $template ] );
		return $url_cache[ $key ];
	}

	if ( $fallback_slug ) {
		$page              = get_page_by_path( $fallback_slug );
		$url_cache[ $key ] = $page ? get_permalink( $page->ID ) : home_url( '/' . trim( $fallback_slug, '/' ) . '/' );
		return $url_cache[ $key ];
	}

	$url_cache[ $key ] = home_url( '/' );
	return $url_cache[ $key ];
}

/**
 * Default values for every theme setting (used by both Customizer and Foody Settings).
 */
function foody_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}
	$defaults = array(
		// Header & layout.
		'brand_name'             => 'Foody',
		'topbar_show'            => 1,
		'topbar_follow_label'    => 'Follow us:',
		'header_search_show'     => 1,
		'search_placeholder'     => 'Search products…',
		'header_account_show'    => 1,
		'header_cart_show'       => 1,
		'page_header_image'      => '',
		'404_banner_title'       => '404 Error',
		'404_heading'            => 'Page Not Found',
		'404_text'               => 'We’re sorry, the page you have looked for does not exist in our website! Maybe go to our home page or try to use a search?',
		'404_btn_text'           => 'Go Back To Home',

		// Contact & social.
		'contact_address'        => '123 Street, New York, USA',
		'contact_phone'          => '+012 345 67890',
		'contact_email'          => 'info@example.com',
		'contact_form_to'        => '',
		'contact_intro'          => 'Have a question about our organic produce or your order? Send us a message and our farm team will reply promptly.',
		'contact_call_label'     => 'Call Us',
		'contact_email_label'    => 'Email Us',
		'contact_address_label'  => 'Office Address',
		'contact_follow_label'   => 'Follow Us',
		'contact_btn_text'       => 'Send Message',
		'contact_map'            => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd',
		'social_facebook'        => '#',
		'social_twitter'         => '#',
		'social_instagram'       => '#',
		'social_youtube'         => '#',
		'social_linkedin'        => '#',

		// Hero slides (fallback when no Hero Slides CPT posts exist).
		'hero_1_image'           => '',
		'hero_1_title'           => 'Organic Food Is Good For Health',
		'hero_1_btn1_text'       => 'Products',
		'hero_1_btn1_url'        => foody_shop_url(),
		'hero_1_btn2_text'       => 'Services',
		'hero_1_btn2_url'        => foody_page_url( 'template-feature.php', 'features' ),
		'hero_2_image'           => '',
		'hero_2_title'           => 'Natural Food Is Always Healthy',
		'hero_2_btn1_text'       => 'Products',
		'hero_2_btn1_url'        => foody_shop_url(),
		'hero_2_btn2_text'       => 'Services',
		'hero_2_btn2_url'        => foody_page_url( 'template-about.php', 'about' ),
		'hero_3_image'           => '',
		'hero_3_title'           => '',
		'hero_3_btn1_text'       => 'Shop Now',
		'hero_3_btn1_url'        => foody_shop_url(),
		'hero_3_btn2_text'       => '',
		'hero_3_btn2_url'        => '',

		// About.
		'about_show'             => 1,
		'about_image'            => '',
		'about_title'            => 'Best Organic Fruits And Vegetables',
		'about_text'             => 'We grow and source fresh produce the natural way – no harmful chemicals, no shortcuts. Every product is picked with care and delivered straight to your doorstep.',
		'about_points'           => "100% natural farming\nFresh from the farm to your home\nCertified organic quality",
		'about_btn_text'         => 'Read More',
		'about_btn_url'          => foody_page_url( 'template-about.php', 'about' ),

		// Features (fallback when no Features CPT posts exist).
		'features_show'          => 1,
		'features_title'         => 'Our Features',
		'features_text'          => 'Why thousands of families trust us for their daily organic needs.',
		'feature_1_image'        => '',
		'feature_1_title'        => 'Natural Process',
		'feature_1_text'         => 'Grown with traditional, chemical-free methods that respect the soil and the season.',
		'feature_1_url'          => foody_page_url( 'template-feature.php', 'features' ),
		'feature_2_image'        => '',
		'feature_2_title'        => 'Organic Products',
		'feature_2_text'         => 'A wide range of certified organic vegetables, fruits and pantry staples.',
		'feature_2_url'          => foody_shop_url(),
		'feature_3_image'        => '',
		'feature_3_title'        => 'Biologically Safe',
		'feature_3_text'         => 'Tested and handled with strict hygiene so what reaches you is safe and fresh.',
		'feature_3_url'          => foody_page_url( 'template-about.php', 'about' ),

		// Products & Shop.
		'products_show'          => 1,
		'products_title'         => 'Our Products',
		'products_text'          => 'Fresh picks from our store – updated automatically from WooCommerce.',
		'products_cats'          => '',
		'products_count'         => 8,
		'products_btn_text'      => 'Browse More Products',
		'shop_columns'           => 4,
		'shop_per_page'          => 12,
		'shop_show_tabs'         => 1,
		'shop_show_cta'          => 1,
		'shop_show_testimonials' => 1,
		'shop_all_label'         => 'All',
		'product_view_text'      => 'View detail',
		'new_product_days'       => 30,

		// Shipping UX (zones & rates managed in WooCommerce -> Settings -> Shipping).
		'shipping_rule_enable'   => 1,
		'shipping_banner_show'   => 1,

		// Call to action.
		'cta_show'               => 1,
		'cta_title'              => 'Visit Our Firm',
		'cta_text'               => 'Come and see how we grow. Walk through our fields, meet our farmers and taste the freshness for yourself.',
		'cta_btn_text'           => 'Visit Now',
		'cta_btn_url'            => foody_page_url( 'template-contact.php', 'contact' ),

		// Testimonials & blog.
		'testimonials_show'      => 1,
		'testimonials_title'     => 'Customer Review',
		'testimonials_text'      => 'What our happy customers say about us.',
		'blog_show'              => 1,
		'blog_title'             => 'Latest Blog',
		'blog_text'              => 'Tips, recipes and stories from our organic world.',
		'blog_per_page'          => 6,
		'blog_load_more_text'    => 'Load More',
		'blog_empty_title'       => 'Nothing found',
		'blog_empty_text'        => 'Try a different search.',

		// Why Choose Us / Highlights section on Home.
		'highlights_show'        => 1,
		'highlights_title'       => 'Why Choose Foody',
		'highlights_text'        => 'From certified organic soil to your kitchen table, every harvest is handled with care.',
		'highlight_1_number'     => '100%',
		'highlight_1_title'      => 'Certified Organic',
		'highlight_1_text'       => 'Grown without synthetic pesticides, artificial fertilizers, or GMOs.',
		'highlight_1_icon'       => 'fa fa-leaf',
		'highlight_2_number'     => '15,000+',
		'highlight_2_title'      => 'Happy Families',
		'highlight_2_text'       => 'Trusted every week by health-conscious homes across the country.',
		'highlight_2_icon'       => 'fa fa-users',
		'highlight_3_number'     => '24 Hrs',
		'highlight_3_title'      => 'Express Delivery',
		'highlight_3_text'       => 'Harvested fresh and delivered straight to your doorstep within 24 hours.',
		'highlight_3_icon'       => 'fa fa-truck',
		'highlight_4_number'     => '50+',
		'highlight_4_title'      => 'Partner Farms',
		'highlight_4_text'       => 'Supporting local organic growers with fair trade and sustainable practices.',
		'highlight_4_icon'       => 'fa fa-seedling',

		// Footer.
		'footer_about'           => 'Fresh, natural and organic food delivered to your home. Eat healthy, live better.',
		'footer_address_title'   => 'Address',
		'footer_links_title'     => 'Quick Links',
		'footer_copy'            => '',
		'footer_newsletter'      => 1,
		'footer_nl_title'        => 'Newsletter',
		'footer_nl_text'         => 'Subscribe for offers, recipes and fresh arrivals.',
		'footer_nl_btn'          => 'SignUp',
		'footer_credit'          => 'Designed By <a href="https://htmlcodex.com" target="_blank" rel="noopener">HTML Codex</a>',
	);
	return $defaults;
}

/**
 * get_theme_mod() with our built-in defaults.
 */
function foody_mod( $key ) {
	$defaults = foody_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Image from theme setting, or a bundled fallback from assets/img.
 */
function foody_img( $key, $fallback_file ) {
	$url = foody_mod( $key );
	return $url ? $url : foody_asset( 'img/' . $fallback_file );
}

/**
 * Hero slides: reads Hero Slides CPT first, falls back to Customizer slides.
 */
function foody_hero_slides() {
	$q = new WP_Query( array(
		'post_type'              => 'foody_slide',
		'post_status'            => 'publish',
		'posts_per_page'         => 20,
		'orderby'                => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	) );

	$slides = array();
	if ( $q->have_posts() ) {
		$idx = 1;
		while ( $q->have_posts() ) {
			$q->the_post();
			$id  = get_the_ID();
			$img = get_the_post_thumbnail_url( $id, 'full' );
			if ( ! $img ) {
				$img = foody_asset( 'img/carousel-' . ( ( ( $idx - 1 ) % 2 ) + 1 ) . '.jpg' );
			}
			$slides[] = array(
				'img'   => $img,
				'title' => get_the_title(),
				'b1t'   => (string) get_post_meta( $id, '_foody_btn1_text', true ),
				'b1u'   => (string) get_post_meta( $id, '_foody_btn1_url', true ),
				'b2t'   => (string) get_post_meta( $id, '_foody_btn2_text', true ),
				'b2u'   => (string) get_post_meta( $id, '_foody_btn2_url', true ),
			);
			$idx++;
		}
		wp_reset_postdata();
		return $slides;
	}

	for ( $i = 1; $i <= 3; $i++ ) {
		$title = foody_mod( "hero_{$i}_title" );
		$img   = foody_mod( "hero_{$i}_image" );
		if ( ! $title && ! $img ) {
			continue;
		}
		$slides[] = array(
			'img'   => $img ? $img : foody_asset( 'img/carousel-' . min( $i, 2 ) . '.jpg' ),
			'title' => $title,
			'b1t'   => foody_mod( "hero_{$i}_btn1_text" ),
			'b1u'   => foody_mod( "hero_{$i}_btn1_url" ),
			'b2t'   => foody_mod( "hero_{$i}_btn2_text" ),
			'b2u'   => foody_mod( "hero_{$i}_btn2_url" ),
		);
	}
	return $slides;
}

/**
 * Features list: reads Features CPT first, falls back to Customizer features 1..3.
 */
function foody_features() {
	$q = new WP_Query( array(
		'post_type'              => 'foody_feature',
		'post_status'            => 'publish',
		'posts_per_page'         => 12,
		'orderby'                => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	) );

	$items = array();
	if ( $q->have_posts() ) {
		$idx = 1;
		while ( $q->have_posts() ) {
			$q->the_post();
			$id  = get_the_ID();
			$img = get_the_post_thumbnail_url( $id, 'medium' );
			if ( ! $img ) {
				$img = foody_asset( 'img/icon-' . ( ( ( $idx - 1 ) % 3 ) + 1 ) . '.png' );
			}
			$desc = get_the_excerpt();
			if ( '' === trim( $desc ) ) {
				$desc = wp_strip_all_tags( get_the_content() );
			}
			$btn_text = (string) get_post_meta( $id, '_foody_btn_text', true );
			$items[]  = array(
				'img'      => $img,
				'title'    => get_the_title(),
				'text'     => $desc,
				'btn_text' => $btn_text ? $btn_text : __( 'Read More', 'foody' ),
				'url'      => (string) get_post_meta( $id, '_foody_btn_url', true ),
			);
			$idx++;
		}
		wp_reset_postdata();
		return $items;
	}

	for ( $i = 1; $i <= 3; $i++ ) {
		$title = foody_mod( "feature_{$i}_title" );
		$text  = foody_mod( "feature_{$i}_text" );
		if ( ! $title && ! $text ) {
			continue;
		}
		$items[] = array(
			'img'      => foody_img( "feature_{$i}_image", "icon-{$i}.png" ),
			'title'    => $title,
			'text'     => $text,
			'btn_text' => __( 'Read More', 'foody' ),
			'url'      => foody_mod( "feature_{$i}_url" ),
		);
	}
	return $items;
}

/**
 * Brand text with the template's coloured letters (F<span>oo</span>dy).
 */
function foody_brand_text() {
	$name = trim( (string) foody_mod( 'brand_name' ) );
	if ( '' === $name ) {
		$name = get_bloginfo( 'name' );
	}
	if ( mb_strlen( $name ) > 3 ) {
		return esc_html( mb_substr( $name, 0, 1 ) ) . '<span class="text-secondary">' . esc_html( mb_substr( $name, 1, 2 ) ) . '</span>' . esc_html( mb_substr( $name, 3 ) );
	}
	return esc_html( $name );
}

/**
 * Inner content of the navbar brand: uploaded logo, or the text logo.
 */
function foody_brand_html() {
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		return wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'img-fluid', 'style' => 'max-height:52px;width:auto;' ) );
	}
	return '<h1 class="fw-bold text-primary m-0">' . foody_brand_text() . '</h1>';
}

/**
 * Social links in the order they appear in the template.
 * Returns [ [icon, url, name], ... ] only for those that are filled in.
 */
function foody_socials() {
	$map = array(
		'facebook'  => 'fab fa-facebook-f',
		'twitter'   => 'fab fa-twitter',
		'instagram' => 'fab fa-instagram',
		'youtube'   => 'fab fa-youtube',
		'linkedin'  => 'fab fa-linkedin-in',
	);
	$out = array();
	foreach ( $map as $key => $icon ) {
		$url = foody_mod( 'social_' . $key );
		if ( $url ) {
			$out[] = array( 'icon' => $icon, 'url' => $url, 'name' => $key );
		}
	}
	return $out;
}

/**
 * Page header banner with breadcrumb (matches template's .page-header).
 */
function foody_page_header( $title = '', $margin_bottom = 'mb-5' ) {
	if ( '' === $title ) {
		$title = get_the_title();
	}
	$bg_url = foody_mod( 'page_header_image' );
	$style  = $bg_url ? ' style="background-image:url(\'' . esc_url( $bg_url ) . '\');"' : '';
	?>
	<div class="container-fluid page-header <?php echo esc_attr( $margin_bottom ); ?> wow fadeIn" data-wow-delay="0.1s"<?php echo $style; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<div class="container">
			<h1 class="display-3 mb-3 animated slideInDown"><?php echo wp_kses_post( $title ); ?></h1>
			<?php foody_breadcrumb( $title ); ?>
		</div>
	</div>
	<?php
}

function foody_breadcrumb( $title ) {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		woocommerce_breadcrumb( array(
			'delimiter'   => '',
			'wrap_before' => '<nav aria-label="breadcrumb animated slideInDown"><ol class="breadcrumb mb-0">',
			'wrap_after'  => '</ol></nav>',
			'before'      => '<li class="breadcrumb-item">',
			'after'       => '</li>',
		) );
		return;
	}

	echo '<nav aria-label="breadcrumb animated slideInDown"><ol class="breadcrumb mb-0">';
	echo '<li class="breadcrumb-item"><a class="text-body" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'foody' ) . '</a></li>';
	if ( is_singular( 'post' ) ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$blog    = $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
		echo '<li class="breadcrumb-item"><a class="text-body" href="' . esc_url( $blog ) . '">' . esc_html__( 'Blog', 'foody' ) . '</a></li>';
	} elseif ( is_page() && wp_get_post_parent_id( get_the_ID() ) ) {
		$parent_id = wp_get_post_parent_id( get_the_ID() );
		echo '<li class="breadcrumb-item"><a class="text-body" href="' . esc_url( get_permalink( $parent_id ) ) . '">' . esc_html( get_the_title( $parent_id ) ) . '</a></li>';
	}
	echo '<li class="breadcrumb-item text-dark active" aria-current="page">' . wp_kses_post( wp_strip_all_tags( $title ) ) . '</li>';
	echo '</ol></nav>';
}

/**
 * Turn paginate_links( type => array ) into Bootstrap pagination.
 */
function foody_render_pagination( $links ) {
	if ( empty( $links ) || ! is_array( $links ) ) {
		return;
	}
	echo '<nav class="mt-5" aria-label="' . esc_attr__( 'Pagination', 'foody' ) . '"><ul class="pagination justify-content-center flex-wrap">';
	foreach ( $links as $link ) {
		$li = 'page-item';
		if ( false !== strpos( $link, 'current' ) ) {
			$li .= ' active';
		} elseif ( false !== strpos( $link, 'dots' ) ) {
			$li .= ' disabled';
		}
		$link = preg_replace( '/class="[^"]*"/', 'class="page-link"', $link, 1 );
		echo '<li class="' . esc_attr( $li ) . '">' . $link . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul></nav>';
}

function foody_posts_pagination() {
	global $wp_query;
	$links = paginate_links( array(
		'type'      => 'array',
		'prev_text' => '<i class="fa fa-angle-left"></i>',
		'next_text' => '<i class="fa fa-angle-right"></i>',
		'total'     => $wp_query->max_num_pages,
		'current'   => max( 1, get_query_var( 'paged' ) ),
	) );
	foody_render_pagination( $links );
}

/**
 * Small toast shown after the contact / newsletter forms redirect back.
 */
function foody_flash_notice() {
	if ( empty( $_GET['foody_msg'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$msgs = array(
		'contact_ok'   => array( 'success', __( 'Thank you! Your message has been received and saved.', 'foody' ) ),
		'contact_err'  => array( 'danger', __( 'Please fill in your name, a valid email and a message.', 'foody' ) ),
		'contact_fail' => array( 'danger', __( 'Sorry, we could not send your message. Please try again later.', 'foody' ) ),
		'wait'         => array( 'warning', __( 'Please wait a few seconds before sending again.', 'foody' ) ),
		'nl_ok'        => array( 'success', __( 'Thanks for subscribing to our newsletter!', 'foody' ) ),
		'nl_dup'       => array( 'info', __( 'You are already subscribed to our newsletter.', 'foody' ) ),
		'nl_err'       => array( 'danger', __( 'Please enter a valid email address.', 'foody' ) ),
		'err'          => array( 'danger', __( 'Security check failed. Please reload the page and try again.', 'foody' ) ),
	);
	$key = sanitize_key( wp_unslash( $_GET['foody_msg'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $msgs[ $key ] ) ) {
		return;
	}
	printf(
		'<div id="foodyFlash" class="alert alert-%1$s shadow position-fixed bottom-0 start-0 m-4" style="z-index:1080;max-width:90vw" role="alert">%2$s</div>',
		esc_attr( $msgs[ $key ][0] ),
		esc_html( $msgs[ $key ][1] )
	);
}

/**
 * Menu shown until the admin builds one in Appearance -> Menus.
 */
function foody_menu_fallback() {
	echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="nav-item nav-link' . ( is_front_page() ? ' active' : '' ) . '">' . esc_html__( 'Home', 'foody' ) . '</a>';
	echo '<a href="' . esc_url( foody_page_url( 'template-about.php', 'about' ) ) . '" class="nav-item nav-link' . ( is_page_template( 'template-about.php' ) ? ' active' : '' ) . '">' . esc_html__( 'About Us', 'foody' ) . '</a>';
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		echo '<a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '" class="nav-item nav-link' . ( function_exists( 'is_shop' ) && is_shop() ? ' active' : '' ) . '">' . esc_html__( 'Products', 'foody' ) . '</a>';
	}
	$blog_id = (int) get_option( 'page_for_posts' );
	echo '<div class="nav-item dropdown">';
	echo '<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">' . esc_html__( 'Pages', 'foody' ) . '</a>';
	echo '<div class="dropdown-menu m-0">';
	if ( $blog_id ) {
		echo '<a href="' . esc_url( get_permalink( $blog_id ) ) . '" class="dropdown-item">' . esc_html__( 'Blog Grid', 'foody' ) . '</a>';
	}
	echo '<a href="' . esc_url( foody_page_url( 'template-feature.php', 'features' ) ) . '" class="dropdown-item">' . esc_html__( 'Our Features', 'foody' ) . '</a>';
	echo '<a href="' . esc_url( foody_page_url( 'template-testimonial.php', 'testimonials' ) ) . '" class="dropdown-item">' . esc_html__( 'Testimonial', 'foody' ) . '</a>';
	echo '</div></div>';
	echo '<a href="' . esc_url( foody_page_url( 'template-contact.php', 'contact' ) ) . '" class="nav-item nav-link' . ( is_page_template( 'template-contact.php' ) ? ' active' : '' ) . '">' . esc_html__( 'Contact Us', 'foody' ) . '</a>';
}
