<?php
/** Quick-jump service tile with a corner arrow. Args: icon, label, url. */

$icon  = isset( $args['icon'] ) ? $args['icon'] : 'star';
$label = isset( $args['label'] ) ? $args['label'] : '';
$url   = isset( $args['url'] ) ? $args['url'] : '#';
?>
<a class="stile" href="<?php echo esc_url( $url ); ?>">
	<span class="stile__arrow" aria-hidden="true"><?php estatein_icon( 'arrow-ne' ); ?></span>
	<span class="stile__icon" aria-hidden="true"><?php estatein_icon( $icon ); ?></span>
	<span class="stile__label"><?php echo esc_html( $label ); ?></span>
</a>
