<?php
/** Property gallery: thumbnail strip, main images, carousel controls. Args: images[], title. */

$images = isset( $args['images'] ) ? (array) $args['images'] : array();
$title  = isset( $args['title'] ) ? $args['title'] : '';
$count  = $images ? count( $images ) : 7;

// Show placeholders when a listing has no gallery attached yet.
$thumbs = $images ? $images : array_fill( 0, 9, '' );
$mains  = $images ? array_slice( $images, 0, 2 ) : array( '', '' );
?>
<div class="gallery">
	<ul class="gallery__thumbs">
		<?php foreach ( array_slice( $thumbs, 0, 9 ) as $i => $thumb ) : ?>
			<li>
				<button type="button" class="gallery__thumb <?php echo 0 === $i ? 'is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: image number. */ __( 'View image %d', 'estatein' ), $i + 1 ) ); ?>">
					<?php if ( $thumb ) : ?>
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy">
					<?php else : ?>
						<span class="gallery__placeholder"></span>
					<?php endif; ?>
				</button>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="gallery__mains">
		<?php foreach ( $mains as $i => $main ) : ?>
			<figure class="gallery__main">
				<?php if ( $main ) : ?>
					<img src="<?php echo esc_url( $main ); ?>" alt="<?php echo esc_attr( $title ); ?>" <?php echo 0 === $i ? '' : 'loading="lazy"'; ?>>
				<?php else : ?>
					<span class="gallery__placeholder gallery__placeholder--lg"></span>
				<?php endif; ?>
			</figure>
		<?php endforeach; ?>
	</div>

	<div class="gallery__nav">
		<button type="button" class="carousel-nav__btn carousel-nav__btn--prev" aria-label="<?php esc_attr_e( 'Previous image', 'estatein' ); ?>">
			<?php estatein_icon( 'arrow' ); ?>
		</button>
		<ul class="gallery__dots">
			<?php for ( $i = 0; $i < min( 7, $count ); $i++ ) : ?>
				<li class="gallery__dot <?php echo 0 === $i ? 'is-active' : ''; ?>"></li>
			<?php endfor; ?>
		</ul>
		<button type="button" class="carousel-nav__btn carousel-nav__btn--next" aria-label="<?php esc_attr_e( 'Next image', 'estatein' ); ?>">
			<?php estatein_icon( 'arrow' ); ?>
		</button>
	</div>
</div>
