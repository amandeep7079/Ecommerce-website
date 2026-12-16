<?php
/**
 * Why Choose Us / Farm-to-Table Highlights section – managed from Foody Settings & Customizer.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- Highlights Start -->
<div class="container-xxl py-5">
	<div class="container">
		<div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 540px;">
			<h1 class="display-5 mb-3"><?php echo esc_html( foody_mod( 'highlights_title' ) ); ?></h1>
			<p><?php echo esc_html( foody_mod( 'highlights_text' ) ); ?></p>
		</div>
		<div class="row g-4">
			<?php
			for ( $i = 1; $i <= 4; $i++ ) :
				$num   = foody_mod( "highlight_{$i}_number" );
				$title = foody_mod( "highlight_{$i}_title" );
				$text  = foody_mod( "highlight_{$i}_text" );
				$icon  = foody_mod( "highlight_{$i}_icon" );
				if ( ! $num && ! $title && ! $text ) {
					continue;
				}
				?>
				<div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="<?php echo esc_attr( 0.1 + 0.15 * ( $i - 1 ) ); ?>s">
					<div class="bg-light text-center h-100 p-4 rounded-3 border border-light shadow-sm">
						<div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white mb-3" style="width: 64px; height: 64px; font-size: 1.5rem;">
							<i class="<?php echo esc_attr( $icon ? $icon : 'fa fa-leaf' ); ?>"></i>
						</div>
						<?php if ( $num ) : ?>
							<h2 class="text-secondary fw-bold mb-2"><?php echo esc_html( $num ); ?></h2>
						<?php endif; ?>
						<?php if ( $title ) : ?>
							<h5 class="mb-2"><?php echo esc_html( $title ); ?></h5>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="mb-0 text-muted small"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</div>
<!-- Highlights End -->
