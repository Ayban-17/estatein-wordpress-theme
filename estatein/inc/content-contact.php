<?php
/** Contact page content from the Figma. Filterable so a client can override without editing templates. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The four contact tiles under the hero.
 *
 * @return array
 */
function estatein_contact_tiles() {
	return apply_filters(
		'estatein_contact_tiles',
		array(
			array(
				'icon'  => 'mail',
				'label' => 'info@estatein.com',
				'url'   => 'mailto:info@estatein.com',
			),
			array(
				'icon'  => 'phone',
				'label' => '+1 (123) 456-7890',
				'url'   => 'tel:+11234567890',
			),
			array(
				'icon'  => 'pin',
				'label' => __( 'Main Headquarters', 'estatein' ),
				'url'   => '#office-locations',
			),
			array(
				'icon'  => 'share',
				'links' => array(
					array( 'label' => __( 'Instagram', 'estatein' ), 'url' => '#' ),
					array( 'label' => __( 'LinkedIn', 'estatein' ), 'url' => '#' ),
					array( 'label' => __( 'Facebook', 'estatein' ), 'url' => '#' ),
				),
			),
		)
	);
}

/**
 * Footer social profiles. Filterable so real accounts can be dropped in
 * without editing the footer template.
 *
 * @return array
 */
function estatein_social_links() {
	return apply_filters(
		'estatein_social_links',
		array(
			'facebook' => array( 'label' => 'Facebook', 'url' => '' ),
			'linkedin' => array( 'label' => 'LinkedIn', 'url' => '' ),
			'twitter'  => array( 'label' => 'Twitter', 'url' => '' ),
			'youtube'  => array( 'label' => 'YouTube', 'url' => '' ),
		)
	);
}

/**
 * Office locations. The `group` key drives the filter tabs.
 *
 * @return array
 */
function estatein_offices() {
	return apply_filters(
		'estatein_offices',
		array(
			array(
				'group'   => 'regional',
				'kicker'  => __( 'Main Headquarters', 'estatein' ),
				'address' => __( '123 Estatein Plaza, City Center, Metropolis', 'estatein' ),
				'body'    => __( 'Our main headquarters serve as the heart of Estatein. Located in the bustling city center, this is where our core team of experts operates, driving the excellence and innovation that define us.', 'estatein' ),
				'email'   => 'info@estatein.com',
				'phone'   => '+1 (123) 456-7890',
				'city'    => __( 'Metropolis', 'estatein' ),
			),
			array(
				'group'   => 'regional',
				'kicker'  => __( 'Regional Offices', 'estatein' ),
				'address' => __( '456 Urban Avenue, Downtown District, Metropolis', 'estatein' ),
				'body'    => __( 'Estatein\'s presence extends to multiple regions, each with its own dynamic real estate landscape. Discover our regional offices, staffed by local experts who understand the nuances of their respective markets.', 'estatein' ),
				'email'   => 'info@restatein.com',
				'phone'   => '+1 (123) 628-7890',
				'city'    => __( 'Metropolis', 'estatein' ),
			),
		)
	);
}

/**
 * Inquiry type options for the contact form.
 *
 * @return array
 */
function estatein_inquiry_types() {
	return apply_filters(
		'estatein_inquiry_types',
		array(
			__( 'Buying a property', 'estatein' ),
			__( 'Selling a property', 'estatein' ),
			__( 'Investment opportunities', 'estatein' ),
			__( 'Property management', 'estatein' ),
			__( 'General enquiry', 'estatein' ),
		)
	);
}

/**
 * "How did you hear about us?" options.
 *
 * @return array
 */
function estatein_referral_sources() {
	return apply_filters(
		'estatein_referral_sources',
		array(
			__( 'Search engine', 'estatein' ),
			__( 'Social media', 'estatein' ),
			__( 'Friend or family', 'estatein' ),
			__( 'Advertisement', 'estatein' ),
			__( 'Other', 'estatein' ),
		)
	);
}
