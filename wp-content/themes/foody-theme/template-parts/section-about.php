<?php
/**
 * About section – shared between Home and About Us page.
 * Optional $args: ['hide_btn' => bool, 'extra_content' => string]
 */
defined( 'ABSPATH' ) || exit;

$hide_btn      = ! empty( $args['hide_btn'] );
$extra_content = isset( $args['extra_content'] ) ? $args['extra_content'] : '';
$points        = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) foody_mod( 'about_points' ) ) ) );
?>
<!-- About Start -->
<div class="container-xxl py-5">
	<div class="container">
		<div class="row g-5 align-items-center">
			<div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
				<div class="about-img position-relative overflow-hidden p-5 pe-0">
					<img class="img-fluid w-100" src="<?php echo esc_url( foody_img( 'about_image', 'about.jpg' ) ); ?>" alt="<?php echo esc_attr( foody_mod( 'about_title' ) ); ?>">
				</div>
			</div>
			<div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
				<h1 class="display-5 mb-4"><?php echo esc_html( foody_mod( 'about_title' ) ); ?></h1>
				<p class="mb-4"><?php echo esc_html( foody_mod( 'about_text' ) ); ?></p>
				<?php foreach ( $points as $point ) : ?>
					<p><i class="fa fa-check text-primary me-3"></i><?php echo esc_html( $point ); ?></p>
				<?php endforeach; ?>
				<?php if ( $extra_content ) : ?>
					<div class="entry-content mt-3"><?php echo $extra_content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endif; ?>
				<?php if ( ! $hide_btn && foody_mod( 'about_btn_text' ) && foody_mod( 'about_btn_url' ) ) : ?>
					<a class="btn btn-primary rounded-pill py-3 px-5 mt-3" href="<?php echo esc_url( foody_mod( 'about_btn_url' ) ); ?>"><?php echo esc_html( foody_mod( 'about_btn_text' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<!-- About End -->
