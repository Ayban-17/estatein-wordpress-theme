<?php
/** Single Property template. */

get_header();

while ( have_posts() ) :
	the_post();

	$beds     = estatein_field( 'bedrooms', get_the_ID() );
	$baths    = estatein_field( 'bathrooms', get_the_ID() );
	$style    = estatein_field( 'property_style', get_the_ID(), 'Property' );
	$price    = estatein_field( 'price', get_the_ID() );
	$location = estatein_field( 'location', get_the_ID() );
	?>

	<article class="single-property">
		<div class="container">
			<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'estatein' ); ?>">
				<a href="<?php echo esc_url( home_url( '/properties/' ) ); ?>"><?php esc_html_e( 'Properties', 'estatein' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php the_title(); ?></span>
			</nav>

			<header class="single-property__head">
				<h1><?php the_title(); ?></h1>
				<?php if ( $location ) : ?>
					<p class="single-property__loc"><?php estatein_icon( 'pin' ); ?><?php echo esc_html( $location ); ?></p>
				<?php endif; ?>
			</header>

			<div class="single-property__media">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'estatein_property_wide', array( 'alt' => get_the_title() ) );
				} else {
					echo '<span class="pcard__placeholder pcard__placeholder--lg"></span>';
				}
				?>
			</div>

			<div class="single-property__grid">
				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<aside class="single-property__aside">
					<ul class="specs">
						<?php if ( $price ) : ?><li><span><?php esc_html_e( 'Price', 'estatein' ); ?></span><strong><?php echo esc_html( $price ); ?></strong></li><?php endif; ?>
						<?php if ( $beds ) : ?><li><span><?php esc_html_e( 'Bedrooms', 'estatein' ); ?></span><strong><?php echo esc_html( $beds ); ?></strong></li><?php endif; ?>
						<?php if ( $baths ) : ?><li><span><?php esc_html_e( 'Bathrooms', 'estatein' ); ?></span><strong><?php echo esc_html( $baths ); ?></strong></li><?php endif; ?>
						<li><span><?php esc_html_e( 'Type', 'estatein' ); ?></span><strong><?php echo esc_html( $style ); ?></strong></li>
					</ul>
					<?php
					estatein_component(
						'button/button',
						array(
							'label'     => __( 'Enquire About This Property', 'estatein' ),
							'url'       => home_url( '/contact/' ),
							'modifiers' => array( 'block' ),
						)
					);
					?>
				</aside>
			</div>
		</div>
	</article>

	<?php
endwhile;

get_footer();
