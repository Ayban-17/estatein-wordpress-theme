<?php
/** Property card for a real Property post; expects the current post in The Loop. */

$beds  = estatein_field( 'bedrooms', get_the_ID() );
$baths = estatein_field( 'bathrooms', get_the_ID() );
$style = estatein_field( 'property_style', get_the_ID(), 'Property' );
$price = estatein_field( 'price', get_the_ID() );
?>
<article <?php post_class( 'pcard' ); ?>>
	<a class="pcard__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'estatein_property', array( 'loading' => 'lazy', 'alt' => get_the_title() ) );
		} else {
			echo '<span class="pcard__placeholder"></span>';
		}
		?>
	</a>
	<div class="pcard__body">
		<h3 class="pcard__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="pcard__desc">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 14 ) ); ?>
			<a class="pcard__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
		</p>

		<ul class="pcard__tags">
			<?php if ( $beds ) : ?><li><?php estatein_icon( 'bed' ); ?><?php echo esc_html( $beds . '-Bedroom' ); ?></li><?php endif; ?>
			<?php if ( $baths ) : ?><li><?php estatein_icon( 'bath' ); ?><?php echo esc_html( $baths . '-Bathroom' ); ?></li><?php endif; ?>
			<li><?php estatein_icon( 'villa' ); ?><?php echo esc_html( $style ); ?></li>
		</ul>

		<div class="pcard__foot">
			<div class="pcard__price">
				<small><?php esc_html_e( 'Price', 'estatein' ); ?></small>
				<strong><?php echo esc_html( $price ? $price : __( 'On request', 'estatein' ) ); ?></strong>
			</div>
			<?php
			estatein_component(
				'button/button',
				array(
					'label'     => __( 'View Property Details', 'estatein' ),
					'url'       => get_permalink(),
					'modifiers' => array( 'sm' ),
				)
			);
			?>
		</div>
	</div>
</article>
