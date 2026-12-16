<?php
defined( 'ABSPATH' ) || exit;

/**
 * Where form emails go: Theme Settings recipient, else the site admin.
 */
function foody_mail_recipient() {
	$to = foody_mod( 'contact_form_to' );
	return is_email( $to ) ? $to : get_option( 'admin_email' );
}

function foody_form_redirect( $msg ) {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'foody_msg', $back );
	wp_safe_redirect( add_query_arg( 'foody_msg', $msg, $back ) );
	exit;
}

function foody_rate_limited() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'foody_rl_' . md5( $ip );
	if ( get_transient( $key ) ) {
		return true;
	}
	set_transient( $key, 1, 15 );
	return false;
}

/**
 * Contact form: saves submission to Contact Inquiries CPT + sends email.
 */
function foody_handle_contact() {
	$nonce = isset( $_POST['foody_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['foody_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'foody_contact' ) ) {
		foody_form_redirect( 'err' );
	}
	// Honeypot: bots fill this hidden field.
	if ( ! empty( $_POST['website'] ) ) {
		foody_form_redirect( 'contact_ok' );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		foody_form_redirect( 'contact_err' );
	}
	if ( foody_rate_limited() ) {
		foody_form_redirect( 'wait' );
	}

	$inquiry_subject = $subject ? $subject : __( 'New contact message', 'foody' );
	$post_id         = wp_insert_post( array(
		'post_type'    => 'foody_inquiry',
		'post_status'  => 'publish',
		'post_title'   => $inquiry_subject,
		'post_content' => $message,
	) );

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		update_post_meta( $post_id, '_foody_sender_name', $name );
		update_post_meta( $post_id, '_foody_sender_email', $email );
		update_post_meta( $post_id, '_foody_sender_subject', $inquiry_subject );
		update_post_meta( $post_id, '_foody_sender_ip', $ip );
	}

	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$mail_sb = '[' . $site . '] ' . $inquiry_subject;
	$body    = sprintf( "Name: %s\nEmail: %s\n\n%s", $name, $email, $message );
	$clean   = trim( str_replace( array( '<', '>', ',', '"' ), '', $name ) );
	$headers = array( 'Reply-To: ' . $clean . ' <' . $email . '>' );

	@wp_mail( foody_mail_recipient(), $mail_sb, $body, $headers ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	foody_form_redirect( ( $post_id && ! is_wp_error( $post_id ) ) ? 'contact_ok' : 'contact_fail' );
}
add_action( 'admin_post_nopriv_foody_contact', 'foody_handle_contact' );
add_action( 'admin_post_foody_contact', 'foody_handle_contact' );

/**
 * Footer newsletter box – saves subscriber to Subscribers CPT + emails store owner.
 */
function foody_handle_newsletter() {
	$nonce = isset( $_POST['foody_nl_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['foody_nl_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'foody_newsletter' ) ) {
		foody_form_redirect( 'err' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		foody_form_redirect( 'nl_ok' );
	}
	$email = isset( $_POST['nl_email'] ) ? sanitize_email( wp_unslash( $_POST['nl_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		foody_form_redirect( 'nl_err' );
	}
	if ( foody_rate_limited() ) {
		foody_form_redirect( 'wait' );
	}

	$existing = get_posts( array(
		'post_type'      => 'foody_subscriber',
		'post_status'    => 'publish',
		'title'          => $email,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );

	if ( ! empty( $existing ) ) {
		foody_form_redirect( 'nl_dup' );
	}

	wp_insert_post( array(
		'post_type'   => 'foody_subscriber',
		'post_status' => 'publish',
		'post_title'  => $email,
	) );

	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	@wp_mail( foody_mail_recipient(), '[' . $site . '] New newsletter subscriber', 'New subscriber: ' . $email ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	foody_form_redirect( 'nl_ok' );
}
add_action( 'admin_post_nopriv_foody_newsletter', 'foody_handle_newsletter' );
add_action( 'admin_post_foody_newsletter', 'foody_handle_newsletter' );

/**
 * AJAX "Load More" handler for Blog Grid (matches blog.html).
 */
function foody_ajax_load_posts() {
	check_ajax_referer( 'foody_load_posts', 'nonce' );

	$paged    = isset( $_POST['page'] ) ? max( 1, absint( $_POST['page'] ) ) : 2;
	$per_page = max( 1, (int) foody_mod( 'blog_per_page' ) );
	$cat      = isset( $_POST['cat'] ) ? absint( $_POST['cat'] ) : 0;
	$search   = isset( $_POST['s'] ) ? sanitize_text_field( wp_unslash( $_POST['s'] ) ) : '';

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $per_page,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
	);
	if ( $cat ) {
		$args['cat'] = $cat;
	}
	if ( '' !== $search ) {
		$args['s'] = $search;
	}

	$q = new WP_Query( $args );
	ob_start();
	$i = 0;
	while ( $q->have_posts() ) {
		$q->the_post();
		get_template_part( 'template-parts/post-card', null, array( 'delay' => ( 0.1 + 0.2 * ( $i % 3 ) ) . 's' ) );
		$i++;
	}
	wp_reset_postdata();

	wp_send_json_success( array(
		'html'     => ob_get_clean(),
		'has_more' => $paged < (int) $q->max_num_pages,
		'next'     => $paged + 1,
	) );
}
add_action( 'wp_ajax_foody_load_posts', 'foody_ajax_load_posts' );
add_action( 'wp_ajax_nopriv_foody_load_posts', 'foody_ajax_load_posts' );
