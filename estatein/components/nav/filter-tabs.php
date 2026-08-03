<?php
/** Filter tab group. Args: tabs[] (value, label), target (selector the JS filters). */

$tabs   = isset( $args['tabs'] ) ? (array) $args['tabs'] : array();
$target = isset( $args['target'] ) ? $args['target'] : '';
?>
<div class="ftabs" role="tablist" data-target="<?php echo esc_attr( $target ); ?>">
	<?php foreach ( $tabs as $i => $tab ) : ?>
		<button
			type="button"
			role="tab"
			class="ftabs__tab <?php echo 0 === $i ? 'is-active' : ''; ?>"
			data-filter="<?php echo esc_attr( $tab['value'] ); ?>"
			aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
		>
			<?php echo esc_html( $tab['label'] ); ?>
		</button>
	<?php endforeach; ?>
</div>
