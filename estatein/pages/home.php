<?php
/** Homepage: hero, featured properties, testimonials and FAQ sections. */

get_header();

estatein_component( 'hero/home' );
?>

<section class="section properties">
	<div class="container">
		<header class="section__head">
			<div>
				<h2 class="section__title"><?php esc_html_e( 'Featured Properties', 'estatein' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.', 'estatein' ); ?></p>
			</div>
			<?php
			estatein_component(
				'button/button',
				array(
					'label'   => __( 'View All Properties', 'estatein' ),
					'url'     => home_url( '/properties/' ),
					'variant' => 'outline',
				)
			);
			?>
		</header>

		<div class="grid grid--3">
			<?php
			$featured = new WP_Query(
				array(
					'post_type'      => 'property',
					'posts_per_page' => 3,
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
						'posts_per_page' => 3,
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
	</div>
</section>

<section class="section testimonials">
	<div class="container">
		<header class="section__head section__head--center">
			<h2 class="section__title"><?php esc_html_e( 'What Our Clients Say', 'estatein' ); ?></h2>
			<p class="section__lead"><?php esc_html_e( 'Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.', 'estatein' ); ?></p>
		</header>

		<div class="grid grid--3">
			<?php
			$t_query = new WP_Query(
				array(
					'post_type'      => 'testimonial',
					'posts_per_page' => 3,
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
	</div>
</section>

<section class="section faq">
	<div class="container">
		<header class="section__head">
			<div>
				<h2 class="section__title"><?php esc_html_e( 'Frequently Asked Questions', 'estatein' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Find answers to common questions about Estatein\'s services, property listings, and the buying or selling process.', 'estatein' ); ?></p>
			</div>
			<?php
			estatein_component(
				'button/button',
				array(
					'label'   => __( 'View All FAQ\'s', 'estatein' ),
					'url'     => home_url( '/contact/' ),
					'variant' => 'outline',
				)
			);
			?>
		</header>

		<div class="grid grid--3 faq__grid">
			<?php
			$faq_query = new WP_Query(
				array(
					'post_type'      => 'faq',
					'posts_per_page' => 3,
				)
			);

			if ( $faq_query->have_posts() ) :
				while ( $faq_query->have_posts() ) :
					$faq_query->the_post();
					estatein_component(
						'faq/item',
						array(
							'question'    => get_the_title(),
							'answer'      => estatein_content_html(),
							'answer_html' => true,
						)
					);
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_demo_faqs() as $f ) :
					estatein_component(
						'faq/item',
						array(
							'question' => $f['q'],
							'answer'   => $f['a'],
						)
					);
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<?php
get_footer();
