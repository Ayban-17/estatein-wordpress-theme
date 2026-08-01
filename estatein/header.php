<?php
/**
 * The site header: skip-link, top banner, logo and primary navigation.
 *
 * @package Estatein
 */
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

<!-- Announcement banner (matches Figma top strip) -->
<div class="topbar">
	<div class="container topbar__inner">
		<p><?php esc_html_e( 'Discover Your Dream Property with Estatein', 'estatein' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/properties/' ) ); ?>" class="topbar__link">
			<?php esc_html_e( 'Learn More', 'estatein' ); ?> <?php estatein_icon( 'arrow' ); ?>
		</a>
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
				echo '<ul class="menu">';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'estatein' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About Us', 'estatein' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/properties/' ) ) . '">' . esc_html__( 'Properties', 'estatein' ) . '</a></li>';
				echo '<li><a href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'Services', 'estatein' ) . '</a></li>';
				echo '</ul>';
			}
			?>
		</nav>

		<a class="btn btn--outline site-header__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
			<?php esc_html_e( 'Contact Us', 'estatein' ); ?>
		</a>
	</div>
</header>

<main id="main" class="site-main">
