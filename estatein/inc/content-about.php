<?php
/** Default About-page content, matching the Figma design. Filterable so a client can override without editing templates. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand values.
 *
 * @return array
 */
function estatein_values() {
	return apply_filters(
		'estatein_values',
		array(
			array(
				'icon'  => 'star',
				'title' => __( 'Trust', 'estatein' ),
				'body'  => __( 'Trust is the cornerstone of every successful real estate transaction.', 'estatein' ),
			),
			array(
				'icon'  => 'medal',
				'title' => __( 'Excellence', 'estatein' ),
				'body'  => __( 'We set the bar high for ourselves. From the properties we list to the services we provide.', 'estatein' ),
			),
			array(
				'icon'  => 'users',
				'title' => __( 'Client-Centric', 'estatein' ),
				'body'  => __( 'Your dreams and needs are at the center of our universe. We listen, understand.', 'estatein' ),
			),
			array(
				'icon'  => 'heart',
				'title' => __( 'Our Commitment', 'estatein' ),
				'body'  => __( 'We are dedicated to providing you with the highest level of service, professionalism, and support.', 'estatein' ),
			),
		)
	);
}

/**
 * Company achievements.
 *
 * @return array
 */
function estatein_achievements() {
	return apply_filters(
		'estatein_achievements',
		array(
			array(
				'title' => __( '3+ Years of Excellence', 'estatein' ),
				'body'  => __( 'With over 3 years in the industry, we\'ve amassed a wealth of knowledge and experience, becoming a go-to resource for all things real estate.', 'estatein' ),
			),
			array(
				'title' => __( 'Happy Clients', 'estatein' ),
				'body'  => __( 'Our greatest achievement is the satisfaction of our clients. Their success stories fuel our passion for what we do.', 'estatein' ),
			),
			array(
				'title' => __( 'Industry Recognition', 'estatein' ),
				'body'  => __( 'We\'ve earned the respect of our peers and industry leaders, with accolades and awards that reflect our commitment to excellence.', 'estatein' ),
			),
		)
	);
}

/**
 * The six-step buying process.
 *
 * @return array
 */
function estatein_steps() {
	return apply_filters(
		'estatein_steps',
		array(
			array(
				'step'  => __( 'Step 01', 'estatein' ),
				'title' => __( 'Discover a World of Possibilities', 'estatein' ),
				'body'  => __( 'Your journey begins with exploring our carefully curated property listings. Use our intuitive search tools to filter properties based on your preferences, including location, type, size, and budget.', 'estatein' ),
			),
			array(
				'step'  => __( 'Step 02', 'estatein' ),
				'title' => __( 'Narrowing Down Your Choices', 'estatein' ),
				'body'  => __( 'Once you\'ve found properties that catch your eye, save them to your account or make a shortlist. This allows you to compare and revisit your favorites as you make your decision.', 'estatein' ),
			),
			array(
				'step'  => __( 'Step 03', 'estatein' ),
				'title' => __( 'Personalized Guidance', 'estatein' ),
				'body'  => __( 'Have questions about a property or need more information? Our dedicated team of real estate experts is just a call or message away.', 'estatein' ),
			),
			array(
				'step'  => __( 'Step 04', 'estatein' ),
				'title' => __( 'See It for Yourself', 'estatein' ),
				'body'  => __( 'Arrange viewings of the properties you\'re interested in. We\'ll coordinate with the property owners and accompany you to ensure you get a firsthand look at your potential new home.', 'estatein' ),
			),
			array(
				'step'  => __( 'Step 05', 'estatein' ),
				'title' => __( 'Making Informed Decisions', 'estatein' ),
				'body'  => __( 'Before making an offer, our team will assist you with due diligence, including property inspections, legal checks, and market analysis. We want you to be fully informed and confident in your choice.', 'estatein' ),
			),
			array(
				'step'  => __( 'Step 06', 'estatein' ),
				'title' => __( 'Getting the Best Deal', 'estatein' ),
				'body'  => __( 'We\'ll help you negotiate the best terms and prepare your offer. Our goal is to secure the property at the right price and on favorable terms.', 'estatein' ),
			),
		)
	);
}

/**
 * Team members. Replaced by the Team CPT once populated.
 *
 * @return array
 */
function estatein_team() {
	return apply_filters(
		'estatein_team',
		array(
			array(
				'name'       => __( 'Max Mitchell', 'estatein' ),
				'image'      => estatein_img( 'team-max-mitchell' ),
				'role'       => __( 'Founder', 'estatein' ),
				'social_url' => '#',
			),
			array(
				'name'       => __( 'Sarah Johnson', 'estatein' ),
				'image'      => estatein_img( 'team-sarah-johnson' ),
				'role'       => __( 'Chief Real Estate Officer', 'estatein' ),
				'social_url' => '#',
			),
			array(
				'name'       => __( 'David Brown', 'estatein' ),
				'image'      => estatein_img( 'team-david-brown' ),
				'role'       => __( 'Head of Property Management', 'estatein' ),
				'social_url' => '#',
			),
			array(
				'name'       => __( 'Michael Turner', 'estatein' ),
				'image'      => estatein_img( 'team-michael-turner' ),
				'role'       => __( 'Legal Counsel', 'estatein' ),
				'social_url' => '#',
			),
		)
	);
}

/**
 * Valued clients.
 *
 * @return array
 */
function estatein_clients() {
	return apply_filters(
		'estatein_clients',
		array(
			array(
				'name'     => __( 'ABC Corporation', 'estatein' ),
				'since'    => '2019',
				'url'      => '#',
				'domain'   => __( 'Commercial Real Estate', 'estatein' ),
				'category' => __( 'Luxury Home Development', 'estatein' ),
				'quote'    => __( 'Estatein\'s expertise in finding the perfect office space for our expanding operations was invaluable. They truly understand our business needs.', 'estatein' ),
			),
			array(
				'name'     => __( 'GreenTech Enterprises', 'estatein' ),
				'since'    => '2018',
				'url'      => '#',
				'domain'   => __( 'Commercial Real Estate', 'estatein' ),
				'category' => __( 'Retail Space', 'estatein' ),
				'quote'    => __( 'Estatein\'s ability to identify prime retail locations helped us expand our brand presence. They are a trusted partner in our growth.', 'estatein' ),
			),
			array(
				'name'     => __( 'Harbour & Co.', 'estatein' ),
				'since'    => '2020',
				'url'      => '#',
				'domain'   => __( 'Hospitality', 'estatein' ),
				'category' => __( 'Boutique Hotels', 'estatein' ),
				'quote'    => __( 'They sourced two waterfront sites that matched our brief exactly. The market insight they brought was genuinely hard to find elsewhere.', 'estatein' ),
			),
			array(
				'name'     => __( 'Northline Logistics', 'estatein' ),
				'since'    => '2021',
				'url'      => '#',
				'domain'   => __( 'Industrial', 'estatein' ),
				'category' => __( 'Warehousing', 'estatein' ),
				'quote'    => __( 'Estatein understood our operational requirements from day one and negotiated terms that gave us room to scale.', 'estatein' ),
			),
		)
	);
}
