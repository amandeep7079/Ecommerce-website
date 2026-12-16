<?php
/**
 * Template Name: Testimonial
 */
get_header();
the_post();
foody_page_header( get_the_title(), '' );

get_template_part( 'template-parts/section', 'testimonials', array( 'margin' => '' ) );

if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) :
	?>
	<div class="container-xxl py-5">
		<div class="container">
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
	</div>
	<?php
endif;

get_footer();
