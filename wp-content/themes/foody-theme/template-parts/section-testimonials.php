<?php
/**
 * Customer Review (Testimonials) Owl Carousel – shared between Home, Testimonial, and Shop pages.
 * Optional $args: ['margin' => 'mb-5']
 */
defined( 'ABSPATH' ) || exit;

$tq = new WP_Query( array(
	'post_type'              => 'foody_testimonial',
	'post_status'            => 'publish',
	'posts_per_page'         => 12,
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
) );

if ( ! $tq->have_posts() ) {
	return;
}

$margin = isset( $args['margin'] ) ? $args['margin'] : 'mb-5';
?>
<!-- Testimonial Start -->
<div class="container-fluid bg-light bg-icon py-6 <?php echo esc_attr( $margin ); ?>">
	<div class="container">
		<div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
			<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'testimonials_title' ) ); ?></h1>
			<p><?php echo esc_html( foody_mod( 'testimonials_text' ) ); ?></p>
		</div>
		<div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
			<?php
			while ( $tq->have_posts() ) :
				$tq->the_post();
				?>
				<div class="testimonial-item position-relative bg-white p-5 mt-4">
					<i class="fa fa-quote-left fa-3x text-primary position-absolute top-0 start-0 mt-n4 ms-5"></i>
					<p class="mb-4"><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></p>
					<div class="d-flex align-items-center">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'thumbnail', array( 'class' => 'flex-shrink-0 rounded-circle' ) );
						} else {
							echo '<span class="flex-shrink-0 rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width:60px;height:60px"><i class="fa fa-user text-primary"></i></span>';
						}
						?>
						<div class="ms-3">
							<h5 class="mb-1"><?php the_title(); ?></h5>
							<span><?php echo esc_html( get_post_meta( get_the_ID(), '_foody_profession', true ) ); ?></span>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
<!-- Testimonial End -->
<?php
wp_reset_postdata();
