<?php
/**
 * Advanced Custom Fields registration (registered in PHP so the field groups
 * are version-controlled and travel with the theme — no manual admin setup).
 *
 * The theme degrades gracefully: if ACF is not installed, estatein_field()
 * returns an empty string and templates fall back to sensible defaults.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Safe wrapper around get_field(). Returns $default when ACF is inactive.
 *
 * @param string   $selector Field name.
 * @param int|null $post_id  Optional post ID.
 * @param mixed    $default  Fallback value.
 * @return mixed
 */
function estatein_field( $selector, $post_id = null, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $selector, $post_id );
		return ( '' !== $value && null !== $value && false !== $value ) ? $value : $default;
	}
	return $default;
}

/**
 * Register field groups for the Property post type.
 */
function estatein_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return; // ACF not active — nothing to register.
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_property_details',
			'title'    => 'Property Details',
			'fields'   => array(
				array(
					'key'   => 'field_price',
					'label' => 'Price',
					'name'  => 'price',
					'type'  => 'text',
					'instructions' => 'e.g. $250,000',
				),
				array(
					'key'   => 'field_bedrooms',
					'label' => 'Bedrooms',
					'name'  => 'bedrooms',
					'type'  => 'number',
				),
				array(
					'key'   => 'field_bathrooms',
					'label' => 'Bathrooms',
					'name'  => 'bathrooms',
					'type'  => 'number',
				),
				array(
					'key'     => 'field_property_style',
					'label'   => 'Style',
					'name'    => 'property_style',
					'type'    => 'text',
					'instructions' => 'e.g. Villa, Apartment, Penthouse',
				),
				array(
					'key'   => 'field_location',
					'label' => 'Location',
					'name'  => 'location',
					'type'  => 'text',
				),
				array(
					'key'          => 'field_featured',
					'label'        => 'Show on homepage?',
					'name'         => 'is_featured',
					'type'         => 'true_false',
					'ui'           => 1,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'property',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_testimonial',
			'title'    => 'Testimonial Details',
			'fields'   => array(
				array(
					'key'   => 'field_rating',
					'label' => 'Rating (1-5)',
					'name'  => 'rating',
					'type'  => 'number',
					'default_value' => 5,
					'min'   => 1,
					'max'   => 5,
				),
				array(
					'key'   => 'field_client_role',
					'label' => 'Client Role / Location',
					'name'  => 'client_role',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'testimonial',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'estatein_register_acf_fields' );
