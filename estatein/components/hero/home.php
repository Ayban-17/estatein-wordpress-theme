<?php
/** Homepage hero. Args: title, lead, stats[]. */

$title = isset( $args['title'] ) ? $args['title'] : __( 'Discover Your Dream Property with Estatein', 'estatein' );
$lead  = isset( $args['lead'] ) ? $args['lead'] : __( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'estatein' );
$stats = isset( $args['stats'] ) ? (array) $args['stats'] : estatein_stats();
?>
<section class="hero">
	<div class="container hero__inner">
		<div class="hero__content">
			<h1 class="hero__title"><?php echo esc_html( $title ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( $lead ); ?></p>
			<div class="hero__actions">
				<?php
				estatein_component(
					'button/button',
					array(
						'label'   => __( 'Learn More', 'estatein' ),
						'url'     => home_url( '/about/' ),
						'variant' => 'outline',
					)
				);
				estatein_component(
					'button/button',
					array(
						'label' => __( 'Browse Properties', 'estatein' ),
						'url'   => home_url( '/properties/' ),
					)
				);
				?>
			</div>
			<ul class="stats">
				<?php foreach ( $stats as $stat ) : ?>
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
