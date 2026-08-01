<?php
/** Value tile (About: Our Values). Args: title, body, icon. */

$title = isset( $args['title'] ) ? $args['title'] : '';
$body  = isset( $args['body'] ) ? $args['body'] : '';
$icon  = isset( $args['icon'] ) ? $args['icon'] : 'star';
?>
<article class="vcard">
	<span class="vcard__icon"><?php estatein_icon( $icon ); ?></span>
	<h3 class="vcard__title"><?php echo esc_html( $title ); ?></h3>
	<p class="vcard__body"><?php echo esc_html( $body ); ?></p>
</article>
