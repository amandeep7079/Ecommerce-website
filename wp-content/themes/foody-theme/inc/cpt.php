<?php
defined( 'ABSPATH' ) || exit;

/**
 * Custom Post Types for fully dynamic admin-managed sections:
 * - foody_slide       : Hero Carousel Slides
 * - foody_feature     : Our Features Cards
 * - foody_testimonial : Customer Reviews
 * - foody_inquiry     : Contact Form Inquiries
 * - foody_subscriber  : Newsletter Subscribers
 */
function foody_register_cpt() {
	register_post_type( 'foody_slide', array(
		'labels'          => array(
			'name'               => __( 'Hero Slides', 'foody' ),
			'singular_name'      => __( 'Hero Slide', 'foody' ),
			'add_new_item'       => __( 'Add New Slide', 'foody' ),
			'edit_item'          => __( 'Edit Slide', 'foody' ),
			'menu_name'          => __( 'Hero Slides', 'foody' ),
			'featured_image'     => __( 'Slide Background Image', 'foody' ),
			'set_featured_image' => __( 'Set slide image', 'foody' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-images-alt2',
		'menu_position'   => 24,
		'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
		'capability_type' => 'post',
	) );

	register_post_type( 'foody_feature', array(
		'labels'          => array(
			'name'               => __( 'Features', 'foody' ),
			'singular_name'      => __( 'Feature', 'foody' ),
			'add_new_item'       => __( 'Add New Feature', 'foody' ),
			'edit_item'          => __( 'Edit Feature', 'foody' ),
			'menu_name'          => __( 'Features', 'foody' ),
			'featured_image'     => __( 'Feature Icon Image', 'foody' ),
			'set_featured_image' => __( 'Set icon image', 'foody' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-star-filled',
		'menu_position'   => 25,
		'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'capability_type' => 'post',
	) );

	register_post_type( 'foody_testimonial', array(
		'labels'          => array(
			'name'          => __( 'Testimonials', 'foody' ),
			'singular_name' => __( 'Testimonial', 'foody' ),
			'add_new_item'  => __( 'Add New Testimonial', 'foody' ),
			'edit_item'     => __( 'Edit Testimonial', 'foody' ),
			'menu_name'     => __( 'Testimonials', 'foody' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-format-quote',
		'menu_position'   => 26,
		'supports'        => array( 'title', 'editor', 'thumbnail' ),
		'capability_type' => 'post',
	) );

	register_post_type( 'foody_inquiry', array(
		'labels'          => array(
			'name'          => __( 'Contact Inquiries', 'foody' ),
			'singular_name' => __( 'Contact Inquiry', 'foody' ),
			'edit_item'     => __( 'View Inquiry', 'foody' ),
			'menu_name'     => __( 'Inquiries', 'foody' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 27,
		'supports'        => array( 'title', 'editor' ),
		'capabilities'    => array(
			'create_posts' => 'do_not_allow',
		),
		'map_meta_cap'    => true,
	) );

	register_post_type( 'foody_subscriber', array(
		'labels'          => array(
			'name'          => __( 'Newsletter Subscribers', 'foody' ),
			'singular_name' => __( 'Subscriber', 'foody' ),
			'add_new_item'  => __( 'Add Subscriber', 'foody' ),
			'menu_name'     => __( 'Subscribers', 'foody' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-groups',
		'menu_position'   => 28,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
	) );
}
add_action( 'init', 'foody_register_cpt' );

/**
 * Meta boxes for Slide, Feature, Testimonial, and Contact Inquiry.
 */
function foody_add_meta_boxes() {
	add_meta_box( 'foody_slide_btns', __( 'Slide Buttons', 'foody' ), 'foody_slide_metabox_html', 'foody_slide', 'normal', 'high' );
	add_meta_box( 'foody_feature_btn', __( 'Feature Button', 'foody' ), 'foody_feature_metabox_html', 'foody_feature', 'side' );
	add_meta_box( 'foody_profession', __( 'Client Details', 'foody' ), 'foody_testimonial_metabox_html', 'foody_testimonial', 'side' );
	add_meta_box( 'foody_inquiry_meta', __( 'Sender Details', 'foody' ), 'foody_inquiry_metabox_html', 'foody_inquiry', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'foody_add_meta_boxes' );

function foody_slide_metabox_html( $post ) {
	wp_nonce_field( 'foody_slide_save', 'foody_slide_nonce' );
	$b1t = get_post_meta( $post->ID, '_foody_btn1_text', true );
	$b1u = get_post_meta( $post->ID, '_foody_btn1_url', true );
	$b2t = get_post_meta( $post->ID, '_foody_btn2_text', true );
	$b2u = get_post_meta( $post->ID, '_foody_btn2_url', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="foody_btn1_text"><?php esc_html_e( 'Button 1 Text (Primary)', 'foody' ); ?></label></th>
			<td><input type="text" class="regular-text" id="foody_btn1_text" name="foody_btn1_text" value="<?php echo esc_attr( $b1t ); ?>" placeholder="Products"></td>
		</tr>
		<tr>
			<th><label for="foody_btn1_url"><?php esc_html_e( 'Button 1 URL', 'foody' ); ?></label></th>
			<td><input type="url" class="large-text" id="foody_btn1_url" name="foody_btn1_url" value="<?php echo esc_attr( $b1u ); ?>"></td>
		</tr>
		<tr>
			<th><label for="foody_btn2_text"><?php esc_html_e( 'Button 2 Text (Secondary)', 'foody' ); ?></label></th>
			<td><input type="text" class="regular-text" id="foody_btn2_text" name="foody_btn2_text" value="<?php echo esc_attr( $b2t ); ?>" placeholder="Services"></td>
		</tr>
		<tr>
			<th><label for="foody_btn2_url"><?php esc_html_e( 'Button 2 URL', 'foody' ); ?></label></th>
			<td><input type="url" class="large-text" id="foody_btn2_url" name="foody_btn2_url" value="<?php echo esc_attr( $b2u ); ?>"></td>
		</tr>
	</table>
	<p class="description"><?php esc_html_e( 'Set the slide background image under "Slide Background Image", and use Order under Page Attributes to sort slides.', 'foody' ); ?></p>
	<?php
}

function foody_feature_metabox_html( $post ) {
	wp_nonce_field( 'foody_feature_save', 'foody_feature_nonce' );
	$bt = get_post_meta( $post->ID, '_foody_btn_text', true );
	$bu = get_post_meta( $post->ID, '_foody_btn_url', true );
	?>
	<p><label for="foody_f_btn_text"><?php esc_html_e( 'Button Text', 'foody' ); ?></label></p>
	<input type="text" class="widefat" id="foody_f_btn_text" name="foody_btn_text" value="<?php echo esc_attr( $bt ); ?>" placeholder="Read More">
	<p><label for="foody_f_btn_url"><?php esc_html_e( 'Button URL (empty = hide button)', 'foody' ); ?></label></p>
	<input type="url" class="widefat" id="foody_f_btn_url" name="foody_btn_url" value="<?php echo esc_attr( $bu ); ?>">
	<?php
}

function foody_testimonial_metabox_html( $post ) {
	wp_nonce_field( 'foody_profession', 'foody_profession_nonce' );
	$val = get_post_meta( $post->ID, '_foody_profession', true );
	echo '<p><label for="foody_profession">' . esc_html__( 'Profession / City', 'foody' ) . '</label></p>';
	echo '<input type="text" class="widefat" id="foody_profession" name="foody_profession" value="' . esc_attr( $val ) . '">';
	echo '<p class="description">' . esc_html__( 'Title = client name, content = review, featured image = photo.', 'foody' ) . '</p>';
}

function foody_inquiry_metabox_html( $post ) {
	$name  = get_post_meta( $post->ID, '_foody_sender_name', true );
	$email = get_post_meta( $post->ID, '_foody_sender_email', true );
	$subj  = get_post_meta( $post->ID, '_foody_sender_subject', true );
	$ip    = get_post_meta( $post->ID, '_foody_sender_ip', true );
	echo '<p><strong>' . esc_html__( 'Name:', 'foody' ) . '</strong><br>' . esc_html( $name ) . '</p>';
	echo '<p><strong>' . esc_html__( 'Email:', 'foody' ) . '</strong><br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p>';
	if ( $subj ) {
		echo '<p><strong>' . esc_html__( 'Subject:', 'foody' ) . '</strong><br>' . esc_html( $subj ) . '</p>';
	}
	if ( $ip ) {
		echo '<p><strong>' . esc_html__( 'IP Address:', 'foody' ) . '</strong><br>' . esc_html( $ip ) . '</p>';
	}
}

/**
 * Save meta boxes.
 */
function foody_save_cpt_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$type = get_post_type( $post_id );

	if ( 'foody_slide' === $type && isset( $_POST['foody_slide_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['foody_slide_nonce'] ) ), 'foody_slide_save' ) ) {
		foreach ( array( 'btn1_text' => 'sanitize_text_field', 'btn1_url' => 'esc_url_raw', 'btn2_text' => 'sanitize_text_field', 'btn2_url' => 'esc_url_raw' ) as $k => $fn ) {
			if ( isset( $_POST[ 'foody_' . $k ] ) ) {
				update_post_meta( $post_id, '_foody_' . $k, call_user_func( $fn, wp_unslash( $_POST[ 'foody_' . $k ] ) ) );
			}
		}
	}

	if ( 'foody_feature' === $type && isset( $_POST['foody_feature_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['foody_feature_nonce'] ) ), 'foody_feature_save' ) ) {
		if ( isset( $_POST['foody_btn_text'] ) ) {
			update_post_meta( $post_id, '_foody_btn_text', sanitize_text_field( wp_unslash( $_POST['foody_btn_text'] ) ) );
		}
		if ( isset( $_POST['foody_btn_url'] ) ) {
			update_post_meta( $post_id, '_foody_btn_url', esc_url_raw( wp_unslash( $_POST['foody_btn_url'] ) ) );
		}
	}

	if ( 'foody_testimonial' === $type && isset( $_POST['foody_profession_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['foody_profession_nonce'] ) ), 'foody_profession' ) ) {
		if ( isset( $_POST['foody_profession'] ) ) {
			update_post_meta( $post_id, '_foody_profession', sanitize_text_field( wp_unslash( $_POST['foody_profession'] ) ) );
		}
	}
}
add_action( 'save_post', 'foody_save_cpt_meta' );

/**
 * Custom admin list columns for better visibility.
 */
add_filter( 'manage_foody_slide_posts_columns', function ( $cols ) {
	return array(
		'cb'       => $cols['cb'],
		'thumb'    => __( 'Image', 'foody' ),
		'title'    => __( 'Heading', 'foody' ),
		'order'    => __( 'Order', 'foody' ),
		'date'     => $cols['date'],
	);
} );
add_action( 'manage_foody_slide_posts_custom_column', function ( $col, $post_id ) {
	if ( 'thumb' === $col ) {
		echo get_the_post_thumbnail( $post_id, array( 80, 45 ) );
	} elseif ( 'order' === $col ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}, 10, 2 );

add_filter( 'manage_foody_feature_posts_columns', function ( $cols ) {
	return array(
		'cb'    => $cols['cb'],
		'thumb' => __( 'Icon', 'foody' ),
		'title' => __( 'Title', 'foody' ),
		'order' => __( 'Order', 'foody' ),
		'date'  => $cols['date'],
	);
} );
add_action( 'manage_foody_feature_posts_custom_column', function ( $col, $post_id ) {
	if ( 'thumb' === $col ) {
		echo get_the_post_thumbnail( $post_id, array( 40, 40 ) );
	} elseif ( 'order' === $col ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}, 10, 2 );

add_filter( 'manage_foody_testimonial_posts_columns', function ( $cols ) {
	return array(
		'cb'         => $cols['cb'],
		'thumb'      => __( 'Photo', 'foody' ),
		'title'      => __( 'Client Name', 'foody' ),
		'profession' => __( 'Profession / City', 'foody' ),
		'date'       => $cols['date'],
	);
} );
add_action( 'manage_foody_testimonial_posts_custom_column', function ( $col, $post_id ) {
	if ( 'thumb' === $col ) {
		echo get_the_post_thumbnail( $post_id, array( 45, 45 ) );
	} elseif ( 'profession' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_foody_profession', true ) );
	}
}, 10, 2 );

add_filter( 'manage_foody_inquiry_posts_columns', function ( $cols ) {
	return array(
		'cb'      => $cols['cb'],
		'title'   => __( 'Subject', 'foody' ),
		'sender'  => __( 'Name', 'foody' ),
		'email'   => __( 'Email', 'foody' ),
		'date'    => $cols['date'],
	);
} );
add_action( 'manage_foody_inquiry_posts_custom_column', function ( $col, $post_id ) {
	if ( 'sender' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_foody_sender_name', true ) );
	} elseif ( 'email' === $col ) {
		$em = get_post_meta( $post_id, '_foody_sender_email', true );
		echo '<a href="mailto:' . esc_attr( $em ) . '">' . esc_html( $em ) . '</a>';
	}
}, 10, 2 );

/**
 * Add CSV export button on Newsletter Subscribers list screen.
 */
add_action( 'manage_posts_extra_tablenav', function ( $which ) {
	$screen = get_current_screen();
	if ( 'top' === $which && $screen && 'foody_subscriber' === $screen->post_type ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=foody_export_subscribers' ), 'foody_export_subs' );
		echo '<div class="alignleft actions"><a href="' . esc_url( $url ) . '" class="button button-secondary">' . esc_html__( 'Export CSV', 'foody' ) . '</a></div>';
	}
} );

add_action( 'admin_post_foody_export_subscribers', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'foody_export_subs' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'foody' ) );
	}
	$posts = get_posts( array(
		'post_type'      => 'foody_subscriber',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
	) );
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=foody-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'Email', 'Subscribed Date' ) );
	foreach ( $posts as $p ) {
		fputcsv( $out, array( $p->post_title, $p->post_date ) );
	}
	fclose( $out );
	exit;
} );
