<?php
/**
 * Template Name: Contact
 */
get_header();
the_post();
foody_page_header( get_the_title(), '' );

$phone   = foody_mod( 'contact_phone' );
$email   = foody_mod( 'contact_email' );
$address = foody_mod( 'contact_address' );
$map     = foody_mod( 'contact_map' );
$intro   = foody_mod( 'contact_intro' );
?>

<div class="container-xxl py-6">
	<div class="container">
		<div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
			<h1 class="display-5 mb-3"><?php the_title(); ?></h1>
			<?php if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
				<div><?php the_content(); ?></div>
			<?php elseif ( $intro ) : ?>
				<p><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
		<div class="row g-5 justify-content-center">
			<div class="col-lg-5 col-md-12 wow fadeInUp" data-wow-delay="0.1s">
				<div class="bg-primary text-white d-flex flex-column justify-content-center h-100 p-5">
					<?php if ( $phone ) : ?>
						<h5 class="text-white"><?php echo esc_html( foody_mod( 'contact_call_label' ) ); ?></h5>
						<p class="mb-5"><i class="fa fa-phone-alt me-3"></i><?php echo esc_html( $phone ); ?></p>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<h5 class="text-white"><?php echo esc_html( foody_mod( 'contact_email_label' ) ); ?></h5>
						<p class="mb-5"><i class="fa fa-envelope me-3"></i><?php echo esc_html( $email ); ?></p>
					<?php endif; ?>
					<?php if ( $address ) : ?>
						<h5 class="text-white"><?php echo esc_html( foody_mod( 'contact_address_label' ) ); ?></h5>
						<p class="mb-5"><i class="fa fa-map-marker-alt me-3"></i><?php echo esc_html( $address ); ?></p>
					<?php endif; ?>
					<?php $socials = foody_socials(); ?>
					<?php if ( $socials ) : ?>
						<h5 class="text-white"><?php echo esc_html( foody_mod( 'contact_follow_label' ) ); ?></h5>
						<div class="d-flex pt-2">
							<?php foreach ( $socials as $s ) : ?>
								<a class="btn btn-square btn-outline-light rounded-circle me-1" href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['name'] ); ?>"><i class="<?php echo esc_attr( $s['icon'] ); ?>"></i></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<div class="col-lg-7 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="foody_contact">
					<?php wp_nonce_field( 'foody_contact', 'foody_contact_nonce' ); ?>
					<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">
					<div class="row g-3">
						<div class="col-md-6">
							<div class="form-floating">
								<input type="text" class="form-control" id="name" name="name" placeholder="<?php esc_attr_e( 'Your Name', 'foody' ); ?>" required>
								<label for="name"><?php esc_html_e( 'Your Name', 'foody' ); ?></label>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-floating">
								<input type="email" class="form-control" id="email" name="email" placeholder="<?php esc_attr_e( 'Your Email', 'foody' ); ?>" required>
								<label for="email"><?php esc_html_e( 'Your Email', 'foody' ); ?></label>
							</div>
						</div>
						<div class="col-12">
							<div class="form-floating">
								<input type="text" class="form-control" id="subject" name="subject" placeholder="<?php esc_attr_e( 'Subject', 'foody' ); ?>">
								<label for="subject"><?php esc_html_e( 'Subject', 'foody' ); ?></label>
							</div>
						</div>
						<div class="col-12">
							<div class="form-floating">
								<textarea class="form-control" placeholder="<?php esc_attr_e( 'Leave a message here', 'foody' ); ?>" id="message" name="message" style="height: 200px" required></textarea>
								<label for="message"><?php esc_html_e( 'Message', 'foody' ); ?></label>
							</div>
						</div>
						<div class="col-12">
							<button class="btn btn-primary rounded-pill py-3 px-5" type="submit"><?php echo esc_html( foody_mod( 'contact_btn_text' ) ); ?></button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php if ( $map ) : ?>
	<div class="container-xxl px-0 wow fadeIn" data-wow-delay="0.1s" style="margin-bottom:-6px;">
		<iframe class="w-100" style="height:450px;border:0;" src="<?php echo esc_url( $map ); ?>" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e( 'Map', 'foody' ); ?>"></iframe>
	</div>
<?php endif; ?>

<?php
get_footer();
