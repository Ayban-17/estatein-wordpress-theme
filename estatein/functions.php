<?php
/**
 * Estatein theme functions and definitions.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'ESTATEIN_VERSION', '1.0.0' );
define( 'ESTATEIN_DIR', get_template_directory() );
define( 'ESTATEIN_URI', get_template_directory_uri() );

/**
 * Theme setup: register menus, image sizes and core theme supports.
 */
function estatein_setup() {
	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable featured images (used for property cards & blog posts).
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'estatein_property', 400, 300, true );
	add_image_size( 'estatein_property_wide', 800, 520, true );

	// Output valid HTML5 markup for core features.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Feed links, responsive embeds and selective refresh for widgets.
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Navigation menus that map to the Figma design.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'estatein' ),
			'footer'  => __( 'Footer Menu', 'estatein' ),
		)
	);
}
add_action( 'after_setup_theme', 'estatein_setup' );

/**
 * Enqueue styles and scripts.
 *
 * Google Font "Urbanist" is enqueued via the theme so it can be swapped/locally
 * hosted later for performance/GDPR without touching templates.
 */
function estatein_assets() {
	// Urbanist – the typeface used across the Figma design.
	wp_enqueue_style(
		'estatein-fonts',
		'https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'estatein-main',
		ESTATEIN_URI . '/assets/css/main.css',
		array( 'estatein-fonts' ),
		ESTATEIN_VERSION
	);

	wp_enqueue_script(
		'estatein-main',
		ESTATEIN_URI . '/assets/js/main.js',
		array(),
		ESTATEIN_VERSION,
		true // Load in footer for performance.
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'estatein_assets' );

/**
 * Add async/defer style handling: preconnect to Google Fonts for faster loads.
 */
function estatein_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'estatein_resource_hints', 10, 2 );

/**
 * Register the "Sale" / footer widget areas.
 */
function estatein_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer Newsletter', 'estatein' ),
			'id'            => 'footer-newsletter',
			'description'   => __( 'Optional widgets shown in the footer newsletter column.', 'estatein' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'estatein_widgets_init' );

/**
 * Load supporting modules.
 */
require ESTATEIN_DIR . '/inc/template-helpers.php';
require ESTATEIN_DIR . '/inc/post-types.php';
require ESTATEIN_DIR . '/inc/acf-fields.php';
require ESTATEIN_DIR . '/inc/contact-form.php';
require ESTATEIN_DIR . '/inc/enquiry-form.php';
require ESTATEIN_DIR . '/inc/content-about.php';
require ESTATEIN_DIR . '/inc/content-property.php';
require ESTATEIN_DIR . '/inc/content-services.php';
require ESTATEIN_DIR . '/inc/content-contact.php';
require ESTATEIN_DIR . '/inc/setup-pages.php';
