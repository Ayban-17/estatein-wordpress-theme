<?php
/** Site chrome: CTA band, newsletter, footer navigation and copyright. */
?>
</main><!-- #main -->

<section class="cta-band">
	<div class="container cta-band__inner">
		<div class="cta-band__text">
			<h2><?php esc_html_e( 'Start Your Real Estate Journey Today', 'estatein' ); ?></h2>
			<p><?php esc_html_e( 'Your dream property is just a click away. Whether you\'re looking for a new home or a strategic investment, Estatein is here to assist you every step of the way.', 'estatein' ); ?></p>
		</div>
		<?php
		estatein_component(
			'button/button',
			array(
				'label' => __( 'Explore Properties', 'estatein' ),
				'url'   => estatein_url( 'properties' ),
			)
		);
		?>
	</div>
</section>

<footer class="site-footer" role="contentinfo">
	<div class="container">
		<div class="site-footer__top">
			<div class="site-footer__brandcol">
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand__mark"><?php estatein_icon( 'diamond' ); ?></span>
					<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<form class="newsletter" action="#" method="post" novalidate>
					<label for="footer-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'estatein' ); ?></label>
					<div class="newsletter__field">
						<?php estatein_icon( 'mail' ); ?>
						<input type="email" id="footer-email" name="email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>" required>
						<?php
						estatein_component(
							'button/button',
							array(
								'label'     => __( 'Send', 'estatein' ),
								'modifiers' => array( 'sm' ),
							)
						);
						?>
					</div>
				</form>
			</div>

			<nav class="site-footer__links" aria-label="<?php esc_attr_e( 'Footer', 'estatein' ); ?>">
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'menu',
							'depth'          => 1,
						)
					);
				} else {
					// Each label maps to a real destination, anchored to the
					// matching section where the page has one.
					$cols = array(
						__( 'Home', 'estatein' )       => array(
							__( 'Hero Section', 'estatein' )        => estatein_url( 'home' ),
							__( 'Features', 'estatein' )            => estatein_url( 'home', 'featured-properties' ),
							__( 'Properties', 'estatein' )          => estatein_url( 'properties' ),
							__( 'Testimonials', 'estatein' )        => estatein_url( 'home', 'testimonials' ),
							__( 'FAQ\'s', 'estatein' )              => estatein_url( 'home', 'faq' ),
						),
						__( 'About Us', 'estatein' )   => array(
							__( 'Our Story', 'estatein' )           => estatein_url( 'about', 'our-journey' ),
							__( 'Our Works', 'estatein' )           => estatein_url( 'about', 'achievements' ),
							__( 'How It Works', 'estatein' )        => estatein_url( 'about', 'process' ),
							__( 'Our Team', 'estatein' )            => estatein_url( 'about', 'team' ),
							__( 'Our Clients', 'estatein' )         => estatein_url( 'about', 'clients' ),
						),
						__( 'Properties', 'estatein' ) => array(
							__( 'Portfolio', 'estatein' )           => estatein_url( 'properties' ),
							__( 'Categories', 'estatein' )          => estatein_url( 'properties' ),
						),
						__( 'Services', 'estatein' )   => array(
							__( 'Valuation Mastery', 'estatein' )    => estatein_url( 'services', 'unlock-property-value' ),
							__( 'Strategic Marketing', 'estatein' )  => estatein_url( 'services', 'unlock-property-value' ),
							__( 'Negotiation Wizardry', 'estatein' ) => estatein_url( 'services', 'unlock-property-value' ),
							__( 'Closing Success', 'estatein' )      => estatein_url( 'services', 'unlock-property-value' ),
							__( 'Property Management', 'estatein' )  => estatein_url( 'services', 'property-management' ),
						),
						__( 'Contact Us', 'estatein' ) => array(
							__( 'Contact Form', 'estatein' )        => estatein_url( 'contact', 'lets-connect' ),
							__( 'Our Offices', 'estatein' )         => estatein_url( 'contact', 'office-locations' ),
						),
					);

					foreach ( $cols as $heading => $items ) {
						echo '<div class="footer-col"><h4>' . esc_html( $heading ) . '</h4><ul>';
						foreach ( $items as $label => $url ) {
							printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
						}
						echo '</ul></div>';
					}
				}
				?>
			</nav>
		</div>

		<div class="site-footer__bottom">
			<p class="site-footer__legal">
				<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'estatein' ); ?></span>
				<a href="<?php echo esc_url( estatein_url( 'terms' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'estatein' ); ?></a>
			</p>
			<ul class="social" aria-label="<?php esc_attr_e( 'Social links', 'estatein' ); ?>">
				<?php foreach ( estatein_social_links() as $icon => $social ) : ?>
					<li>
						<?php if ( ! empty( $social['url'] ) ) : ?>
							<a href="<?php echo esc_url( $social['url'] ); ?>" aria-label="<?php echo esc_attr( $social['label'] ); ?>" rel="noopener" target="_blank">
								<?php estatein_icon( $icon ); ?>
							</a>
						<?php else : ?>
							<span class="social__pending" aria-label="<?php echo esc_attr( $social['label'] ); ?>" role="img">
								<?php estatein_icon( $icon ); ?>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
