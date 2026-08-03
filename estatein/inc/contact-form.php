<?php
/**
 * A lightweight, dependency-free contact form handler.
 *
 * Uses a nonce (CSRF protection) + honeypot (spam protection) and sends mail
 * via wp_mail(). Contact Form 7 / WPForms can be dropped in later; this keeps
 * the demo self-contained and secure without a plugin.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle the contact form POST (front-end submission).
 */
function estatein_handle_contact_form() {
	// Verify nonce.
	if ( ! isset( $_POST['estatein_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['estatein_contact_nonce'] ) ), 'estatein_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ) );
		exit;
	}

	// Honeypot: real users leave this empty.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'success', wp_get_referer() ) ); // Pretend success for bots.
		exit;
	}

	// `name` is the legacy single field; the Figma form splits it in two.
	$first    = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last     = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$legacy   = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$name     = trim( $first . ' ' . $last );
	$name     = $name ? $name : $legacy;
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$inquiry  = isset( $_POST['inquiry_type'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_type'] ) ) : '';
	$referral = isset( $_POST['referral_source'] ) ? sanitize_text_field( wp_unslash( $_POST['referral_source'] ) ) : '';
	$message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$redirect = wp_get_referer() ? wp_get_referer() : estatein_url( 'contact' );

	if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$to      = get_option( 'admin_email' );
	$subject = sprintf( '[%s] New enquiry from %s', get_bloginfo( 'name' ), $name );
	$body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n";
	if ( $inquiry ) {
		$body .= "Inquiry Type: {$inquiry}\n";
	}
	if ( $referral ) {
		$body .= "Heard About Us: {$referral}\n";
	}
	$body   .= "\nMessage:\n{$message}";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'contact', 'success', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_estatein_contact', 'estatein_handle_contact_form' );
add_action( 'admin_post_estatein_contact', 'estatein_handle_contact_form' );
