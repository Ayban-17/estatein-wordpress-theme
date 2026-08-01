<?php
/** Button. Args: label, url, variant, modifiers[], class, type. */

$label     = isset( $args['label'] ) ? $args['label'] : '';
$url       = isset( $args['url'] ) ? $args['url'] : '';
$variant   = isset( $args['variant'] ) ? $args['variant'] : 'primary';
$modifiers = isset( $args['modifiers'] ) ? (array) $args['modifiers'] : array();
$type      = isset( $args['type'] ) ? $args['type'] : 'submit';

$classes = array( 'btn', 'btn--' . $variant );
foreach ( $modifiers as $modifier ) {
	$classes[] = 'btn--' . $modifier;
}
if ( ! empty( $args['class'] ) ) {
	$classes[] = $args['class'];
}
$classes = implode( ' ', $classes );

if ( $url ) :
	?>
<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
	<?php else : ?>
<button type="<?php echo esc_attr( $type ); ?>" class="<?php echo esc_attr( $classes ); ?>"><?php echo esc_html( $label ); ?></button>
	<?php
endif;
