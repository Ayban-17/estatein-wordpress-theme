<?php
/** Site chrome: document head, skip-link, top banner, brand and primary navigation. */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#141414">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'estatein' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<p>
			<span class="topbar__spark" aria-hidden="true"><?php estatein_icon( 'sparkle' ); ?></span>
			<?php esc_html_e( 'Discover Your Dream Property with Estatein', 'estatein' ); ?>
			<a href="<?php echo esc_url( estatein_url( 'properties' ) ); ?>" class="topbar__link"><?php esc_html_e( 'Learn More', 'estatein' ); ?></a>
		</p>
		<button type="button" class="topbar__close" aria-label="<?php esc_attr_e( 'Dismiss announcement', 'estatein' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
		</button>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="brand__mark"><?php estatein_icon( 'diamond' ); ?></span>
			<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
		</a>

		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav">
			<span class="nav-toggle__bar"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle menu', 'estatein' ); ?></span>
		</button>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'estatein' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'depth'          => 2,
					)
				);
			} else {
				// Fallback menu so navigation works before menus are assigned.
				$archive = get_post_type_archive_link( 'property' );

				$items = array(
					array(
						'label'  => __( 'Home', 'estatein' ),
						'url'    => home_url( '/' ),
						'active' => is_front_page(),
					),
					array(
						'label'  => __( 'About Us', 'estatein' ),
						'url'    => estatein_url( 'about' ),
						'active' => is_page( 'about' ),
					),
					array(
						'label'  => __( 'Properties', 'estatein' ),
						'url'    => $archive ? $archive : estatein_url( 'properties' ),
						'active' => is_post_type_archive( 'property' ) || is_singular( 'property' ),
					),
					array(
						'label'  => __( 'Services', 'estatein' ),
						'url'    => estatein_url( 'services' ),
						'active' => is_page( 'services' ),
					),
				);

				echo '<ul class="menu">';
				foreach ( $items as $item ) {
					printf(
						'<li class="%1$s"><a href="%2$s"%3$s>%4$s</a></li>',
						esc_attr( $item['active'] ? 'current-menu-item' : '' ),
						esc_url( $item['url'] ),
						$item['active'] ? ' aria-current="page"' : '',
						esc_html( $item['label'] )
					);
				}
				echo '</ul>';
			}
			?>
		</nav>

		<?php
		// The CTA fills in on the contact page itself, matching the design.
		estatein_component(
			'button/button',
			array(
				'label'   => __( 'Contact Us', 'estatein' ),
				'url'     => estatein_url( 'contact' ),
				'variant' => is_page_template( 'pages/contact.php' ) ? 'primary' : 'outline',
				'class'   => 'site-header__cta',
			)
		);
		?>
	</div>
</header>

<main id="main" class="site-main">
