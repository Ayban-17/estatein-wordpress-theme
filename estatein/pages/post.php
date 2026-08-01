<?php
/** Single blog post template. */

get_header();

while ( have_posts() ) :
	the_post();

	estatein_component(
		'hero/page',
		array(
			'title'    => get_the_title(),
			'subtitle' => get_the_date(),
		)
	);
	?>
	<article <?php post_class( 'section' ); ?>>
		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-property__media"><?php the_post_thumbnail( 'estatein_property_wide' ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="container container--narrow">';
		comments_template();
		echo '</div>';
	}
endwhile;

get_footer();
