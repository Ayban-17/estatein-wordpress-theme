<?php
/**
 * 404 template.
 *
 * @package Estatein
 */

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title'    => __( 'Page Not Found', 'estatein' ),
		'subtitle' => __( 'The page you are looking for doesn\'t exist or has been moved.', 'estatein' ),
	)
);
?>
<section class="section">
	<div class="container container--narrow" style="text-align:center">
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'estatein' ); ?></a>
	</div>
</section>
<?php
get_footer();
