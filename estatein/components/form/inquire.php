<?php
/** Property-specific enquiry form. Args: property (display string). */

$property = isset( $args['property'] ) ? $args['property'] : '';
$status   = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag.
?>
<div class="enquiry">
	<?php if ( 'success' === $status ) : ?>
		<p class="form-alert form-alert--success" role="status"><?php esc_html_e( 'Thank you! Your enquiry is on its way. Our team will be in touch shortly.', 'estatein' ); ?></p>
	<?php elseif ( 'error' === $status ) : ?>
		<p class="form-alert form-alert--error" role="alert"><?php esc_html_e( 'Something went wrong. Please check your details and try again.', 'estatein' ); ?></p>
	<?php endif; ?>

	<form class="enquiry__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="estatein_enquiry">
		<?php wp_nonce_field( 'estatein_enquiry', 'estatein_enquiry_nonce' ); ?>

		<div class="enquiry__grid enquiry__grid--half">
			<div class="field">
				<label for="iq-first"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
				<input type="text" id="iq-first" name="first_name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" autocomplete="given-name" required>
			</div>
			<div class="field">
				<label for="iq-last"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
				<input type="text" id="iq-last" name="last_name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" autocomplete="family-name">
			</div>
			<div class="field">
				<label for="iq-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
				<input type="email" id="iq-email" name="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" autocomplete="email" required>
			</div>
			<div class="field">
				<label for="iq-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
				<input type="tel" id="iq-phone" name="phone" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>" autocomplete="tel">
			</div>

			<div class="field enquiry__message">
				<label for="iq-property"><?php esc_html_e( 'Selected Property', 'estatein' ); ?></label>
				<div class="input-affix">
					<input type="text" id="iq-property" name="selected_property" value="<?php echo esc_attr( $property ); ?>" readonly>
					<span class="input-affix__icon" aria-hidden="true"><?php estatein_icon( 'pin' ); ?></span>
				</div>
			</div>

			<div class="field enquiry__message">
				<label for="iq-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
				<textarea id="iq-message" name="message" rows="5" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
			</div>
		</div>

		<div class="field field--hp" aria-hidden="true">
			<label for="iq-website"><?php esc_html_e( 'Website', 'estatein' ); ?></label>
			<input type="text" id="iq-website" name="website" tabindex="-1" autocomplete="off">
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
