<?php
/** Contact tile. Args: icon, label + url, OR links[] for the social variant. */

$icon  = isset( $args['icon'] ) ? $args['icon'] : 'mail';
$label = isset( $args['label'] ) ? $args['label'] : '';
$url   = isset( $args['url'] ) ? $args['url'] : '';
$links = isset( $args['links'] ) ? (array) $args['links'] : array();

// A tile wrapping several links can't itself be an anchor.
$tag        = $links ? 'div' : 'a';
$attributes = $links ? '' : ' href="' . esc_url( $url ) . '"';
?>
<<?php echo esc_attr( $tag ); ?> class="ctile"<?php echo $attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
	<span class="stile__arrow" aria-hidden="true"><?php estatein_icon( 'arrow-ne' ); ?></span>
	<span class="stile__icon" aria-hidden="true"><?php estatein_icon( $icon ); ?></span>

	<?php if ( $links ) : ?>
		<span class="ctile__links">
			<?php foreach ( $links as $link ) : ?>
				<a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
			<?php endforeach; ?>
		</span>
	<?php else : ?>
		<span class="stile__label"><?php echo esc_html( $label ); ?></span>
	<?php endif; ?>
</<?php echo esc_attr( $tag ); ?>>
