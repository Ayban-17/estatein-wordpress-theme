<?php
/** Carousel counter and arrows. Args: current, total. */

$current = isset( $args['current'] ) ? (int) $args['current'] : 1;
$total   = isset( $args['total'] ) ? (int) $args['total'] : 1;
?>
<div class="carousel-nav">
	<p class="carousel-nav__count">
		<b><?php echo esc_html( zeroise( $current, 2 ) ); ?></b>
		<?php
		printf(
			/* translators: %s: total number of items. */
			esc_html__( 'of %s', 'estatein' ),
			esc_html( $total )
		);
		?>
	</p>
	<div class="carousel-nav__btns">
		<button type="button" class="carousel-nav__btn carousel-nav__btn--prev" aria-label="<?php esc_attr_e( 'Previous', 'estatein' ); ?>">
			<?php estatein_icon( 'arrow' ); ?>
		</button>
		<button type="button" class="carousel-nav__btn carousel-nav__btn--next" aria-label="<?php esc_attr_e( 'Next', 'estatein' ); ?>">
			<?php estatein_icon( 'arrow' ); ?>
		</button>
	</div>
</div>
