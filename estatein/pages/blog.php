<?php
/** Blog listing (the WordPress Loop for posts). */

get_header();

estatein_component(
	'hero/page',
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
					estatein_component( 'card/post' );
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
