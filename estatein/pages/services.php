<?php
/**
 * Template Name: Services Page
 *
 * @package Estatein
 */

get_header();
?>

<section class="pheader pheader--services">
	<div class="container">
		<h1 class="pheader__title"><?php esc_html_e( 'Elevate Your Real Estate Experience', 'estatein' ); ?></h1>
		<p class="pheader__lead"><?php esc_html_e( 'Welcome to Estatein, where your real estate aspirations meet expert guidance. Explore our comprehensive range of services, each designed to cater to your unique needs and dreams.', 'estatein' ); ?></p>
	</div>
</section>

<section class="stiles">
	<div class="container stiles__grid">
		<?php
		foreach ( estatein_service_tiles() as $tile ) {
			estatein_component( 'card/service-tile', $tile );
		}
		?>
	</div>
</section>

<section class="section svc-block" id="unlock-property-value">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Unlock Property Value', 'estatein' ),
				'lead'  => __( 'Selling your property should be a rewarding experience, and at Estatein, we make sure it is. Our Property Selling Service is designed to maximize the value of your property, ensuring you get the best deal possible. Explore the categories below to see how we can help you at every step of your selling journey.', 'estatein' ),
			)
		);
		?>
		<div class="svc-grid">
			<?php
			foreach ( estatein_selling_services() as $service ) {
				estatein_component( 'card/service', $service );
			}

			estatein_component(
				'card/service-cta',
				array(
					'title' => __( 'Unlock the Value of Your Property Today', 'estatein' ),
					'body'  => __( 'Ready to unlock the true value of your property? Explore our Property Selling Service categories and let us help you achieve the best deal possible for your valuable asset.', 'estatein' ),
				)
			);
			?>
		</div>
	</div>
</section>

<section class="section svc-block" id="property-management">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Effortless Property Management', 'estatein' ),
				'lead'  => __( 'Owning a property should be a pleasure, not a hassle. Estatein\'s Property Management Service takes the stress out of property ownership, offering comprehensive solutions tailored to your needs. Explore the categories below to see how we can make property management effortless for you', 'estatein' ),
			)
		);
		?>
		<div class="svc-grid">
			<?php
			foreach ( estatein_management_services() as $service ) {
				estatein_component( 'card/service', $service );
			}

			estatein_component(
				'card/service-cta',
				array(
					'title' => __( 'Experience Effortless Property Management', 'estatein' ),
					'body'  => __( 'Ready to experience hassle-free property management? Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.', 'estatein' ),
				)
			);
			?>
		</div>
	</div>
</section>

<section class="section svc-block svc-block--split" id="smart-investments">
	<div class="container svc-split">
		<div class="svc-split__intro">
			<?php
			estatein_component(
				'section/heading',
				array(
					'title' => __( 'Smart Investments, Informed Decisions', 'estatein' ),
					'lead'  => __( 'Building a real estate portfolio requires a strategic approach. Estatein\'s Investment Advisory Service empowers you to make smart investments and informed decisions.', 'estatein' ),
				)
			);

			estatein_component(
				'card/service-cta',
				array(
					'title'  => __( 'Unlock Your Investment Potential', 'estatein' ),
					'body'   => __( 'Explore our Property Management Service categories and let us handle the complexities while you enjoy the benefits of property ownership.', 'estatein' ),
					'layout' => 'stacked',
				)
			);
			?>
		</div>

		<div class="svc-split__grid">
			<?php
			foreach ( estatein_investment_services() as $service ) {
				estatein_component( 'card/service', $service );
			}
			?>
		</div>
	</div>
</section>

<?php
get_footer();
