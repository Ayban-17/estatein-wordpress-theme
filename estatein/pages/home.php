<?php
/** Homepage: hero, featured properties, testimonials and FAQ sections. */

get_header();

estatein_component( 'hero/home' );
?>

<section class="stiles">
	<div class="container stiles__grid">
		<?php
		foreach ( estatein_service_tiles() as $tile ) {
			estatein_component( 'card/service-tile', $tile );
		}
		?>
	</div>
</section>

<section class="section properties" id="featured-properties">
	<div class="container">
		<div class="faqs__head">
			<?php
			estatein_component(
				'section/heading',
				array(
					'title' => __( 'Featured Properties', 'estatein' ),
					'lead'  => __( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein. Click "View Details" for more information.', 'estatein' ),
				)
			);

			estatein_component(
				'button/button',
				array(
					'label'   => __( 'View All Properties', 'estatein' ),
					'url'     => estatein_url( 'properties' ),
					'variant' => 'outline',
				)
			);
			?>
		</div>

		<div class="carousel-track" id="featured-track">
			<?php
			$featured = new WP_Query(
				array(
					'post_type'      => 'property',
					'posts_per_page' => 6,
					'meta_query'     => array(
						array(
							'key'     => 'is_featured',
							'value'   => '1',
							'compare' => '=',
						),
					),
				)
			);

			// Fall back to latest properties if none are flagged featured.
			if ( ! $featured->have_posts() ) {
				$featured = new WP_Query(
					array(
						'post_type'      => 'property',
						'posts_per_page' => 6,
					)
				);
			}

			if ( $featured->have_posts() ) :
				while ( $featured->have_posts() ) :
					$featured->the_post();
					estatein_component( 'card/property' );
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_demo_properties() as $p ) :
					estatein_component( 'card/property-demo', array( 'property' => $p ) );
				endforeach;
			endif;
			?>
		</div>

		<?php
		estatein_component(
			'nav/carousel-nav',
			array(
				'target'  => '#featured-track',
				'current' => 1,
				'total'   => 60,
			)
		);
		?>
	</div>
</section>

<section class="section testimonials" id="testimonials">
	<div class="container">
		<div class="faqs__head">
			<?php
			estatein_component(
				'section/heading',
				array(
					'title' => __( 'What Our Clients Say', 'estatein' ),
					'lead'  => __( 'Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.', 'estatein' ),
				)
			);

			estatein_component(
				'button/button',
				array(
					'label'   => __( 'View All Testimonials', 'estatein' ),
					'url'     => estatein_url( 'about' ),
					'variant' => 'outline',
				)
			);
			?>
		</div>

		<div class="carousel-track" id="testimonial-track">
			<?php
			$t_query = new WP_Query(
				array(
					'post_type'      => 'testimonial',
					'posts_per_page' => 6,
				)
			);

			if ( $t_query->have_posts() ) :
				while ( $t_query->have_posts() ) :
					$t_query->the_post();
					$client_name = get_post_meta( get_the_ID(), 'client_name', true );

					estatein_component(
						'testimonial/card',
						array(
							'rating'    => estatein_field( 'rating', get_the_ID(), 5 ),
							'title'     => get_the_title(),
							'body'      => estatein_content_html(),
							'body_html' => true,
							'name'      => $client_name ? $client_name : get_the_title(),
							'role'      => estatein_field( 'client_role', get_the_ID() ),
							'avatar'    => get_the_title(),
						)
					);
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_demo_testimonials() as $t ) :
					estatein_component(
						'testimonial/card',
						array(
							'rating' => $t['rating'],
							'title'  => $t['title'],
							'body'   => $t['body'],
							'name'   => $t['name'],
							'role'   => $t['role'],
						)
					);
				endforeach;
			endif;
			?>
		</div>

		<?php
		estatein_component(
			'nav/carousel-nav',
			array(
				'target'  => '#testimonial-track',
				'current' => 1,
				'total'   => 10,
			)
		);
		?>
	</div>
</section>

<section class="section faq" id="faq">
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

		<div class="carousel-track" id="faq-track">
			<?php
			$faq_query = new WP_Query(
				array(
					'post_type'      => 'faq',
					'posts_per_page' => 6,
				)
			);

			if ( $faq_query->have_posts() ) :
				while ( $faq_query->have_posts() ) :
					$faq_query->the_post();
					estatein_component(
						'card/faq-detail',
						array(
							'question' => get_the_title(),
							'answer'   => wp_strip_all_tags( get_the_excerpt() ),
						)
					);
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_property_faqs() as $f ) :
					estatein_component(
						'card/faq-detail',
						array(
							'question' => $f['q'],
							'answer'   => $f['a'],
						)
					);
				endforeach;
			endif;
			?>
		</div>

		<?php
		estatein_component(
			'nav/carousel-nav',
			array(
				'target'  => '#faq-track',
				'current' => 1,
				'total'   => 10,
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
