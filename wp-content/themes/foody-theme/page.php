<?php
/**
 * Default page template (also used for Cart, Checkout and My Account pages).
 */
get_header();
the_post();
foody_page_header( get_the_title() );
?>

<div class="container-xxl py-5">
	<div class="container">
		<?php
		if ( function_exists( 'foody_shipping_notice_banner' ) && ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) ) ) {
			foody_shipping_notice_banner();
		}
		?>
		<div class="entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
</div>

<?php
get_footer();
