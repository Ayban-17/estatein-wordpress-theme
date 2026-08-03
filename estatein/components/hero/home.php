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
			<ul class="stats stats--boxed">
				<?php foreach ( $stats as $stat ) : ?>
					<li class="stats__item">
						<span class="stats__value"><?php echo esc_html( $stat['value'] ); ?></span>
						<span class="stats__label"><?php echo esc_html( $stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="hero__media">
			<?php
			// Circular badge that straddles the copy and the image in the design.
			$badge_text = __( 'Discover Your Dream Property  •  ', 'estatein' );
			?>
			<span class="hero__badge" aria-hidden="true">
				<svg viewBox="0 0 120 120">
					<defs><path id="hero-badge-arc" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0"/></defs>
					<text><textPath href="#hero-badge-arc"><?php echo esc_html( str_repeat( $badge_text, 2 ) ); ?></textPath></text>
				</svg>
				<span class="hero__badge-arrow"><?php estatein_icon( 'arrow-ne' ); ?></span>
			</span>
			<?php if ( ! empty( $args['image'] ) ) : ?>
				<img class="hero__image" src="<?php echo esc_url( $args['image'] ); ?>" alt="" fetchpriority="high">
			<?php else : ?>
				<span class="hero__placeholder" aria-hidden="true"></span>
			<?php endif; ?>
		</div>
	</div>
</section>
