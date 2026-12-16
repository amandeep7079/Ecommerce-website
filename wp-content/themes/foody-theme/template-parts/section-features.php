<?php
/**
 * Features section – shared between Home, About Us, and Our Features pages.
 * Driven by Features CPT (foody_feature), with Customizer fallback.
 * Optional $args: ['margin' => 'my-5']
 */
defined( 'ABSPATH' ) || exit;

$features = foody_features();
if ( empty( $features ) ) {
	return;
}
$margin = isset( $args['margin'] ) ? $args['margin'] : 'my-5';
?>
<!-- Feature Start -->
<div class="container-fluid bg-light bg-icon <?php echo esc_attr( $margin ); ?> py-6">
	<div class="container">
		<div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
			<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'features_title' ) ); ?></h1>
			<p><?php echo esc_html( foody_mod( 'features_text' ) ); ?></p>
		</div>
		<div class="row g-4">
			<?php foreach ( $features as $i => $item ) : ?>
				<div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo esc_attr( 0.1 + 0.2 * ( $i % 3 ) ); ?>s">
					<div class="bg-white text-center h-100 p-4 p-xl-5">
						<img class="img-fluid mb-4" src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
						<h4 class="mb-3"><?php echo esc_html( $item['title'] ); ?></h4>
						<p class="mb-4"><?php echo esc_html( $item['text'] ); ?></p>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							<a class="btn btn-outline-primary border-2 py-2 px-4 rounded-pill" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['btn_text'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<!-- Feature End -->
