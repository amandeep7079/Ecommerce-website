<?php
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="mt-5">
	<?php if ( have_comments() ) : ?>
		<h4 class="mb-4">
			<?php
			/* translators: number of comments */
			printf( esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'foody' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h4>
		<ol class="list-unstyled">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'class_submit' => 'btn btn-primary rounded-pill py-2 px-4',
	) );
	?>
</div>
