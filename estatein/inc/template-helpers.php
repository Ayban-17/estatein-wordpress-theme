<?php
/**
 * Template helper functions: inline SVG icons, star ratings, and demo-content
 * fallbacks so the theme renders a complete, on-brand page before any real
 * content is entered.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a component from /components with its argument array.
 *
 * @param string $slug Component slug relative to /components, e.g. 'card/property'.
 * @param array  $args Component arguments.
 */
function estatein_component( $slug, $args = array() ) {
	get_template_part( 'components/' . $slug, null, (array) $args );
}

/**
 * The filtered post content as a string, matching what the_content() prints.
 *
 * @return string
 */
function estatein_content_html() {
	return str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
}

/**
 * Output an inline SVG icon by name. Inlining avoids extra HTTP requests and
 * lets icons inherit `currentColor`.
 *
 * @param string $name Icon key.
 */
function estatein_icon( $name ) {
	$icons = array(
		'diamond'  => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2 22 8.5 12 22 2 8.5 12 2Z" fill="currentColor"/><path d="M2 8.5h20M12 2v20M7 8.5 12 2l5 6.5" stroke="#141414" stroke-width="1" stroke-opacity=".25"/></svg>',
		'arrow'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'bed'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 18v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5M3 18h18M3 18v2M21 18v2M6 11V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'bath'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3ZM6 12V6a2 2 0 0 1 2-2 2 2 0 0 1 2 2M6 19l-1 2M18 19l1 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'villa'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 11 12 4l9 7M5 10v9h14v-9M10 19v-5h4v5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'star'     => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.5 15 9l7 .6-5.3 4.6 1.6 6.8L12 17.8 5.7 21l1.6-6.8L2 9.6 9 9l3-6.5Z"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6"/></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5c0-1 1-2 2-2h2l2 5-2 1a11 11 0 0 0 5 5l1-2 5 2v2c0 1-1 2-2 2A16 16 0 0 1 4 5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.3 7-11a7 7 0 0 0-14 0c0 4.7 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>',
	);

	if ( isset( $icons[ $name ] ) ) {
		printf( '<span class="icon icon--%s">%s</span>', esc_attr( $name ), $icons[ $name ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, trusted SVG.
	}
}

/**
 * Render a 5-star rating row.
 *
 * @param int $rating 1-5.
 */
function estatein_stars( $rating = 5 ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	echo '<span class="stars" role="img" aria-label="' . esc_attr( sprintf( '%d out of 5 stars', $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		echo '<span class="star ' . ( $i <= $rating ? 'is-filled' : '' ) . '">';
		estatein_icon( 'star' );
		echo '</span>';
	}
	echo '</span>';
}

/**
 * Demo properties used when no Property posts exist yet. Keeps the homepage
 * looking complete for reviewers before real listings are added.
 *
 * @return array
 */
function estatein_demo_properties() {
	return array(
		array(
			'title' => 'Seaside Serenity Villa',
			'desc'  => 'A stunning 4-bedroom, 3-bathroom villa in a peaceful suburban neighborhood.',
			'beds'  => 4,
			'baths' => 3,
			'style' => 'Villa',
			'price' => '$550,000',
		),
		array(
			'title' => 'Metropolitan Haven',
			'desc'  => 'A chic and fully-furnished 2-bedroom apartment with panoramic city views.',
			'beds'  => 2,
			'baths' => 2,
			'style' => 'Apartment',
			'price' => '$650,000',
		),
		array(
			'title' => 'Rustic Retreat Cottage',
			'desc'  => 'An enchanting 3-bedroom cottage nestled in a serene countryside setting.',
			'beds'  => 3,
			'baths' => 3,
			'style' => 'Cottage',
			'price' => '$775,000',
		),
	);
}

/**
 * Demo testimonials fallback.
 *
 * @return array
 */
function estatein_demo_testimonials() {
	return array(
		array(
			'title'  => 'Exceptional Service!',
			'body'   => 'Our experience with Estatein was outstanding. Their team\'s dedication and professionalism made finding our dream home a breeze.',
			'name'   => 'Wade Warren',
			'role'   => 'USA, California',
			'rating' => 5,
		),
		array(
			'title'  => 'Efficient and Reliable',
			'body'   => 'Estatein provided us with top-notch service. They helped us sell our property quickly and at a great price.',
			'name'   => 'Emelie Thomson',
			'role'   => 'USA, Florida',
			'rating' => 5,
		),
		array(
			'title'  => 'Trusted Advisors',
			'body'   => 'The Estatein team guided us through the entire buying process. Their market knowledge is unmatched.',
			'name'   => 'John Mves',
			'role'   => 'USA, Texas',
			'rating' => 5,
		),
	);
}

/**
 * Demo FAQ fallback.
 *
 * @return array
 */
function estatein_demo_faqs() {
	return array(
		array(
			'q' => 'How do I search for properties on Estatein?',
			'a' => 'Use our search bar and filters to browse listings by location, price, property type and more. Save your favourites to revisit anytime.',
		),
		array(
			'q' => 'What documents do I need to sell my property?',
			'a' => 'Typically you\'ll need proof of ownership, a valid ID and recent utility bills. Our agents will guide you through the exact requirements.',
		),
		array(
			'q' => 'How can I contact an Estatein agent?',
			'a' => 'Reach us via the contact form, email or phone. An agent will respond within one business day to assist you.',
		),
	);
}

/**
 * Site statistics shown in the hero.
 *
 * @return array
 */
function estatein_stats() {
	return array(
		array( 'value' => '200+', 'label' => 'Happy Customers' ),
		array( 'value' => '10k+', 'label' => 'Properties For Clients' ),
		array( 'value' => '16+',  'label' => 'Years of Experience' ),
	);
}
