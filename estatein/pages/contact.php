<?php
/**
 * Template Name: Contact Page
 *
 * Contact page: hero, contact tiles, enquiry form, office locations, gallery.
 */

get_header();
?>

<section class="pheader pheader--services">
	<div class="container">
		<h1 class="pheader__title"><?php esc_html_e( 'Get in Touch with Estatein', 'estatein' ); ?></h1>
		<p class="pheader__lead"><?php esc_html_e( 'Welcome to Estatein\'s Contact Us page. We\'re here to assist you with any inquiries, requests, or feedback you may have. Whether you\'re looking to buy or sell a property, explore investment opportunities, or simply want to connect, we\'re just a message away. Reach out to us, and let\'s start a conversation.', 'estatein' ); ?></p>
	</div>
</section>

<section class="stiles">
	<div class="container stiles__grid">
		<?php
		foreach ( estatein_contact_tiles() as $tile ) {
			estatein_component( 'card/contact-tile', $tile );
		}
		?>
	</div>
</section>

<section class="section connect" id="lets-connect">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Let\'s Connect', 'estatein' ),
				'lead'  => __( 'We\'re excited to connect with you and learn more about your real estate goals. Use the form below to get in touch with Estatein. Whether you\'re a prospective client, partner, or simply curious about our services, we\'re here to answer your questions and provide the assistance you need.', 'estatein' ),
			)
		);

		estatein_component( 'form/contact' );
		?>
	</div>
</section>

<section class="section offices" id="office-locations">
	<div class="container">
		<?php
		estatein_component(
			'section/heading',
			array(
				'title' => __( 'Discover Our Office Locations', 'estatein' ),
				'lead'  => __( 'Estatein is here to serve you across multiple locations. Whether you\'re looking to meet our team, discuss real estate opportunities, or simply drop by for a chat, we have offices conveniently located to serve your needs. Explore the categories below to find the Estatein office nearest to you', 'estatein' ),
			)
		);

		estatein_component(
			'nav/filter-tabs',
			array(
				'target' => '.offices__grid',
				'tabs'   => array(
					array(
						'value' => 'all',
						'label' => __( 'All', 'estatein' ),
					),
					array(
						'value' => 'regional',
						'label' => __( 'Regional', 'estatein' ),
					),
					array(
						'value' => 'international',
						'label' => __( 'International', 'estatein' ),
					),
				),
			)
		);
		?>

		<div class="grid grid--2 offices__grid">
			<?php
			foreach ( estatein_offices() as $office ) {
				estatein_component( 'card/office', $office );
			}
			?>
		</div>
	</div>
</section>

<section class="section world">
	<div class="container">
		<?php
		estatein_component(
			'gallery/mosaic',
			array(
				'title'  => __( 'Explore Estatein\'s World', 'estatein' ),
				'body'   => __( 'Step inside the world of Estatein, where professionalism meets warmth, and expertise meets passion. Our gallery offers a glimpse into our team and workspaces, inviting you to get to know us better.', 'estatein' ),
				'images' => array_map(
					'estatein_img',
					array( 'office-desks', 'office-team-standing', 'office-table-overhead', 'office-group-a', 'office-group-b', 'office-handshake' )
				),
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
