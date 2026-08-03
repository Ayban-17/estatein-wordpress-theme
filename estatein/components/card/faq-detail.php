<?php
/** FAQ card with a Read More action (Property Details page). Args: question, answer, url. */

$question = isset( $args['question'] ) ? $args['question'] : '';
$answer   = isset( $args['answer'] ) ? $args['answer'] : '';
$url      = isset( $args['url'] ) ? $args['url'] : estatein_url( 'contact' );
?>
<article class="fdcard">
	<h3 class="fdcard__q"><?php echo esc_html( $question ); ?></h3>
	<p class="fdcard__a"><?php echo esc_html( $answer ); ?></p>
	<?php
	estatein_component(
		'button/button',
		array(
			'label'     => __( 'Read More', 'estatein' ),
			'url'       => $url,
			'variant'   => 'outline',
			'modifiers' => array( 'sm' ),
		)
	);
	?>
</article>
