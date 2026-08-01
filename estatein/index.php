<?php
/**
 * Fallback template / blog listing (the WordPress Loop for posts).
 *
 * @package Estatein
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => is_home() && ! is_front_page() ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Our Blog', 'estatein' ),
		'subtitle' => __( 'Insights, guides and news from the Estatein team.', 'estatein' ),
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
							<p class="pcard__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<a class="btn btn--outline btn--sm" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
						</div>
					</article>
					<?php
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
			<p class="empty"><?php esc_html_e( 'No posts found.', 'estatein' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
