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
				'url'   => home_url( '/contact/' ),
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
					$cols = array(
						__( 'Home', 'estatein' )       => array( 'Hero Section', 'Features', 'Properties', 'Testimonials', 'FAQ\'s' ),
						__( 'About Us', 'estatein' )   => array( 'Our Story', 'Our Works', 'How It Works', 'Our Team', 'Our Clients' ),
						__( 'Properties', 'estatein' ) => array( 'Portfolio', 'Categories' ),
						__( 'Services', 'estatein' )   => array( 'Valuation Mastery', 'Strategic Marketing', 'Negotiation Wizardry', 'Closing Success', 'Property Management' ),
						__( 'Contact Us', 'estatein' ) => array( 'Contact Form', 'Our Offices' ),
					);
					foreach ( $cols as $heading => $items ) {
						echo '<div class="footer-col"><h4>' . esc_html( $heading ) . '</h4><ul>';
						foreach ( $items as $item ) {
							echo '<li><a href="#">' . esc_html( $item ) . '</a></li>';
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
				<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'estatein' ); ?></a>
			</p>
			<ul class="social" aria-label="<?php esc_attr_e( 'Social links', 'estatein' ); ?>">
				<li><a href="#" aria-label="Facebook"><?php estatein_icon( 'facebook' ); ?></a></li>
				<li><a href="#" aria-label="LinkedIn"><?php estatein_icon( 'linkedin' ); ?></a></li>
				<li><a href="#" aria-label="Twitter"><?php estatein_icon( 'twitter' ); ?></a></li>
				<li><a href="#" aria-label="YouTube"><?php estatein_icon( 'youtube' ); ?></a></li>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
