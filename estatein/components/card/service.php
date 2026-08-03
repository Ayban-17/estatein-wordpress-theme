<?php
/** Service category card. Args: icon, title, body. */

$icon  = isset( $args['icon'] ) ? $args['icon'] : 'star';
$title = isset( $args['title'] ) ? $args['title'] : '';
$body  = isset( $args['body'] ) ? $args['body'] : '';
?>
<article class="svc">
	<header class="svc__head">
		<span class="svc__icon" aria-hidden="true"><?php estatein_icon( $icon ); ?></span>
		<h3 class="svc__title"><?php echo esc_html( $title ); ?></h3>
	</header>
	<p class="svc__body"><?php echo esc_html( $body ); ?></p>
</article>
