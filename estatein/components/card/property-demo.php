<?php
/** Property card rendered from a demo-content array. Args: property. */

$p = isset( $args['property'] ) ? $args['property'] : array();
if ( empty( $p ) ) {
	return;
}
?>
<article class="pcard">
	<span class="pcard__media" aria-hidden="true">
		<?php if ( ! empty( $p['image'] ) ) : ?>
			<img src="<?php echo esc_url( estatein_img( $p['image'] ) ); ?>" alt="" loading="lazy">
		<?php else : ?>
			<span class="pcard__placeholder"></span>
		<?php endif; ?>
	</span>
	<div class="pcard__body">
		<h3 class="pcard__title"><?php echo esc_html( $p['title'] ); ?></h3>
		<p class="pcard__desc">
			<?php echo esc_html( $p['desc'] ); ?>
			<a class="pcard__more" href="<?php echo esc_url( estatein_url( 'properties' ) ); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
		</p>

		<ul class="pcard__tags">
			<li><?php estatein_icon( 'bed' ); ?><?php echo esc_html( $p['beds'] . '-Bedroom' ); ?></li>
			<li><?php estatein_icon( 'bath' ); ?><?php echo esc_html( $p['baths'] . '-Bathroom' ); ?></li>
			<li><?php estatein_icon( 'villa' ); ?><?php echo esc_html( $p['style'] ); ?></li>
		</ul>

		<div class="pcard__foot">
			<div class="pcard__price">
				<small><?php esc_html_e( 'Price', 'estatein' ); ?></small>
				<strong><?php echo esc_html( $p['price'] ); ?></strong>
			</div>
			<?php
			estatein_component(
				'button/button',
				array(
					'label'     => __( 'View Property Details', 'estatein' ),
					'url'       => estatein_url( 'properties' ),
					'modifiers' => array( 'sm' ),
				)
			);
			?>
		</div>
	</div>
</article>
