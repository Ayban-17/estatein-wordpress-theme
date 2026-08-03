<?php
/** Property card with a category tag (Properties page). Args: title, category, excerpt, price, url, image. */

$in_loop = empty( $args );

$title    = $in_loop ? get_the_title() : ( isset( $args['title'] ) ? $args['title'] : '' );
$excerpt  = $in_loop ? wp_trim_words( get_the_excerpt(), 14 ) : ( isset( $args['excerpt'] ) ? $args['excerpt'] : '' );
$price    = $in_loop ? estatein_field( 'price', get_the_ID(), __( 'On request', 'estatein' ) ) : ( isset( $args['price'] ) ? $args['price'] : '' );
$url      = $in_loop ? get_permalink() : ( isset( $args['url'] ) ? $args['url'] : estatein_url( 'properties' ) );
$image    = $in_loop ? get_the_post_thumbnail_url( get_the_ID(), 'estatein_property' ) : ( isset( $args['image'] ) ? $args['image'] : '' );
$category = isset( $args['category'] ) ? $args['category'] : '';

if ( $in_loop && ! $category ) {
	$terms = get_the_terms( get_the_ID(), 'property_type' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$category = $terms[0]->name;
	}
}
?>
<article class="pcard pcard--listing">
	<a class="pcard__media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy">
		<?php else : ?>
			<span class="pcard__placeholder"></span>
		<?php endif; ?>
	</a>

	<div class="pcard__body">
		<?php if ( $category ) : ?>
			<p class="pcard__cat"><?php echo esc_html( $category ); ?></p>
		<?php endif; ?>

		<h3 class="pcard__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h3>

		<p class="pcard__desc">
			<?php echo esc_html( $excerpt ); ?>&hellip;
			<a class="pcard__more" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
		</p>

		<div class="pcard__foot">
			<div class="pcard__price">
				<small><?php esc_html_e( 'Price', 'estatein' ); ?></small>
				<strong><?php echo esc_html( $price ); ?></strong>
			</div>
			<?php
			estatein_component(
				'button/button',
				array(
					'label' => __( 'View Property Details', 'estatein' ),
					'url'   => $url,
				)
			);
			?>
		</div>
	</div>
</article>
