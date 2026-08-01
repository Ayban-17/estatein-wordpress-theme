<?php
/** Section heading with the Figma sparkle motif. Args: title, lead, align, tag. */

$title = isset( $args['title'] ) ? $args['title'] : '';
$lead  = isset( $args['lead'] ) ? $args['lead'] : '';
$align = isset( $args['align'] ) ? $args['align'] : 'left';
$tag   = isset( $args['tag'] ) ? $args['tag'] : 'h2';

$allowed_tags = array( 'h1', 'h2', 'h3' );
if ( ! in_array( $tag, $allowed_tags, true ) ) {
	$tag = 'h2';
}
?>
<header class="sec-head sec-head--<?php echo esc_attr( $align ); ?>">
	<span class="sparkle" aria-hidden="true">
		<?php estatein_icon( 'sparkle' ); ?><i></i><i></i>
	</span>
	<<?php echo esc_attr( $tag ); ?> class="sec-head__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
	<?php if ( $lead ) : ?>
		<p class="sec-head__lead"><?php echo esc_html( $lead ); ?></p>
	<?php endif; ?>
</header>
