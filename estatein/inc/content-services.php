<?php
/** Services page content from the Figma. Filterable so a client can override without editing templates. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The four quick-jump tiles under the hero.
 *
 * @return array
 */
function estatein_service_tiles() {
	return apply_filters(
		'estatein_service_tiles',
		array(
			array(
				'icon'  => 'building',
				'label' => __( 'Find Your Dream Home', 'estatein' ),
				'url'   => estatein_url( 'properties' ),
			),
			// Absolute, because these tiles also appear on the homepage where
			// the target sections don't exist.
			array(
				'icon'  => 'wallet',
				'label' => __( 'Unlock Property Value', 'estatein' ),
				'url'   => estatein_url( 'services', 'unlock-property-value' ),
			),
			array(
				'icon'  => 'squares',
				'label' => __( 'Effortless Property Management', 'estatein' ),
				'url'   => estatein_url( 'services', 'property-management' ),
			),
			array(
				'icon'  => 'sun',
				'label' => __( 'Smart Investments, Informed Decisions', 'estatein' ),
				'url'   => estatein_url( 'services', 'smart-investments' ),
			),
		)
	);
}

/**
 * Property selling service categories.
 *
 * @return array
 */
function estatein_selling_services() {
	return apply_filters(
		'estatein_selling_services',
		array(
			array(
				'icon'  => 'bars',
				'title' => __( 'Valuation Mastery', 'estatein' ),
				'body'  => __( 'Discover the true worth of your property with our expert valuation services.', 'estatein' ),
			),
			array(
				'icon'  => 'pie',
				'title' => __( 'Strategic Marketing', 'estatein' ),
				'body'  => __( 'Selling a property requires more than just a listing; it demands a strategic marketing approach.', 'estatein' ),
			),
			array(
				'icon'  => 'layers',
				'title' => __( 'Negotiation Wizardry', 'estatein' ),
				'body'  => __( 'Negotiating the best deal is an art, and our negotiation experts are masters of it.', 'estatein' ),
			),
			array(
				'icon'  => 'megaphone',
				'title' => __( 'Closing Success', 'estatein' ),
				'body'  => __( 'A successful sale is not complete until the closing. We guide you through the intricate closing process.', 'estatein' ),
			),
		)
	);
}

/**
 * Property management service categories.
 *
 * @return array
 */
function estatein_management_services() {
	return apply_filters(
		'estatein_management_services',
		array(
			array(
				'icon'  => 'squares',
				'title' => __( 'Tenant Harmony', 'estatein' ),
				'body'  => __( 'Our Tenant Management services ensure that your tenants have a smooth and reducing vacancies.', 'estatein' ),
			),
			array(
				'icon'  => 'tools',
				'title' => __( 'Maintenance Ease', 'estatein' ),
				'body'  => __( 'Say goodbye to property maintenance headaches. We handle all aspects of property upkeep.', 'estatein' ),
			),
			array(
				'icon'  => 'compass',
				'title' => __( 'Financial Peace of Mind', 'estatein' ),
				'body'  => __( 'Managing property finances can be complex. Our financial experts take care of rent collection', 'estatein' ),
			),
			array(
				'icon'  => 'sun',
				'title' => __( 'Legal Guardian', 'estatein' ),
				'body'  => __( 'Stay compliant with property laws and regulations effortlessly.', 'estatein' ),
			),
		)
	);
}

/**
 * Investment advisory service categories.
 *
 * @return array
 */
function estatein_investment_services() {
	return apply_filters(
		'estatein_investment_services',
		array(
			array(
				'icon'  => 'bars',
				'title' => __( 'Market Insight', 'estatein' ),
				'body'  => __( 'Stay ahead of market trends with our expert Market Analysis. We provide in-depth insights into real estate market conditions', 'estatein' ),
			),
			array(
				'icon'  => 'droplet',
				'title' => __( 'ROI Assessment', 'estatein' ),
				'body'  => __( 'Make investment decisions with confidence. Our ROI Assessment services evaluate the potential returns on your investments', 'estatein' ),
			),
			array(
				'icon'  => 'bulb',
				'title' => __( 'Customized Strategies', 'estatein' ),
				'body'  => __( 'Every investor is unique, and so are their goals. We develop Customized Investment Strategies tailored to your specific needs', 'estatein' ),
			),
			array(
				'icon'  => 'sun',
				'title' => __( 'Diversification Mastery', 'estatein' ),
				'body'  => __( 'Diversify your real estate portfolio effectively. Our experts guide you in spreading your investments across various property types and locations', 'estatein' ),
			),
		)
	);
}
