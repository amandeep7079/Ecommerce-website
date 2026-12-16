<?php
/**
 * Blog card (same look as the template's blog grid).
 * Expects $args['delay'] optionally.
 */
$delay = isset( $args['delay'] ) ? $args['delay'] : '0.1s';
?>
<div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo esc_attr( $delay ); ?>">
	<a href="<?php the_permalink(); ?>" class="d-block overflow-hidden">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'foody-blog', array( 'class' => 'img-fluid w-100' ) );
		} else {
			echo '<img class="img-fluid w-100" src="' . esc_url( foody_asset( 'img/blog-' . ( ( get_the_ID() % 3 ) + 1 ) . '.jpg' ) ) . '" alt="">';
		}
		?>
	</a>
	<div class="bg-light p-4">
		<a class="d-block h5 lh-base mb-4" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		<div class="text-muted border-top pt-4">
			<small class="me-3"><i class="fa fa-user text-primary me-2"></i><?php the_author(); ?></small>
			<small class="me-3"><i class="fa fa-calendar text-primary me-2"></i><?php echo esc_html( get_the_date() ); ?></small>
		</div>
	</div>
</div>
