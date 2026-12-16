<?php
get_header();
the_post();
foody_page_header( get_the_title() );
?>

<div class="container-xxl py-5">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-9">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-4"><?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?></div>
				<?php endif; ?>
				<div class="text-muted border-bottom pb-3 mb-4">
					<small class="me-3"><i class="fa fa-user text-primary me-2"></i><?php the_author(); ?></small>
					<small class="me-3"><i class="fa fa-calendar text-primary me-2"></i><?php echo esc_html( get_the_date() ); ?></small>
					<?php if ( has_category() ) : ?>
						<small class="me-3"><i class="fa fa-folder text-primary me-2"></i><?php the_category( ', ' ); ?></small>
					<?php endif; ?>
				</div>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<?php the_tags( '<div class="mt-4 text-muted"><i class="fa fa-tags text-primary me-2"></i>', ', ', '</div>' ); ?>
				<div class="d-flex justify-content-between mt-5">
					<div><?php previous_post_link( '%link', '<i class="fa fa-angle-left me-2"></i>%title' ); ?></div>
					<div class="text-end"><?php next_post_link( '%link', '%title<i class="fa fa-angle-right ms-2"></i>' ); ?></div>
				</div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
