<?php
/**
 * The header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package UnderStrap
 */
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
$container = get_theme_mod( 'understrap_container_type' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> <?php understrap_body_attributes(); ?>>
<?php do_action( 'wp_body_open' ); ?>
<div class="site" id="page">
	<!-- ******************* The Navbar Area ******************* -->
	<div id="wrapper-navbar">
		<div class="top-header-holder">
			<div class="container">
				<div class="row">
					<div class="col-xl-3 col-lg-3 col-md-3 col-sm-4 col-xs-4">
						<div class="logo-holder">
							<div class="logo">
								<!-- Your site title as branding in the menu--> 
								<?php if ( ! has_custom_logo() ) { ?>
									<?php if ( is_front_page() && is_home() ) : ?>
										<h1 class="navbar-brand mb-0"><a rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url"><?php bloginfo( 'name' ); ?></a></h1>
									<?php else : ?>
										<a class="navbar-brand" rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url"><?php bloginfo( 'name' ); ?></a>
									<?php endif; ?>
								<?php
									} else {
										the_custom_logo();
									}
								?>
							</div>
						</div>
					</div>
					<div class="col-xl-9 col-lg-9 col-md-9 col-sm-8 hidden-sm-down">
						<div class="row top-info">
							<div id="info-hours" class="col-12 col-sm-auto">
								<div class="top-icon"><i class="far fa-clock"></i></div>
								<div class="top-info-details">
									<span class="title"><?php echo get_theme_mod( 'header_open_days', 'Lundi à Vendredi' ); ?></span>
									<span class="content"><?php echo get_theme_mod( 'header_open_days', '7h30 à 20h30' ); ?></span>
								</div>
							</div>
							<div id="info-tel" class="col-12 col-sm-auto">
								<div class="top-icon"><i class="fas fa-phone-volume"></i></div>
								<div class="top-info-details">
									<span class="title"><?php echo get_theme_mod( 'header_phone_title', 'Appelez-nous' ); ?></span>
									<a class="content" href="tel:<?php echo get_theme_mod( 'header_second_number', '+237692611063' ); ?>" class="phone d-inline px-1"><?php echo get_theme_mod( 'header_second_number', '+237692611063' ); ?></a>
									<a class="content" href="tel:<?php echo get_theme_mod( 'header_whatsapp_number', '+237677006444' ); ?>" class="phone d-inline px-1"><?php echo get_theme_mod( 'header_whatsapp_number', '+237677006444' ); ?></a>
								</div>
							</div>
							<div id="info-location" class="col-12 col-sm-auto">
								<div class="top-icon"><i class="fas fa-map-marker-alt"></i></div>
								<div class="top-info-details">
									<span class="title"><?php echo get_theme_mod( 'header_location_title', 'Localisation' ); ?></span>
									<span class="content"><?php echo get_theme_mod( 'header_location', 'Yaoundé, Nouvelle route Nkolbisson, Carrefour Station Ola' ); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<a class="skip-link sr-only sr-only-focusable" href="#content"><?php esc_html_e( 'Skip to content', 'understrap' ); ?></a>
		<nav id="main-nav" class="navbar navbar-expand-lg navbar-light navbar-dark" aria-labelledby="main-nav-label">
			<h2 id="main-nav-label" class="sr-only">
				<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
			</h2>
		<?php if ( 'container' === $container ) : ?>
			<div class="container">
		<?php endif; ?>
			<!-- end custom logo -->
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'understrap' ); ?>">
				<div class="bar-container">
					<div class="navbar-icon-bar"></div>
					<div class="navbar-icon-bar"></div>
					<div class="navbar-icon-bar"></div>
				</div>
				<p class="menu-title">Menu</p>
			</button>
			<!-- The WordPress Menu goes here -->
			<div class="collapse navbar-collapse" id="navbarNavDropdown">
			<?php
			wp_nav_menu(
				array(
					'theme_location'  => 'primary',
					'container_class' => 'collapse navbar-collapse',
					'container_id'    => 'navbarNavDropdown',
					'menu_class'      => 'navbar-nav',
					'fallback_cb'     => '',
					'menu_id'         => 'main-menu',
					'depth'           => 2,
					'walker'          => new Understrap_WP_Bootstrap_Navwalker(),
				)
			);
			?>
				<a href="<?php echo get_theme_mod( 'header_btn_link', '#' ); ?>" class="custom-btn my-2 my-sm-0" type="submit"><?php echo get_theme_mod( 'header_btn_text', 'Prendre un rendez-vous' ); ?></a>
			</div>
		<?php if ( 'container' === $container ) : ?>
			</div><!-- .container -->
		<?php endif; ?>

		</nav><!-- .site-navigation -->
	</div><!-- #wrapper-navbar end -->
<?php if (!is_front_page()){
	if ( function_exists('yoast_breadcrumb') ) {
		yoast_breadcrumb( '<div class="container"><p id="breadcrumbs" class="text-right px-5 py-2 mt-2 mb-0 bg-light">','</p></div>' );
	}
}
?>
