<?php
/**
 * Footer template.
 *
 * @package Raoof_Cars
 */
?>
</main>
<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<p class="site-title"><?php bloginfo( 'name' ); ?></p>
			<?php endif; ?>
			<p><?php echo esc_html( get_theme_mod( 'raoof_footer_text', __( 'Luxury transportation services across Europe.', 'raoof-cars' ) ) ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Quick Links', 'raoof-cars' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'fallback_cb'    => false,
					'container'      => false,
				)
			);
			?>
		</div>
		<div>
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<?php dynamic_sidebar( 'footer-1' ); ?>
			<?php endif; ?>
		</div>
	</div>
	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
