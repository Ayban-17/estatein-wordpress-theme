<?php
/** Single property — gallery, description, enquiry, pricing breakdown, FAQs. */

get_header();

while ( have_posts() ) :
	the_post();

	$property_id = get_the_ID();
	$location    = estatein_field( 'location', $property_id, __( 'Malibu, California', 'estatein' ) );
	$price       = estatein_field( 'price', $property_id, '$1,250,000' );
	$beds        = estatein_field( 'bedrooms', $property_id, '04' );
	$baths       = estatein_field( 'bathrooms', $property_id, '03' );
	$area        = estatein_field( 'area', $property_id, __( '2,500 Square Feet', 'estatein' ) );
	$title       = get_the_title();

	$images = array();
	if ( has_post_thumbnail( $property_id ) ) {
		$images[] = get_the_post_thumbnail_url( $property_id, 'estatein_property_wide' );
	} else {
		foreach ( array( 'property-seaside-villa', 'interior-living-light', 'interior-bedroom', 'interior-living-rug', 'interior-living-dining' ) as $slug ) {
			$images[] = estatein_img( $slug );
		}
	}
	?>

	<article class="property">
		<div class="container">
			<header class="property__head">
				<div class="property__ident">
					<h1 class="property__title"><?php echo esc_html( $title ); ?></h1>
					<p class="property__loc"><?php estatein_icon( 'pin' ); ?><?php echo esc_html( $location ); ?></p>
				</div>
				<p class="property__price">
					<small><?php esc_html_e( 'Price', 'estatein' ); ?></small>
					<strong><?php echo esc_html( $price ); ?></strong>
				</p>
			</header>

			<?php
			estatein_component(
				'property/gallery',
				array(
					'images' => $images,
					'title'  => $title,
				)
			);
			?>

			<div class="property__detail">
				<section class="panel">
					<h2 class="panel__title"><?php esc_html_e( 'Description', 'estatein' ); ?></h2>
					<div class="panel__body entry-content">
						<?php
						if ( get_the_content() ) {
							the_content();
						} else {
							echo '<p>' . esc_html__( 'Discover your own piece of paradise with the Seaside Serenity Villa. With an open floor plan, breathtaking ocean views from every room, and direct access to a pristine sandy beach, this property is the epitome of coastal living.', 'estatein' ) . '</p>';
						}
						?>
					</div>

					<dl class="panel__specs">
						<div>
							<dt><?php estatein_icon( 'bed' ); ?><?php esc_html_e( 'Bedrooms', 'estatein' ); ?></dt>
							<dd><?php echo esc_html( $beds ); ?></dd>
						</div>
						<div>
							<dt><?php estatein_icon( 'bath' ); ?><?php esc_html_e( 'Bathrooms', 'estatein' ); ?></dt>
							<dd><?php echo esc_html( $baths ); ?></dd>
						</div>
						<div>
							<dt><?php estatein_icon( 'box' ); ?><?php esc_html_e( 'Area', 'estatein' ); ?></dt>
							<dd><?php echo esc_html( $area ); ?></dd>
						</div>
					</dl>
				</section>

				<section class="panel">
					<h2 class="panel__title"><?php esc_html_e( 'Key Features and Amenities', 'estatein' ); ?></h2>
					<ul class="features">
						<?php foreach ( estatein_property_features( $property_id ) as $feature ) : ?>
							<li><?php estatein_icon( 'spark' ); ?><span><?php echo esc_html( $feature ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</section>
			</div>
		</div>
	</article>

	<section class="section inquire">
		<div class="container inquire__inner">
			<div class="inquire__intro">
				<?php
				estatein_component(
					'section/heading',
					array(
						/* translators: %s: property name. */
						'title' => sprintf( __( 'Inquire About %s', 'estatein' ), $title ),
						'lead'  => __( 'Interested in this property? Fill out the form below, and our real estate experts will get back to you with more details, including scheduling a viewing and answering any questions you may have.', 'estatein' ),
					)
				);
				?>
			</div>
			<?php
			estatein_component(
				'form/inquire',
				array( 'property' => trim( $title . ', ' . $location, ', ' ) )
			);
			?>
		</div>
	</section>

	<section class="section pricing">
		<div class="container">
			<?php
			estatein_component(
				'section/heading',
				array(
					'title' => __( 'Comprehensive Pricing Details', 'estatein' ),
					/* translators: %s: property name. */
					'lead'  => sprintf( __( 'At Estatein, transparency is key. We want you to have a clear understanding of all costs associated with your property investment. Below, we break down the pricing for %s to help you make an informed decision', 'estatein' ), $title ),
				)
			);
			?>

			<p class="pricing__note">
				<strong><?php esc_html_e( 'Note', 'estatein' ); ?></strong>
				<span><?php esc_html_e( 'The figures provided above are estimates and may vary depending on the property, location, and individual circumstances', 'estatein' ); ?></span>
			</p>

			<div class="pricing__inner">
				<aside class="pricing__listing">
					<small><?php esc_html_e( 'Listing Price', 'estatein' ); ?></small>
					<strong><?php echo esc_html( $price ); ?></strong>
				</aside>

				<div class="pricing__groups">
					<?php
					foreach ( estatein_property_pricing( $property_id ) as $group ) {
						estatein_component( 'property/pricing-group', $group );
					}
					?>
				</div>
			</div>
		</div>
	</section>

	<section class="section faqs">
		<div class="container">
			<div class="faqs__head">
				<?php
				estatein_component(
					'section/heading',
					array(
						'title' => __( 'Frequently Asked Questions', 'estatein' ),
						'lead'  => __( 'Find answers to common questions about Estatein\'s services, property listings, and the real estate process. We\'re here to provide clarity and assist you every step of the way.', 'estatein' ),
					)
				);

				estatein_component(
					'button/button',
					array(
						'label'   => __( 'View All FAQ\'s', 'estatein' ),
						'url'     => estatein_url( 'contact' ),
						'variant' => 'outline',
					)
				);
				?>
			</div>

			<div class="carousel-track" id="property-faq-track">
				<?php
				foreach ( estatein_property_faqs() as $faq ) {
					estatein_component(
						'card/faq-detail',
						array(
							'question' => $faq['q'],
							'answer'   => $faq['a'],
						)
					);
				}
				?>
			</div>

			<?php
			estatein_component(
				'nav/carousel-nav',
				array(
					'target'  => '#property-faq-track',
					'current' => 1,
					'total'   => 10,
				)
			);
			?>
		</div>
	</section>

	<?php
endwhile;

get_footer();
