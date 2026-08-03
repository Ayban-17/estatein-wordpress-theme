<?php
/** Team member card (About: Meet the Estatein Team). Args: name, role, image, social_url. */

$name       = isset( $args['name'] ) ? $args['name'] : '';
$role       = isset( $args['role'] ) ? $args['role'] : '';
$image      = isset( $args['image'] ) ? $args['image'] : '';
$social_url = isset( $args['social_url'] ) ? $args['social_url'] : '';
?>
<article class="mcard">
	<div class="mcard__media">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
		<?php else : ?>
			<span class="mcard__placeholder" aria-hidden="true"></span>
		<?php endif; ?>
		<?php if ( $social_url ) : ?>
			<a class="mcard__social" href="<?php echo esc_url( $social_url ); ?>" aria-label="<?php echo esc_attr( sprintf( '%s on Twitter', $name ) ); ?>">
				<?php estatein_icon( 'twitter' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<h3 class="mcard__name"><?php echo esc_html( $name ); ?></h3>
	<p class="mcard__role"><?php echo esc_html( $role ); ?></p>
	<div class="mcard__hello">
		<span><?php esc_html_e( 'Say Hello', 'estatein' ); ?> &#128075;</span>
		<a class="mcard__send" href="<?php echo esc_url( estatein_url( 'contact' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Contact %s', $name ) ); ?>">
			<?php estatein_icon( 'send' ); ?>
		</a>
	</div>
</article>
