<?php
/** Handler for the property enquiry form. Nonce + honeypot protected, same pattern as the contact form. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process the enquiry submission and mail it to the site admin.
 */
function estatein_handle_enquiry_form() {
	$redirect = wp_get_referer() ? wp_get_referer() : estatein_url( 'properties' );

	if ( ! isset( $_POST['estatein_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['estatein_enquiry_nonce'] ) ), 'estatein_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $redirect ) );
		exit;
	}

	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'success', $redirect ) );
		exit;
	}

	$fields = array(
		'first_name'         => __( 'First Name', 'estatein' ),
		'last_name'          => __( 'Last Name', 'estatein' ),
		'email'              => __( 'Email', 'estatein' ),
		'phone'              => __( 'Phone', 'estatein' ),
		'preferred_location' => __( 'Preferred Location', 'estatein' ),
		'property_type'      => __( 'Property Type', 'estatein' ),
		'bathrooms'          => __( 'Bathrooms', 'estatein' ),
		'bedrooms'           => __( 'Bedrooms', 'estatein' ),
		'budget'             => __( 'Budget', 'estatein' ),
		'contact_method'     => __( 'Preferred Contact Method', 'estatein' ),
		'contact_phone'      => __( 'Contact Phone', 'estatein' ),
		'contact_email'      => __( 'Contact Email', 'estatein' ),
		'selected_property'  => __( 'Selected Property', 'estatein' ),
	);

	$values = array();
	foreach ( $fields as $key => $label ) {
		if ( empty( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
		if ( in_array( $key, array( 'email', 'contact_email' ), true ) ) {
			$raw = sanitize_email( $raw );
		}
		$values[ $label ] = $raw;
	}

	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$email   = isset( $values[ __( 'Email', 'estatein' ) ] ) ? $values[ __( 'Email', 'estatein' ) ] : '';
	$name    = isset( $values[ __( 'First Name', 'estatein' ) ] ) ? $values[ __( 'First Name', 'estatein' ) ] : '';

	if ( empty( $name ) || ! is_email( $email ) || empty( $_POST['consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $redirect ) );
		exit;
	}

	$body = '';
	foreach ( $values as $label => $value ) {
		$body .= $label . ': ' . $value . "\n";
	}
	if ( $message ) {
		$body .= "\n" . __( 'Message', 'estatein' ) . ":\n" . $message;
	}

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] New property enquiry from %s', get_bloginfo( 'name' ), $name ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	wp_safe_redirect( add_query_arg( 'enquiry', 'success', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_estatein_enquiry', 'estatein_handle_enquiry_form' );
add_action( 'admin_post_estatein_enquiry', 'estatein_handle_enquiry_form' );
