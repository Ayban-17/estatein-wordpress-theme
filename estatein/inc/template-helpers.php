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
 * Resolve a named destination to a URL, so links stay correct if slugs change.
 *
 * @param string $key      One of: home, about, services, contact, properties, blog.
 * @param string $fragment Optional anchor, without the leading hash.
 * @return string
 */
function estatein_url( $key = 'home', $fragment = '' ) {
	if ( 'properties' === $key ) {
		$url = get_post_type_archive_link( 'property' );
		$url = $url ? $url : home_url( '/properties/' );
	} elseif ( 'home' === $key ) {
		$url = home_url( '/' );
	} else {
		$page = get_page_by_path( $key );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $key . '/' );
	}

	return $fragment ? trailingslashit( $url ) . '#' . $fragment : $url;
}

/**
 * URL for a bundled theme image (the design assets in assets/images).
 * Real content should use featured images or ACF; these are the defaults.
 *
 * @param string $name File name without extension.
 * @return string
 */
function estatein_img( $name ) {
	// Cutouts ship as PNG, photographs as JPEG; resolve whichever exists.
	$ext = file_exists( ESTATEIN_DIR . '/assets/images/' . $name . '.png' ) ? 'png' : 'jpg';
	return ESTATEIN_URI . '/assets/images/' . $name . '.' . $ext;
}

/**
 * Output an inline SVG icon by name. Inlining avoids extra HTTP requests and
 * lets icons inherit `currentColor`.
 *
 * @param string $name Icon key.
 */
function estatein_icon( $name ) {
	$icons = array(
		// The Estatein brand mark, exported from the Figma source.
		'diamond'  => '<svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M24 48C10.7467 48 0 37.2533 0 24H24V48Z" fill="currentColor"/><path d="M0 0C13.2533 0 24 10.7467 24 24H0V0Z" fill="currentColor"/><path d="M24 48C37.2533 48 48 37.2533 48 24H24V48Z" fill="currentColor"/><path d="M48 24C48 10.7467 37.2533 0 24 0V24H48Z" fill="currentColor"/></svg>',
		'arrow'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'bed'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 18v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5M3 18h18M3 18v2M21 18v2M6 11V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'bath'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3ZM6 12V6a2 2 0 0 1 2-2 2 2 0 0 1 2 2M6 19l-1 2M18 19l1 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'villa'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 11 12 4l9 7M5 10v9h14v-9M10 19v-5h4v5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'star'     => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.5 15 9l7 .6-5.3 4.6 1.6 6.8L12 17.8 5.7 21l1.6-6.8L2 9.6 9 9l3-6.5Z"/></svg>',
		'mail'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6"/></svg>',
		'phone'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5c0-1 1-2 2-2h2l2 5-2 1a11 11 0 0 0 5 5l1-2 5 2v2c0 1-1 2-2 2A16 16 0 0 1 4 5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'pin'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.3 7-11a7 7 0 0 0-14 0c0 4.7 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>',
		'sparkle'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c.6 4.9 2.5 6.8 7.4 7.4-4.9.6-6.8 2.5-7.4 7.4-.6-4.9-2.5-6.8-7.4-7.4C9.5 8.8 11.4 6.9 12 2Z"/></svg>',
		'twitter'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 5.9c-.7.3-1.5.5-2.3.6.8-.5 1.4-1.3 1.7-2.2-.8.5-1.6.8-2.5 1a3.9 3.9 0 0 0-6.7 3.5A11 11 0 0 1 4.1 4.6a3.9 3.9 0 0 0 1.2 5.2c-.6 0-1.2-.2-1.7-.5 0 1.9 1.3 3.5 3.1 3.8-.5.2-1.1.2-1.7.1a3.9 3.9 0 0 0 3.6 2.7A7.8 7.8 0 0 1 3 17.5a11 11 0 0 0 6 1.7c7.2 0 11.1-6 11.1-11.1v-.5c.8-.6 1.4-1.3 1.9-2.1Z"/></svg>',
		'send'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 3 10.5 13.5M21 3l-6.8 18-3.7-7.5L3 9.8 21 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'grid'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.6"/></svg>',
		'spark'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'shield'   => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3l7 3v5.5c0 4.3-3 8-7 9.5-4-1.5-7-5.2-7-9.5V6l7-3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'medal'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="15" r="5" stroke="currentColor" stroke-width="1.6"/><path d="M8.5 10.5 6 3h12l-2.5 7.5" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'users'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6"/><path d="M3 20a6 6 0 0 1 12 0M16.5 5.3a3.2 3.2 0 0 1 0 5.9M18 20a5.5 5.5 0 0 0-2-4.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'heart'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A4.2 4.2 0 0 1 12 8a4.2 4.2 0 0 1 7 2.7c0 4.9-7 9.3-7 9.3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'search'   => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'arrow-ne' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 17 17 7M9 7h8v8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'share'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="18" cy="5" r="2.6" stroke="currentColor" stroke-width="1.6"/><circle cx="6" cy="12" r="2.6" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="19" r="2.6" stroke="currentColor" stroke-width="1.6"/><path d="m8.4 10.8 7.2-4.2M8.4 13.2l7.2 4.2" stroke="currentColor" stroke-width="1.6"/></svg>',
		'bars'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 20V12M12 20V5M19 20v-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>',
		'pie'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9h-9V3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M15 3.6A9 9 0 0 1 20.4 9H15V3.6Z" fill="currentColor"/></svg>',
		'layers'   => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><ellipse cx="12" cy="6" rx="7.5" ry="3" stroke="currentColor" stroke-width="1.6"/><path d="M4.5 6v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3V6M4.5 12v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v-6" stroke="currentColor" stroke-width="1.6"/></svg>',
		'megaphone'=> '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10v4a2 2 0 0 0 2 2h2l6 4V4L8 8H6a2 2 0 0 0-2 2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M18 9.5a3.5 3.5 0 0 1 0 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'squares'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2" opacity=".55"/><rect x="3" y="14" width="7" height="7" rx="2" opacity=".55"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>',
		'tools'    => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.5 6.5a3.5 3.5 0 0 0 4.6 4.6L21 13l-8 8-2-2 8-8-1.9-1.9A3.5 3.5 0 0 0 14.5 6.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m3 6 3-3 4 4-3 3-4-4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'compass'  => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z" fill="currentColor"/></svg>',
		'sun'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M5 5l1.8 1.8M17.2 17.2 19 19M19 5l-1.8 1.8M6.8 17.2 5 19" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'droplet'  => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3s6 6.2 6 10a6 6 0 0 1-12 0c0-3.8 6-10 6-10Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'bulb'     => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.5.4.8 1 .8 1.6v.5h5.4v-.5c0-.6.3-1.2.8-1.6A6 6 0 0 0 12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'building' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 21V6.5L11 3v18M11 21h9V10l-9-3.5M7 9v0M7 13v0M7 17v0M15 12v0M15 16v0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'wallet'   => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2.5" stroke="currentColor" stroke-width="1.6"/><path d="M3 10h18M16.5 14.5h1.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'box'      => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 3.5 7.5v9L12 21l8.5-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M3.5 7.5 12 12m0 0 8.5-4.5M12 12v9" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'calendar' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2.5" stroke="currentColor" stroke-width="1.6"/><path d="M3.5 10h17M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
		'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1Z"/></svg>',
		'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.9 8H4v12h2.9V8ZM5.4 3.5a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4ZM20 13.4c0-3.2-1.9-4.7-4-4.7-1.6 0-2.4.9-2.8 1.5V8H10.3v12h2.9v-6.3c0-1.4.9-2.1 1.9-2.1 1 0 1.9.6 1.9 2V20H20v-6.6Z"/></svg>',
		'youtube'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12s0-3.2-.4-4.7a2.5 2.5 0 0 0-1.7-1.8C18.3 5 12 5 12 5s-6.3 0-7.9.5a2.5 2.5 0 0 0-1.7 1.8C2 8.8 2 12 2 12s0 3.2.4 4.7c.2.9.9 1.6 1.7 1.8 1.6.5 7.9.5 7.9.5s6.3 0 7.9-.5a2.5 2.5 0 0 0 1.7-1.8c.4-1.5.4-4.7.4-4.7ZM10 15.2V8.8l5.2 3.2-5.2 3.2Z"/></svg>',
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
			'image' => 'property-seaside-villa',
		),
		array(
			'title' => 'Metropolitan Haven',
			'desc'  => 'A chic and fully-furnished 2-bedroom apartment with panoramic city views.',
			'beds'  => 2,
			'baths' => 2,
			'style' => 'Villa',
			'price' => '$550,000',
			'image' => 'property-metropolitan-haven',
		),
		array(
			'title' => 'Rustic Retreat Cottage',
			'desc'  => 'An elegant 3-bedroom, 2.5-bathroom townhouse in a gated community.',
			'beds'  => 3,
			'baths' => 3,
			'style' => 'Villa',
			'price' => '$550,000',
			'image' => 'property-rustic-retreat',
		),
		array(
			'title' => 'Modern Luxe Apartment',
			'desc'  => 'A light-filled 2-bedroom apartment with open-plan living and city access.',
			'beds'  => 2,
			'baths' => 2,
			'style' => 'Apartment',
			'price' => '$480,000',
			'image' => 'interior-living-light',
		),
		array(
			'title' => 'Urban Loft Retreat',
			'desc'  => 'A refined 1-bedroom loft with warm interiors and a private balcony.',
			'beds'  => 1,
			'baths' => 1,
			'style' => 'Loft',
			'price' => '$395,000',
			'image' => 'interior-bedroom',
		),
		array(
			'title' => 'Garden View Residence',
			'desc'  => 'A spacious 3-bedroom residence overlooking landscaped private gardens.',
			'beds'  => 3,
			'baths' => 2,
			'style' => 'Residence',
			'price' => '$620,000',
			'image' => 'interior-living-rug',
		),
	);
}

/**
 * Demo listings for the Properties archive, which shows a category tag
 * rather than the bed/bath specs used on the homepage.
 *
 * @return array
 */
function estatein_demo_listings() {
	return array(
		array(
			'title'    => 'Seaside Serenity Villa',
			'category' => 'Coastal Escapes - Where Waves Beckon',
			'excerpt'  => 'Wake up to the soothing melody of waves. This beachfront villa offers',
			'price'    => '$1,250,000',
			'image'    => estatein_img( 'property-seaside-villa' ),
		),
		array(
			'title'    => 'Metropolitan Haven',
			'category' => 'Urban Oasis - Life in the Heart of the City',
			'excerpt'  => 'Immerse yourself in the energy of the city. This modern apartment in the heart',
			'price'    => '$650,000',
			'image'    => estatein_img( 'property-metropolitan-haven' ),
		),
		array(
			'title'    => 'Rustic Retreat Cottage',
			'category' => 'Countryside Charm - Escape to Nature\'s Embrace',
			'excerpt'  => 'Find tranquility in the countryside. This charming cottage is nestled amidst rolling hills',
			'price'    => '$350,000',
			'image'    => estatein_img( 'property-rustic-retreat' ),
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
			'body'   => 'Our experience with Estatein was outstanding. Their team\'s dedication and professionalism made finding our dream home a breeze. Highly recommended!',
			'name'   => 'Wade Warren',
			'role'   => 'USA, California',
			'rating' => 5,
		),
		array(
			'title'  => 'Efficient and Reliable',
			'body'   => 'Estatein provided us with top-notch service. They helped us sell our property quickly and at a great price. We couldn\'t be happier with the results.',
			'name'   => 'Emelie Thomson',
			'role'   => 'USA, Florida',
			'rating' => 5,
		),
		array(
			'title'  => 'Trusted Advisors',
			'body'   => 'The Estatein team guided us through the entire buying process. Their knowledge and commitment to our needs were impressive. Thank you for your support!',
			'name'   => 'John Mans',
			'role'   => 'USA, Nevada',
			'rating' => 5,
		),
		array(
			'title'  => 'A Seamless Process',
			'body'   => 'From the first viewing to the final signature, everything was handled with care. We never felt rushed or left in the dark.',
			'name'   => 'Amelia Hart',
			'role'   => 'USA, Oregon',
			'rating' => 5,
		),
		array(
			'title'  => 'Genuinely Helpful',
			'body'   => 'The team took time to understand exactly what we were after and only showed us places that fit. That saved us weeks.',
			'name'   => 'Daniel Okoro',
			'role'   => 'USA, Illinois',
			'rating' => 5,
		),
		array(
			'title'  => 'Worth Every Penny',
			'body'   => 'Their valuation was spot on and the sale closed above asking. We would use Estatein again without hesitation.',
			'name'   => 'Priya Raman',
			'role'   => 'USA, Washington',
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
