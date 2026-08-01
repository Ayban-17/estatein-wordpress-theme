<?php
/** Testimonial card. Args: rating, title, body, body_html, name, role, avatar. */

$rating = isset( $args['rating'] ) ? $args['rating'] : 5;
$title  = isset( $args['title'] ) ? $args['title'] : '';
$body   = isset( $args['body'] ) ? $args['body'] : '';
$name   = isset( $args['name'] ) ? $args['name'] : '';
$role   = isset( $args['role'] ) ? $args['role'] : '';
$avatar = isset( $args['avatar'] ) ? $args['avatar'] : $name;
?>
<article class="tcard">
	<?php estatein_stars( $rating ); ?>
	<h3 class="tcard__title"><?php echo esc_html( $title ); ?></h3>
	<?php if ( ! empty( $args['body_html'] ) ) : ?>
		<div class="tcard__body"><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pre-filtered post content. ?></div>
	<?php else : ?>
		<p class="tcard__body"><?php echo esc_html( $body ); ?></p>
	<?php endif; ?>
	<footer class="tcard__author">
		<span class="tcard__avatar"><?php echo esc_html( strtoupper( substr( $avatar, 0, 1 ) ) ); ?></span>
		<span>
			<strong><?php echo esc_html( $name ); ?></strong>
			<small><?php echo esc_html( $role ); ?></small>
		</span>
	</footer>
</article>
