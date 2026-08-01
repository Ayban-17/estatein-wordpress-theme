<?php
/** Achievement card (About: Our Achievements). Args: title, body. */

$title = isset( $args['title'] ) ? $args['title'] : '';
$body  = isset( $args['body'] ) ? $args['body'] : '';
?>
<article class="acard">
	<h3 class="acard__title"><?php echo esc_html( $title ); ?></h3>
	<p class="acard__body"><?php echo esc_html( $body ); ?></p>
</article>
