<?php
/**
 * First-run provisioning.
 *
 * Creates the pages the design expects, assigns their templates, sets the
 * front/blog pages and builds the primary menu — so the navigation works
 * immediately after activation instead of 404ing until someone builds it by
 * hand. Existing content is never overwritten.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The pages the theme's navigation links to.
 *
 * @return array
 */
function estatein_required_pages() {
	return array(
		'home'     => array(
			'title'    => __( 'Home', 'estatein' ),
			'template' => '',
		),
		'about'    => array(
			'title'    => __( 'About Us', 'estatein' ),
			'template' => 'pages/about.php',
		),
		'services' => array(
			'title'    => __( 'Services', 'estatein' ),
			'template' => 'pages/services.php',
		),
		'contact'  => array(
			'title'    => __( 'Contact', 'estatein' ),
			'template' => 'pages/contact.php',
		),
		'blog'     => array(
			'title'    => __( 'Blog', 'estatein' ),
			'template' => '',
		),
		// Linked from the footer and every consent checkbox.
		'terms'    => array(
			'title'    => __( 'Terms & Conditions', 'estatein' ),
			'template' => '',
		),
		'privacy'  => array(
			'title'    => __( 'Privacy Policy', 'estatein' ),
			'template' => '',
		),
	);
}

/**
 * Find a page by slug, or create it.
 *
 * @param string $slug     Page slug.
 * @param string $title    Page title.
 * @param string $template Page template path, relative to the theme root.
 * @return int Page ID, or 0 on failure.
 */
function estatein_ensure_page( $slug, $title, $template = '' ) {
	$existing = get_page_by_path( $slug );

	if ( $existing instanceof WP_Post ) {
		$page_id = $existing->ID;
	} else {
		$page_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_name'   => $slug,
				'post_title'  => $title,
				'post_status' => 'publish',
			)
		);
	}

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return 0;
	}

	// Only set the template when it isn't already pointing somewhere deliberate.
	if ( $template && ! get_post_meta( $page_id, '_wp_page_template', true ) ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}

	return (int) $page_id;
}

/**
 * Build the primary menu from the created pages, if it doesn't exist yet.
 *
 * The footer is left unassigned on purpose: its five-column layout comes from
 * the designed fallback, which a flat menu would flatten.
 *
 * @param array $pages Slug => page ID.
 */
function estatein_ensure_primary_menu( $pages ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['primary'] ) && is_nav_menu( $locations['primary'] ) ) {
		return;
	}

	$menu_name = __( 'Primary Menu', 'estatein' );
	$menu      = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	// Only populate a menu we just created, so we never duplicate items.
	if ( ! wp_get_nav_menu_items( $menu_id ) ) {
		foreach ( array( 'home', 'about' ) as $slug ) {
			if ( ! empty( $pages[ $slug ] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-object-id' => $pages[ $slug ],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		// Properties is the post-type archive, not a page.
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Properties', 'estatein' ),
				'menu-item-url'    => get_post_type_archive_link( 'property' ),
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);

		if ( ! empty( $pages['services'] ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object-id' => $pages['services'],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}

	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Run provisioning once, on theme activation.
 */
function estatein_first_run_setup() {
	$pages = array();
	foreach ( estatein_required_pages() as $slug => $page ) {
		$pages[ $slug ] = estatein_ensure_page( $slug, $page['title'], $page['template'] );
	}

	// Point the site at the Home and Blog pages if it's still showing posts.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		if ( $pages['home'] ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $pages['home'] );
		}
		if ( $pages['blog'] ) {
			update_option( 'page_for_posts', $pages['blog'] );
		}
	}

	estatein_ensure_primary_menu( $pages );

	// Register the property rewrite before flushing so /properties/ resolves.
	estatein_register_property_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'estatein_first_run_setup' );
