<?php
/**
 * Template Name: Contact Page
 *
 * A contact page with company details and an accessible, secure contact form.
 *
 * @package Estatein
 */

get_header();

$status = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag.
?>

<?php
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Get In Touch With Us', 'estatein' ),
		'subtitle' => __( 'Ready to take the next step? Whether you have questions, need assistance, or are looking to buy or sell, our team is here to help.', 'estatein' ),
	)
);
?>

<section class="section">
	<div class="container contact">
		<div class="contact__info">
			<h2><?php esc_html_e( 'Contact Information', 'estatein' ); ?></h2>
			<ul class="contact__list">
				<li><?php estatein_icon( 'mail' ); ?><a href="mailto:hello@estatein.com">hello@estatein.com</a></li>
				<li><?php estatein_icon( 'phone' ); ?><a href="tel:+1234567890">+1 (234) 567-890</a></li>
				<li><?php estatein_icon( 'pin' ); ?><span><?php esc_html_e( 'Main Headquarters, 123 Estate Ave, New York, USA', 'estatein' ); ?></span></li>
			</ul>

			<div class="entry-content">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</div>

		<div class="contact__form-wrap">
			<?php if ( 'success' === $status ) : ?>
				<p class="form-alert form-alert--success" role="status"><?php esc_html_e( 'Thank you! Your message has been sent. We\'ll be in touch shortly.', 'estatein' ); ?></p>
			<?php elseif ( 'error' === $status ) : ?>
				<p class="form-alert form-alert--error" role="alert"><?php esc_html_e( 'Something went wrong. Please check your details and try again.', 'estatein' ); ?></p>
			<?php endif; ?>

			<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="estatein_contact">
				<?php wp_nonce_field( 'estatein_contact', 'estatein_contact_nonce' ); ?>

				<div class="field-row">
					<div class="field">
						<label for="cf-name"><?php esc_html_e( 'Full Name', 'estatein' ); ?> <span aria-hidden="true">*</span></label>
						<input type="text" id="cf-name" name="name" required autocomplete="name">
					</div>
					<div class="field">
						<label for="cf-email"><?php esc_html_e( 'Email', 'estatein' ); ?> <span aria-hidden="true">*</span></label>
						<input type="email" id="cf-email" name="email" required autocomplete="email">
					</div>
				</div>

				<div class="field">
					<label for="cf-phone"><?php esc_html_e( 'Phone (optional)', 'estatein' ); ?></label>
					<input type="tel" id="cf-phone" name="phone" autocomplete="tel">
				</div>

				<div class="field">
					<label for="cf-message"><?php esc_html_e( 'Message', 'estatein' ); ?> <span aria-hidden="true">*</span></label>
					<textarea id="cf-message" name="message" rows="5" required></textarea>
				</div>

				<!-- Honeypot: hidden from users, catches bots. -->
				<div class="field field--hp" aria-hidden="true">
					<label for="cf-website"><?php esc_html_e( 'Website', 'estatein' ); ?></label>
					<input type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
				</div>

				<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Send Your Message', 'estatein' ); ?></button>
			</form>
		</div>
	</div>
</section>

<?php
get_footer();
