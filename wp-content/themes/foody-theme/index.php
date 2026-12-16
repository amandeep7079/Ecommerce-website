<?php
/**
 * Blog index, archives and search results (matches blog.html with section header & Load More).
 */
get_header();

if ( is_home() && ! is_front_page() ) {
	$title = get_the_title( (int) get_option( 'page_for_posts' ) );
} elseif ( is_search() ) {
	/* translators: search query */
	$title = sprintf( __( 'Search: %s', 'foody' ), get_search_query() );
} elseif ( is_archive() ) {
	$title = get_the_archive_title();
} else {
	$title = __( 'Blog Grid', 'foody' );
}
foody_page_header( $title, '' );

global $wp_query;
$current_page = max( 1, (int) get_query_var( 'paged' ) );
$has_more     = $current_page < (int) $wp_query->max_num_pages;
$cat_id       = is_category() ? (int) get_queried_object_id() : 0;
$search_q     = is_search() ? get_search_query() : '';
?>

<div class="container-xxl py-6">
	<div class="container">
		<?php if ( ! is_search() ) : ?>
		<div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
			<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'blog_title' ) ); ?></h1>
			<p><?php echo esc_html( foody_mod( 'blog_text' ) ); ?></p>
		</div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="row g-4" id="foodyBlogGrid">
				<?php
				$i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card', null, array( 'delay' => ( 0.1 + 0.2 * ( $i % 3 ) ) . 's' ) );
					$i++;
				endwhile;
				?>
			</div>
			<?php if ( $has_more ) : ?>
				<div class="text-center mt-5 wow fadeInUp" data-wow-delay="0.1s" id="foodyBlogLoadMoreWrap">
					<button type="button"
						id="foodyBlogLoadMore"
						class="btn btn-primary rounded-pill py-3 px-5"
						data-next="<?php echo esc_attr( $current_page + 1 ); ?>"
						data-cat="<?php echo esc_attr( $cat_id ); ?>"
						data-search="<?php echo esc_attr( $search_q ); ?>">
						<?php echo esc_html( foody_mod( 'blog_load_more_text' ) ); ?>
					</button>
				</div>
				<noscript><?php foody_posts_pagination(); ?></noscript>
			<?php endif; ?>
		<?php else : ?>
			<div class="text-center py-5">
				<h3 class="mb-3"><?php echo esc_html( foody_mod( 'blog_empty_title' ) ); ?></h3>
				<p class="mb-4"><?php echo esc_html( foody_mod( 'blog_empty_text' ) ); ?></p>
				<form role="search" method="get" class="mx-auto position-relative" style="max-width:420px" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="search" class="form-control py-3 ps-4 pe-5" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
					<button class="btn btn-primary position-absolute top-0 end-0 mt-2 me-2" type="submit"><i class="fa fa-search"></i></button>
				</form>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
get_footer();
