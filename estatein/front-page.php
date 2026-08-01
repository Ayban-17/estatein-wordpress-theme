<?php
/**
 * The homepage template. Assembles the Estatein landing sections. If a static
 * front page has content it is shown above the property/testimonial/FAQ blocks.
 *
 * @package Estatein
 */

get_header();
?>

<!-- HERO -->
<section class="hero">
	<div class="container hero__inner">
		<div class="hero__content">
			<h1 class="hero__title"><?php esc_html_e( 'Discover Your Dream Property with Estatein', 'estatein' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'estatein' ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn More', 'estatein' ); ?></a>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/properties/' ) ); ?>"><?php esc_html_e( 'Browse Properties', 'estatein' ); ?></a>
			</div>
			<ul class="stats">
				<?php foreach ( estatein_stats() as $stat ) : ?>
					<li class="stats__item">
						<span class="stats__value"><?php echo esc_html( $stat['value'] ); ?></span>
						<span class="stats__label"><?php echo esc_html( $stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="hero__media" aria-hidden="true">
			<div class="hero__card hero__card--1"></div>
			<div class="hero__card hero__card--2"></div>
			<div class="hero__glow"></div>
		</div>
	</div>
</section>

<!-- FEATURED PROPERTIES -->
<section class="section properties">
	<div class="container">
		<header class="section__head">
			<div>
				<h2 class="section__title"><?php esc_html_e( 'Featured Properties', 'estatein' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.', 'estatein' ); ?></p>
			</div>
			<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/properties/' ) ); ?>"><?php esc_html_e( 'View All Properties', 'estatein' ); ?></a>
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
					get_template_part( 'template-parts/card', 'property' );
				endwhile;
				wp_reset_postdata();
			else :
				// No property posts yet — render on-brand demo cards.
				foreach ( estatein_demo_properties() as $p ) :
					get_template_part(
						'template-parts/card',
						'property-demo',
						array( 'property' => $p )
					);
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<!-- TESTIMONIALS -->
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
					?>
					<article class="tcard">
						<?php estatein_stars( estatein_field( 'rating', get_the_ID(), 5 ) ); ?>
						<h3 class="tcard__title"><?php the_title(); ?></h3>
						<div class="tcard__body"><?php the_content(); ?></div>
						<footer class="tcard__author">
							<span class="tcard__avatar"><?php echo esc_html( strtoupper( substr( get_the_title(), 0, 1 ) ) ); ?></span>
							<span>
								<strong><?php echo esc_html( get_post_meta( get_the_ID(), 'client_name', true ) ? get_post_meta( get_the_ID(), 'client_name', true ) : get_the_title() ); ?></strong>
								<small><?php echo esc_html( estatein_field( 'client_role', get_the_ID() ) ); ?></small>
							</span>
						</footer>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_demo_testimonials() as $t ) :
					?>
					<article class="tcard">
						<?php estatein_stars( $t['rating'] ); ?>
						<h3 class="tcard__title"><?php echo esc_html( $t['title'] ); ?></h3>
						<p class="tcard__body"><?php echo esc_html( $t['body'] ); ?></p>
						<footer class="tcard__author">
							<span class="tcard__avatar"><?php echo esc_html( strtoupper( substr( $t['name'], 0, 1 ) ) ); ?></span>
							<span>
								<strong><?php echo esc_html( $t['name'] ); ?></strong>
								<small><?php echo esc_html( $t['role'] ); ?></small>
							</span>
						</footer>
					</article>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="section faq">
	<div class="container">
		<header class="section__head">
			<div>
				<h2 class="section__title"><?php esc_html_e( 'Frequently Asked Questions', 'estatein' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Find answers to common questions about Estatein\'s services, property listings, and the buying or selling process.', 'estatein' ); ?></p>
			</div>
			<a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'View All FAQ\'s', 'estatein' ); ?></a>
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
					?>
					<details class="fcard">
						<summary class="fcard__q"><?php the_title(); ?></summary>
						<div class="fcard__a"><?php the_content(); ?></div>
					</details>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				foreach ( estatein_demo_faqs() as $f ) :
					?>
					<details class="fcard">
						<summary class="fcard__q"><?php echo esc_html( $f['q'] ); ?></summary>
						<p class="fcard__a"><?php echo esc_html( $f['a'] ); ?></p>
					</details>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</section>

<?php
get_footer();
