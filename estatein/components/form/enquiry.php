<?php
/** "Let's Make it Happen" property enquiry form. */

$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag.

$selects = array(
	array(
		'name'        => 'preferred_location',
		'label'       => __( 'Preferred Location', 'estatein' ),
		'placeholder' => __( 'Select Location', 'estatein' ),
		'options'     => array( 'New York', 'California', 'Florida', 'Texas' ),
	),
	array(
		'name'        => 'property_type',
		'label'       => __( 'Property Type', 'estatein' ),
		'placeholder' => __( 'Select Property Type', 'estatein' ),
		'options'     => array( 'Villa', 'Apartment', 'Cottage', 'Penthouse' ),
	),
	array(
		'name'        => 'bathrooms',
		'label'       => __( 'No. of Bathrooms', 'estatein' ),
		'placeholder' => __( 'Select no. of Bathrooms', 'estatein' ),
		'options'     => array( '1', '2', '3', '4+' ),
	),
	array(
		'name'        => 'bedrooms',
		'label'       => __( 'No. of Bedrooms', 'estatein' ),
		'placeholder' => __( 'Select no. of Bedrooms', 'estatein' ),
		'options'     => array( '1', '2', '3', '4+' ),
	),
);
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

		<div class="enquiry__grid">
			<div class="field">
				<label for="eq-first"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
				<input type="text" id="eq-first" name="first_name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" autocomplete="given-name" required>
			</div>
			<div class="field">
				<label for="eq-last"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
				<input type="text" id="eq-last" name="last_name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" autocomplete="family-name">
			</div>
			<div class="field">
				<label for="eq-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
				<input type="email" id="eq-email" name="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" autocomplete="email" required>
			</div>
			<div class="field">
				<label for="eq-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
				<input type="tel" id="eq-phone" name="phone" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>" autocomplete="tel">
			</div>

			<?php foreach ( $selects as $select ) : ?>
				<div class="field">
					<label for="eq-<?php echo esc_attr( $select['name'] ); ?>"><?php echo esc_html( $select['label'] ); ?></label>
					<select id="eq-<?php echo esc_attr( $select['name'] ); ?>" name="<?php echo esc_attr( $select['name'] ); ?>">
						<option value=""><?php echo esc_html( $select['placeholder'] ); ?></option>
						<?php foreach ( $select['options'] as $option ) : ?>
							<option value="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $option ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endforeach; ?>

			<div class="field enquiry__budget">
				<label for="eq-budget"><?php esc_html_e( 'Budget', 'estatein' ); ?></label>
				<select id="eq-budget" name="budget">
					<option value=""><?php esc_html_e( 'Select Budget', 'estatein' ); ?></option>
					<option value="under-500k"><?php esc_html_e( 'Under $500,000', 'estatein' ); ?></option>
					<option value="500k-1m"><?php esc_html_e( '$500,000 - $1M', 'estatein' ); ?></option>
					<option value="1m-2m"><?php esc_html_e( '$1M - $2M', 'estatein' ); ?></option>
					<option value="over-2m"><?php esc_html_e( 'Over $2M', 'estatein' ); ?></option>
				</select>
			</div>

			<fieldset class="field enquiry__contact">
				<legend><?php esc_html_e( 'Preferred Contact Method', 'estatein' ); ?></legend>
				<div class="enquiry__contact-row">
					<label class="radio-field">
						<span class="radio-field__icon" aria-hidden="true"><?php estatein_icon( 'phone' ); ?></span>
						<input type="tel" name="contact_phone" placeholder="<?php esc_attr_e( 'Enter Your Number', 'estatein' ); ?>">
						<input type="radio" name="contact_method" value="phone" checked aria-label="<?php esc_attr_e( 'Contact me by phone', 'estatein' ); ?>">
					</label>
					<label class="radio-field">
						<span class="radio-field__icon" aria-hidden="true"><?php estatein_icon( 'mail' ); ?></span>
						<input type="email" name="contact_email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>">
						<input type="radio" name="contact_method" value="email" aria-label="<?php esc_attr_e( 'Contact me by email', 'estatein' ); ?>">
					</label>
				</div>
			</fieldset>

			<div class="field enquiry__message">
				<label for="eq-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
				<textarea id="eq-message" name="message" rows="5" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
			</div>
		</div>

		<div class="field field--hp" aria-hidden="true">
			<label for="eq-website"><?php esc_html_e( 'Website', 'estatein' ); ?></label>
			<input type="text" id="eq-website" name="website" tabindex="-1" autocomplete="off">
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
