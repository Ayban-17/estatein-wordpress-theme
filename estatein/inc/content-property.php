<?php
/** Default Property Details content from the Figma. Filterable per-property so real listings can override. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Key features and amenities.
 *
 * @param int $post_id Property ID.
 * @return array
 */
function estatein_property_features( $post_id = 0 ) {
	return apply_filters(
		'estatein_property_features',
		array(
			__( 'Expansive oceanfront terrace for outdoor entertaining', 'estatein' ),
			__( 'Gourmet kitchen with top-of-the-line appliances', 'estatein' ),
			__( 'Private beach access for morning strolls and sunset views', 'estatein' ),
			__( 'Master suite with a spa-inspired bathroom and ocean-facing balcony', 'estatein' ),
			__( 'Private garage and ample storage space', 'estatein' ),
		),
		$post_id
	);
}

/**
 * Pricing breakdown groups. Each row is label / value / optional badge.
 *
 * @param int $post_id Property ID.
 * @return array
 */
function estatein_property_pricing( $post_id = 0 ) {
	return apply_filters(
		'estatein_property_pricing',
		array(
			array(
				'title' => __( 'Additional Fees', 'estatein' ),
				'rows'  => array(
					array(
						'label' => __( 'Property Transfer Tax', 'estatein' ),
						'value' => '$25,000',
						'badge' => __( 'Based on the sale price and local regulations', 'estatein' ),
					),
					array(
						'label' => __( 'Legal Fees', 'estatein' ),
						'value' => '$3,000',
						'badge' => __( 'Approximate cost for legal services, including title transfer', 'estatein' ),
					),
					array(
						'label' => __( 'Home Inspection', 'estatein' ),
						'value' => '$500',
						'badge' => __( 'Recommended for due diligence', 'estatein' ),
					),
					array(
						'label' => __( 'Property Insurance', 'estatein' ),
						'value' => '$1,200',
						'badge' => __( 'Annual cost for comprehensive property insurance', 'estatein' ),
					),
					array(
						'label' => __( 'Mortgage Fees', 'estatein' ),
						'value' => __( 'Varies', 'estatein' ),
						'badge' => __( 'If applicable, consult with your lender for specific details', 'estatein' ),
					),
				),
			),
			array(
				'title' => __( 'Monthly Costs', 'estatein' ),
				'rows'  => array(
					array(
						'label' => __( 'Property Taxes', 'estatein' ),
						'value' => '$1,250',
						'badge' => __( 'Approximate monthly property tax based on the sale price and local rates', 'estatein' ),
					),
					array(
						'label' => __( 'Homeowners\' Association Fee', 'estatein' ),
						'value' => '$300',
						'badge' => __( 'Monthly fee for common area maintenance and security', 'estatein' ),
					),
				),
			),
			array(
				'title' => __( 'Total Initial Costs', 'estatein' ),
				'rows'  => array(
					array(
						'label' => __( 'Listing Price', 'estatein' ),
						'value' => '$1,250,000',
					),
					array(
						'label' => __( 'Additional Fees', 'estatein' ),
						'value' => '$29,700',
						'badge' => __( 'Property transfer tax, legal fees, inspection, insurance', 'estatein' ),
					),
					array(
						'label' => __( 'Down Payment', 'estatein' ),
						'value' => '$250,000',
						'badge' => '20%',
					),
					array(
						'label' => __( 'Mortgage Amount', 'estatein' ),
						'value' => '$1,000,000',
						'badge' => __( 'if applicable', 'estatein' ),
					),
				),
			),
			array(
				'title' => __( 'Monthly Expenses', 'estatein' ),
				'rows'  => array(
					array(
						'label' => __( 'Property Taxes', 'estatein' ),
						'value' => '$1,250',
					),
					array(
						'label' => __( 'Homeowners\' Association Fee', 'estatein' ),
						'value' => '$300',
					),
					array(
						'label' => __( 'Mortgage Payment', 'estatein' ),
						'value' => __( 'Varies based on terms and interest rate', 'estatein' ),
						'badge' => __( 'If applicable', 'estatein' ),
					),
					array(
						'label' => __( 'Property Insurance', 'estatein' ),
						'value' => '$100',
						'badge' => __( 'Approximate monthly cost', 'estatein' ),
					),
				),
			),
		),
		$post_id
	);
}

/**
 * FAQ entries shown on the property detail page.
 *
 * @return array
 */
function estatein_property_faqs() {
	return apply_filters(
		'estatein_property_faqs',
		array(
			array(
				'q' => __( 'How do I search for properties on Estatein?', 'estatein' ),
				'a' => __( 'Learn how to use our user-friendly search tools to find properties that match your criteria.', 'estatein' ),
			),
			array(
				'q' => __( 'What documents do I need to sell my property through Estatein?', 'estatein' ),
				'a' => __( 'Find out about the necessary documentation for listing your property with us.', 'estatein' ),
			),
			array(
				'q' => __( 'How can I contact an Estatein agent?', 'estatein' ),
				'a' => __( 'Discover the different ways you can get in touch with our experienced agents.', 'estatein' ),
			),
			array(
				'q' => __( 'Can I schedule a viewing outside office hours?', 'estatein' ),
				'a' => __( 'Yes. Evening and weekend viewings can be arranged with your agent subject to owner availability.', 'estatein' ),
			),
			array(
				'q' => __( 'Do you help with mortgages and financing?', 'estatein' ),
				'a' => __( 'We work alongside trusted brokers who can walk you through your options and secure the right terms.', 'estatein' ),
			),
			array(
				'q' => __( 'What fees should I expect as a buyer?', 'estatein' ),
				'a' => __( 'Every listing includes a full pricing breakdown so you can see transfer tax, legal fees and inspections up front.', 'estatein' ),
			),
		)
	);
}
