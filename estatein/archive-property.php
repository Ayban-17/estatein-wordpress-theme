<?php
/**
 * Properties archive — lists all Property posts in the card grid.
 *
 * @package Estatein
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Find Your Dream Property', 'estatein' ),
		'subtitle' => __( 'Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated collection of properties.', 'estatein' ),
	)
);
?>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'property' );
				endwhile;
				?>
			</div>

			<div class="pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => __( 'Previous', 'estatein' ),
						'next_text' => __( 'Next', 'estatein' ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="grid grid--3">
				<?php
				// No listings yet — show demo cards so the archive isn't empty.
				foreach ( estatein_demo_properties() as $p ) {
					get_template_part( 'template-parts/card', 'property-demo', array( 'property' => $p ) );
				}
				?>
			</div>
			<p class="notice"><?php esc_html_e( 'Showing sample listings. Add Properties in the WordPress dashboard to replace these.', 'estatein' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
