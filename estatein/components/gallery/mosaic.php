<?php
/**
 * "Explore Estatein's World" photo mosaic with an inline text block.
 * Args: title, body, images[] (6 URLs; placeholders render when empty).
 */

$title  = isset( $args['title'] ) ? $args['title'] : '';
$body   = isset( $args['body'] ) ? $args['body'] : '';
$images = isset( $args['images'] ) ? (array) $args['images'] : array();

// Six slots; the text block sits in slot 6's row on desktop.
$slots = array_pad( array_slice( $images, 0, 6 ), 6, '' );
?>
<div class="mosaic">
	<?php foreach ( $slots as $i => $image ) : ?>
		<?php if ( 5 === $i ) : ?>
			<div class="mosaic__text">
				<?php
				estatein_component(
					'section/heading',
					array(
						'title' => $title,
						'lead'  => $body,
					)
				);
				?>
			</div>
		<?php endif; ?>
		<figure class="mosaic__item mosaic__item--<?php echo esc_attr( $i + 1 ); ?>">
			<?php if ( $image ) : ?>
				<img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy">
			<?php else : ?>
				<span class="mosaic__placeholder"></span>
			<?php endif; ?>
		</figure>
	<?php endforeach; ?>
</div>
