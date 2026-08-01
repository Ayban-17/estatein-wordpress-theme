<?php
/** Blog post card; expects the current post in The Loop. Args: excerpt_words. */

$excerpt_words = isset( $args['excerpt_words'] ) ? (int) $args['excerpt_words'] : 22;
?>
<article <?php post_class( 'pcard' ); ?>>
	<a class="pcard__media" href="<?php the_permalink(); ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'estatein_property', array( 'loading' => 'lazy' ) );
		} else {
			echo '<span class="pcard__placeholder"></span>';
		}
		?>
	</a>
	<div class="pcard__body">
		<h2 class="pcard__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="pcard__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $excerpt_words ) ); ?></p>
		<?php
		estatein_component(
			'button/button',
			array(
				'label'     => __( 'Read More', 'estatein' ),
				'url'       => get_permalink(),
				'variant'   => 'outline',
				'modifiers' => array( 'sm' ),
			)
		);
		?>
	</div>
</article>
