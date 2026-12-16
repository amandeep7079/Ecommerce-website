<?php
/**
 * Home page – all sections are driven by Admin CPTs + Foody Settings + WooCommerce data.
 */
get_header();

$slides = foody_hero_slides();
?>

	<!-- Carousel Start -->
	<?php if ( $slides ) : ?>
	<div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
		<div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
			<div class="carousel-inner">
				<?php foreach ( $slides as $i => $slide ) : ?>
					<div class="carousel-item<?php echo 0 === $i ? ' active' : ''; ?>">
						<img class="w-100" src="<?php echo esc_url( $slide['img'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>">
						<div class="carousel-caption">
							<div class="container">
								<div class="row justify-content-start">
									<div class="col-lg-7">
										<?php if ( $slide['title'] ) : ?>
											<h1 class="display-2 mb-5 animated slideInDown"><?php echo esc_html( $slide['title'] ); ?></h1>
										<?php endif; ?>
										<?php if ( $slide['b1t'] && $slide['b1u'] ) : ?>
											<a href="<?php echo esc_url( $slide['b1u'] ); ?>" class="btn btn-primary rounded-pill py-sm-3 px-sm-5"><?php echo esc_html( $slide['b1t'] ); ?></a>
										<?php endif; ?>
										<?php if ( $slide['b2t'] && $slide['b2u'] ) : ?>
											<a href="<?php echo esc_url( $slide['b2u'] ); ?>" class="btn btn-secondary rounded-pill py-sm-3 px-sm-5 ms-3"><?php echo esc_html( $slide['b2t'] ); ?></a>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?>
				<button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="visually-hidden"><?php esc_html_e( 'Previous', 'foody' ); ?></span>
				</button>
				<button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="visually-hidden"><?php esc_html_e( 'Next', 'foody' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>
	<?php else : ?>
		<div style="height:140px"></div>
	<?php endif; ?>
	<!-- Carousel End -->


	<?php
	if ( foody_mod( 'about_show' ) ) {
		get_template_part( 'template-parts/section', 'about' );
	}

	if ( foody_mod( 'features_show' ) ) {
		get_template_part( 'template-parts/section', 'features', array( 'margin' => 'my-5' ) );
	}
	?>


	<?php if ( foody_mod( 'products_show' ) && class_exists( 'WooCommerce' ) ) : ?>
	<!-- Product Start -->
	<?php
	$count = max( 1, (int) foody_mod( 'products_count' ) );
	$terms = foody_home_product_terms();
	?>
	<div class="container-xxl py-5">
		<div class="container">
			<div class="row g-0 gx-5 align-items-end">
				<div class="col-lg-6">
					<div class="section-header text-start mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
						<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'products_title' ) ); ?></h1>
						<p><?php echo esc_html( foody_mod( 'products_text' ) ); ?></p>
					</div>
				</div>
				<?php if ( $terms ) : ?>
					<div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
						<ul class="nav nav-pills d-inline-flex justify-content-end mb-5">
							<?php foreach ( $terms as $i => $term ) : ?>
								<li class="nav-item me-2">
									<a class="btn btn-outline-primary border-2<?php echo 0 === $i ? ' active' : ''; ?>" data-bs-toggle="pill" href="#tab-<?php echo (int) $term->term_id; ?>"><?php echo esc_html( $term->name ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $terms ) : ?>
				<div class="tab-content">
					<?php foreach ( $terms as $i => $term ) : ?>
						<div id="tab-<?php echo (int) $term->term_id; ?>" class="tab-pane fade show p-0<?php echo 0 === $i ? ' active' : ''; ?>">
							<div class="row g-4">
								<?php
								wc_set_loop_prop( 'foody_nowow', 0 !== $i );
								$q = foody_home_products_query( $term->term_id, $count );
								while ( $q->have_posts() ) {
									$q->the_post();
									wc_get_template_part( 'content', 'product' );
								}
								wp_reset_postdata();
								wc_reset_loop();
								?>
								<div class="col-12 text-center">
									<a class="btn btn-primary rounded-pill py-3 px-5" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( foody_mod( 'products_btn_text' ) ); ?></a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="row g-4">
					<?php
					$q = foody_home_products_query( 0, $count );
					if ( $q->have_posts() ) {
						while ( $q->have_posts() ) {
							$q->the_post();
							wc_get_template_part( 'content', 'product' );
						}
						wp_reset_postdata();
						wc_reset_loop();
					} elseif ( current_user_can( 'edit_products' ) ) {
						echo '<div class="col-12 text-center text-muted">' . esc_html__( 'No products yet – add some in WooCommerce → Products.', 'foody' ) . '</div>';
					}
					?>
					<div class="col-12 text-center">
						<a class="btn btn-primary rounded-pill py-3 px-5" href="<?php echo esc_url( foody_shop_url() ); ?>"><?php echo esc_html( foody_mod( 'products_btn_text' ) ); ?></a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<!-- Product End -->
	<?php endif; ?>


	<?php
	if ( foody_mod( 'cta_show' ) ) {
		get_template_part( 'template-parts/section', 'cta' );
	}

	if ( foody_mod( 'highlights_show' ) ) {
		get_template_part( 'template-parts/section', 'highlights' );
	}

	if ( foody_mod( 'testimonials_show' ) ) {
		get_template_part( 'template-parts/section', 'testimonials', array( 'margin' => 'mb-5' ) );
	}
	?>


	<?php
	if ( foody_mod( 'blog_show' ) ) :
		$bq = new WP_Query( array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) );
		if ( $bq->have_posts() ) :
			?>
	<!-- Blog Start -->
	<div class="container-xxl py-5">
		<div class="container">
			<div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
				<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'blog_title' ) ); ?></h1>
				<p><?php echo esc_html( foody_mod( 'blog_text' ) ); ?></p>
			</div>
			<div class="row g-4">
				<?php
				$i = 0;
				while ( $bq->have_posts() ) {
					$bq->the_post();
					get_template_part( 'template-parts/post-card', null, array( 'delay' => ( 0.1 + 0.2 * $i ) . 's' ) );
					$i++;
				}
				?>
			</div>
		</div>
	</div>
	<!-- Blog End -->
			<?php
		endif;
		wp_reset_postdata();
	endif;
	?>

<?php
get_footer();
