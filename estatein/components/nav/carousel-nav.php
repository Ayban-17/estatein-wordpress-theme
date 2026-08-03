<?php
/**
 * Carousel counter and arrows.
 *
 * Args: target (selector of the track to drive), current, total,
 * prev_url / next_url (when the arrows should be real pagination links).
 */

$target   = isset( $args['target'] ) ? $args['target'] : '';
$current  = isset( $args['current'] ) ? (int) $args['current'] : 1;
$total    = isset( $args['total'] ) ? (int) $args['total'] : 1;
$prev_url = isset( $args['prev_url'] ) ? $args['prev_url'] : '';
$next_url = isset( $args['next_url'] ) ? $args['next_url'] : '';

// Links when paginating between pages, buttons when scrolling a track.
$is_links = ( $prev_url || $next_url );

// Nothing to drive: no track to scroll and no other page to link to.
if ( ! $target && ! $is_links ) {
	return;
}
?>
<div class="carousel-nav" <?php echo $target ? 'data-carousel="' . esc_attr( $target ) . '"' : ''; ?>>
	<p class="carousel-nav__count">
		<b data-carousel-current><?php echo esc_html( zeroise( $current, 2 ) ); ?></b>
		<?php esc_html_e( 'of', 'estatein' ); ?>
		<span data-carousel-total><?php echo esc_html( $total ); ?></span>
	</p>

	<div class="carousel-nav__btns">
		<?php if ( $is_links ) : ?>
			<?php if ( $prev_url ) : ?>
				<a class="carousel-nav__btn carousel-nav__btn--prev" href="<?php echo esc_url( $prev_url ); ?>" rel="prev" aria-label="<?php esc_attr_e( 'Previous page', 'estatein' ); ?>"><?php estatein_icon( 'arrow' ); ?></a>
			<?php else : ?>
				<span class="carousel-nav__btn carousel-nav__btn--prev is-disabled" aria-hidden="true"><?php estatein_icon( 'arrow' ); ?></span>
			<?php endif; ?>

			<?php if ( $next_url ) : ?>
				<a class="carousel-nav__btn carousel-nav__btn--next" href="<?php echo esc_url( $next_url ); ?>" rel="next" aria-label="<?php esc_attr_e( 'Next page', 'estatein' ); ?>"><?php estatein_icon( 'arrow' ); ?></a>
			<?php else : ?>
				<span class="carousel-nav__btn carousel-nav__btn--next is-disabled" aria-hidden="true"><?php estatein_icon( 'arrow' ); ?></span>
			<?php endif; ?>
		<?php else : ?>
			<button type="button" class="carousel-nav__btn carousel-nav__btn--prev" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous', 'estatein' ); ?>"><?php estatein_icon( 'arrow' ); ?></button>
			<button type="button" class="carousel-nav__btn carousel-nav__btn--next" data-carousel-next aria-label="<?php esc_attr_e( 'Next', 'estatein' ); ?>"><?php estatein_icon( 'arrow' ); ?></button>
		<?php endif; ?>
	</div>
</div>
