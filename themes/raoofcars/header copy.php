<?php
/**
 * Header template.
 *
 * @package Raoof_Cars
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="container topbar">
		<div class="topbar-phone">
			<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', get_theme_mod( 'raoof_cta_phone', '+43 660 843 3874' ) ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'raoof_cta_phone', '+43 660 843 3874' ) ); ?>
			</a>
		</div>
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>
		<button class="menu-toggle" aria-expanded="false" aria-controls="primary-menu"><?php esc_html_e( 'Menu', 'raoof-cars' ); ?></button>
	</div>
	<nav class="main-nav container" aria-label="<?php esc_attr_e( 'Primary Menu', 'raoof-cars' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu',
				'fallback_cb'    => 'wp_page_menu',
			)
		);
		?>
	</nav>
</header>
<main id="primary" class="site-main">
