<?php
/**
 * Promo panel that closes a services block. Args: title, body, url, layout.
 *
 * layout "inline" (default) puts the button beside the heading; "stacked"
 * drops it below the body, matching the investment block in the design.
 */

$title  = isset( $args['title'] ) ? $args['title'] : '';
$body   = isset( $args['body'] ) ? $args['body'] : '';
$url    = isset( $args['url'] ) ? $args['url'] : estatein_url( 'contact' );
$layout = isset( $args['layout'] ) ? $args['layout'] : 'inline';

$button = array(
	'label'   => __( 'Learn More', 'estatein' ),
	'url'     => $url,
	'variant' => 'outline',
);
?>
<section class="scta scta--<?php echo esc_attr( $layout ); ?>">
	<div class="scta__head">
		<h3 class="scta__title"><?php echo esc_html( $title ); ?></h3>
		<?php
		if ( 'inline' === $layout ) {
			estatein_component( 'button/button', $button );
		}
		?>
	</div>
	<p class="scta__body"><?php echo esc_html( $body ); ?></p>
	<?php
	if ( 'stacked' === $layout ) {
		estatein_component( 'button/button', $button );
	}
	?>
</section>
