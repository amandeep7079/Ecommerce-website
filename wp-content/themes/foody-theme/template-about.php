<?php
/**
 * Template Name: About Us
 */
get_header();
the_post();
foody_page_header( get_the_title() );

$extra = '';
if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) {
	$extra = apply_filters( 'the_content', get_the_content() );
}

get_template_part( 'template-parts/section', 'about', array(
	'hide_btn'      => true,
	'extra_content' => $extra,
) );

get_template_part( 'template-parts/section', 'cta' );

get_template_part( 'template-parts/section', 'features', array( 'margin' => '' ) );

get_footer();
