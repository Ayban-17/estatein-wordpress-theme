<?php
/** Numbered process step (About: Navigating the Estatein Experience). Args: step, title, body. */

$step  = isset( $args['step'] ) ? $args['step'] : '';
$title = isset( $args['title'] ) ? $args['title'] : '';
$body  = isset( $args['body'] ) ? $args['body'] : '';
?>
<article class="scard">
	<span class="scard__step"><?php echo esc_html( $step ); ?></span>
	<div class="scard__body">
		<h3 class="scard__title"><?php echo esc_html( $title ); ?></h3>
		<p class="scard__text"><?php echo esc_html( $body ); ?></p>
	</div>
</article>
