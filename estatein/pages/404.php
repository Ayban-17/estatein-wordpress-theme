<?php
/** 404 template. */

get_header();

estatein_component(
	'hero/page',
	array(
		'title'    => __( 'Page Not Found', 'estatein' ),
		'subtitle' => __( 'The page you are looking for doesn\'t exist or has been moved.', 'estatein' ),
	)
);
?>
<section class="section">
	<div class="container container--narrow" style="text-align:center">
		<?php
		estatein_component(
			'button/button',
			array(
				'label' => __( 'Back to Home', 'estatein' ),
				'url'   => home_url( '/' ),
			)
		);
		?>
	</div>
</section>
<?php
get_footer();
