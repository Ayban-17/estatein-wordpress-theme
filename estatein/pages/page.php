<?php
/** Default page template. */

get_header();

while ( have_posts() ) :
	the_post();

	estatein_component(
		'hero/page',
		array(
			'title'    => get_the_title(),
			'subtitle' => get_the_excerpt(),
		)
	);
	?>
	<article class="section">
		<div class="container container--narrow entry-content">
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'estatein' ),
					'after'  => '</div>',
				)
			);
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
