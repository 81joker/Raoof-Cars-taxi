<?php
/**
 * 404 template.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section class="container section not-found">
	<h1><?php esc_html_e( 'Page not found', 'raoof-cars' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for does not exist. Try searching instead.', 'raoof-cars' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'raoof-cars' ); ?></a></p>
</section>
<?php
get_footer();
