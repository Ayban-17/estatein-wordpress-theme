<?php
/**
 * Reusable inner-page hero (title + subtitle band).
 *
 * @param array $args { 'title' => string, 'subtitle' => string }
 * @package Estatein
 */

$title    = isset( $args['title'] ) ? $args['title'] : get_the_title();
$subtitle = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
?>
<section class="page-hero">
	<div class="container">
		<h1 class="page-hero__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $subtitle ) : ?>
			<p class="page-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>
