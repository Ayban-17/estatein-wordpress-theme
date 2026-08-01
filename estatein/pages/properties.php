<?php
/** Properties archive — hero, search + filters, listing grid, enquiry form. */

get_header();
?>

<section class="pheader">
	<div class="container">
		<h1 class="pheader__title"><?php esc_html_e( 'Find Your Dream Property', 'estatein' ); ?></h1>
		<p class="pheader__lead"><?php esc_html_e( 'Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated selection of properties, each offering a unique story and a chance to redefine your life. With categories to suit every dreamer, your journey', 'estatein' ); ?></p>
		<?php estatein_component( 'search/property-search' ); ?>
	</div>
</section>

<section class="section listings">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Discover a World of Possibilities', 'estatein' ),
				'lead'  => __( 'Our portfolio of properties is as diverse as your dreams. Explore the following categories to find the perfect property that resonates with your vision of home', 'estatein' ),
			)
		);
		?>

		<div class="grid grid--3">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					estatein_component( 'card/property-listing' );
				endwhile;
			else :
				foreach ( estatein_demo_listings() as $listing ) {
					estatein_component( 'card/property-listing', $listing );
				}
			endif;
			?>
		</div>

		<?php
		global $wp_query;
		$total = have_posts() ? (int) $wp_query->max_num_pages : 10;
		estatein_component(
			'nav/carousel-nav',
			array(
				'current' => max( 1, get_query_var( 'paged' ) ),
				'total'   => max( 1, $total ),
			)
		);
		?>
	</div>
</section>

<section class="section enquiry-section">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Let\'s Make it Happen', 'estatein' ),
				'lead'  => __( 'Ready to take the first step toward your dream property? Fill out the form below, and our real estate wizards will work their magic to find your perfect match. Don\'t wait; let\'s embark on this exciting journey together.', 'estatein' ),
			)
		);

		estatein_component( 'form/enquiry' );
		?>
	</div>
</section>

<?php
get_footer();
