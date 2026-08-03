<?php
/** A pricing breakdown card. Args: title, rows[] (label, value, badge), url. */

$title = isset( $args['title'] ) ? $args['title'] : '';
$rows  = isset( $args['rows'] ) ? (array) $args['rows'] : array();
$url   = isset( $args['url'] ) ? $args['url'] : estatein_url( 'contact' );
?>
<section class="pricing-group">
	<header class="pricing-group__head">
		<h3><?php echo esc_html( $title ); ?></h3>
		<?php
		estatein_component(
			'button/button',
			array(
				'label'     => __( 'Learn More', 'estatein' ),
				'url'       => $url,
				'variant'   => 'outline',
				'modifiers' => array( 'sm' ),
			)
		);
		?>
	</header>

	<dl class="pricing-group__rows">
		<?php foreach ( $rows as $row ) : ?>
			<div class="pricing-row">
				<dt><?php echo esc_html( isset( $row['label'] ) ? $row['label'] : '' ); ?></dt>
				<dd>
					<strong><?php echo esc_html( isset( $row['value'] ) ? $row['value'] : '' ); ?></strong>
					<?php if ( ! empty( $row['badge'] ) ) : ?>
						<span class="pricing-row__badge"><?php echo esc_html( $row['badge'] ); ?></span>
					<?php endif; ?>
				</dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>
