<?php
/** "Let's Connect" contact form. */

$status = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag.
?>
<div class="enquiry">
	<?php if ( 'success' === $status ) : ?>
		<p class="form-alert form-alert--success" role="status"><?php esc_html_e( 'Thank you! Your message has been sent. We\'ll be in touch shortly.', 'estatein' ); ?></p>
	<?php elseif ( 'error' === $status ) : ?>
		<p class="form-alert form-alert--error" role="alert"><?php esc_html_e( 'Something went wrong. Please check your details and try again.', 'estatein' ); ?></p>
	<?php endif; ?>

	<form class="enquiry__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="estatein_contact">
		<?php wp_nonce_field( 'estatein_contact', 'estatein_contact_nonce' ); ?>

		<div class="enquiry__grid enquiry__grid--thirds">
			<div class="field">
				<label for="cf-first"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
				<input type="text" id="cf-first" name="first_name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" autocomplete="given-name" required>
			</div>
			<div class="field">
				<label for="cf-last"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
				<input type="text" id="cf-last" name="last_name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" autocomplete="family-name">
			</div>
			<div class="field">
				<label for="cf-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
				<input type="email" id="cf-email" name="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" autocomplete="email" required>
			</div>
			<div class="field">
				<label for="cf-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
				<input type="tel" id="cf-phone" name="phone" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>" autocomplete="tel">
			</div>
			<div class="field">
				<label for="cf-inquiry"><?php esc_html_e( 'Inquiry Type', 'estatein' ); ?></label>
				<select id="cf-inquiry" name="inquiry_type">
					<option value=""><?php esc_html_e( 'Select Inquiry Type', 'estatein' ); ?></option>
					<?php foreach ( estatein_inquiry_types() as $type ) : ?>
						<option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $type ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="cf-source"><?php esc_html_e( 'How Did You Hear About Us?', 'estatein' ); ?></label>
				<select id="cf-source" name="referral_source">
					<option value=""><?php esc_html_e( 'Select', 'estatein' ); ?></option>
					<?php foreach ( estatein_referral_sources() as $source ) : ?>
						<option value="<?php echo esc_attr( $source ); ?>"><?php echo esc_html( $source ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="field enquiry__message">
				<label for="cf-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
				<textarea id="cf-message" name="message" rows="5" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
			</div>
		</div>

		<div class="field field--hp" aria-hidden="true">
			<label for="cf-website"><?php esc_html_e( 'Website', 'estatein' ); ?></label>
			<input type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
		</div>

		<div class="enquiry__foot">
			<label class="checkbox">
				<input type="checkbox" name="consent" value="1" required>
				<span>
					<?php
					printf(
						/* translators: 1: terms link, 2: privacy link. */
						esc_html__( 'I agree with %1$s and %2$s', 'estatein' ),
						'<a href="' . esc_url( estatein_url( 'terms' ) ) . '">' . esc_html__( 'Terms of Use', 'estatein' ) . '</a>',
						'<a href="' . esc_url( estatein_url( 'privacy' ) ) . '">' . esc_html__( 'Privacy Policy', 'estatein' ) . '</a>'
					);
					?>
				</span>
			</label>
			<?php
			estatein_component(
				'button/button',
				array( 'label' => __( 'Send Your Message', 'estatein' ) )
			);
			?>
		</div>
	</form>
</div>
