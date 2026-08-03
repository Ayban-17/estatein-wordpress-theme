<?php
/** Office location card. Args: kicker, address, body, email, phone, city, group. */

$kicker  = isset( $args['kicker'] ) ? $args['kicker'] : '';
$address = isset( $args['address'] ) ? $args['address'] : '';
$body    = isset( $args['body'] ) ? $args['body'] : '';
$email   = isset( $args['email'] ) ? $args['email'] : '';
$phone   = isset( $args['phone'] ) ? $args['phone'] : '';
$city    = isset( $args['city'] ) ? $args['city'] : '';
$group   = isset( $args['group'] ) ? $args['group'] : 'all';

$directions = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
?>
<article class="office" data-group="<?php echo esc_attr( $group ); ?>">
	<p class="office__kicker"><?php echo esc_html( $kicker ); ?></p>
	<h3 class="office__address"><?php echo esc_html( $address ); ?></h3>
	<p class="office__body"><?php echo esc_html( $body ); ?></p>

	<ul class="office__meta">
		<?php if ( $email ) : ?>
			<li><?php estatein_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
		<?php endif; ?>
		<?php if ( $phone ) : ?>
			<li><?php estatein_icon( 'phone' ); ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
		<?php endif; ?>
		<?php if ( $city ) : ?>
			<li><?php estatein_icon( 'pin' ); ?><span><?php echo esc_html( $city ); ?></span></li>
		<?php endif; ?>
	</ul>

	<?php
	estatein_component(
		'button/button',
		array(
			'label'     => __( 'Get Direction', 'estatein' ),
			'url'       => $directions,
			'modifiers' => array( 'block' ),
		)
	);
	?>
</article>
