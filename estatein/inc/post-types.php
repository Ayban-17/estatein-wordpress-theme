<?php
/**
 * Custom post types & taxonomies for Estatein.
 *
 * These give the client an easy dashboard to manage Properties, client
 * Testimonials and FAQs without touching code — matching the assessment's
 * "Content Management" requirement.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "Property" custom post type + "Property Type" taxonomy.
 */
function estatein_register_property_cpt() {
	$labels = array(
		'name'               => __( 'Properties', 'estatein' ),
		'singular_name'      => __( 'Property', 'estatein' ),
		'add_new_item'       => __( 'Add New Property', 'estatein' ),
		'edit_item'          => __( 'Edit Property', 'estatein' ),
		'all_items'          => __( 'All Properties', 'estatein' ),
		'search_items'       => __( 'Search Properties', 'estatein' ),
		'not_found'          => __( 'No properties found.', 'estatein' ),
		'menu_name'          => __( 'Properties', 'estatein' ),
	);

	register_post_type(
		'property',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-admin-home',
			'menu_position'=> 5,
			'rewrite'      => array( 'slug' => 'properties' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true, // Gutenberg + REST support.
		)
	);

	register_taxonomy(
		'property_type',
		'property',
		array(
			'labels'            => array(
				'name'          => __( 'Property Types', 'estatein' ),
				'singular_name' => __( 'Property Type', 'estatein' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'property-type' ),
		)
	);
}
add_action( 'init', 'estatein_register_property_cpt' );

/**
 * Register the "Testimonial" custom post type.
 */
function estatein_register_testimonial_cpt() {
	register_post_type(
		'testimonial',
		array(
			'labels'       => array(
				'name'          => __( 'Testimonials', 'estatein' ),
				'singular_name' => __( 'Testimonial', 'estatein' ),
				'add_new_item'  => __( 'Add New Testimonial', 'estatein' ),
				'menu_name'     => __( 'Testimonials', 'estatein' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'exclude_from_search' => true,
			'menu_icon'    => 'dashicons-format-quote',
			'menu_position'=> 6,
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'estatein_register_testimonial_cpt' );

/**
 * Register the "FAQ" custom post type.
 */
function estatein_register_faq_cpt() {
	register_post_type(
		'faq',
		array(
			'labels'       => array(
				'name'          => __( 'FAQs', 'estatein' ),
				'singular_name' => __( 'FAQ', 'estatein' ),
				'add_new_item'  => __( 'Add New FAQ', 'estatein' ),
				'menu_name'     => __( 'FAQs', 'estatein' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'exclude_from_search' => true,
			'menu_icon'    => 'dashicons-editor-help',
			'menu_position'=> 7,
			'supports'     => array( 'title', 'editor' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'estatein_register_faq_cpt' );

/**
 * Register the "Team Member" custom post type.
 */
function estatein_register_team_cpt() {
	register_post_type(
		'team_member',
		array(
			'labels'              => array(
				'name'          => __( 'Team Members', 'estatein' ),
				'singular_name' => __( 'Team Member', 'estatein' ),
				'add_new_item'  => __( 'Add New Team Member', 'estatein' ),
				'menu_name'     => __( 'Team', 'estatein' ),
			),
			'public'              => true,
			'has_archive'         => false,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-groups',
			'menu_position'       => 8,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'show_in_rest'        => true,
		)
	);
}
add_action( 'init', 'estatein_register_team_cpt' );

/**
 * Flush rewrite rules on theme activation so /properties/ works immediately.
 */
function estatein_rewrite_flush() {
	estatein_register_property_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'estatein_rewrite_flush' );
