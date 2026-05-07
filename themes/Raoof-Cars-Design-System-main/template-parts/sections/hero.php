<?php
/**
 * Hero section.
 *
 * @package Raoof_Cars
 */
?>
<section class="hero-section">
	<video class="hero-video" autoplay muted loop playsinline>
		<source src="<?php echo esc_url( get_theme_mod( 'raoof_hero_video', RAOOF_CARS_URI . '/assets/video-car.mp4' ) ); ?>" type="video/mp4">
	</video>
	<div class="hero-overlay"></div>
	<div class="container hero-content">
		<p class="hero-eyebrow"><?php echo esc_html( get_theme_mod( 'raoof_hero_eyebrow', 'LUXURY · CHAUFFEUR · EUROPE' ) ); ?></p>
		<h1><?php echo esc_html( get_theme_mod( 'raoof_hero_title', 'شركة Raoof Cars للأرشاد السياحي وتأجير السيارات في جميع أنحاء أوروبا' ) ); ?></h1>
		<p><?php echo esc_html( get_theme_mod( 'raoof_hero_text', 'خدمة استثنائية بمعايير الضيافة الخمس نجوم، بسيارات حديثة وسائقين محترفين يتحدثون العربية.' ) ); ?></p>
		<div class="hero-actions">
			<a class="btn" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Book Now', 'raoof-cars' ); ?></a>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/fleet' ) ); ?>"><?php esc_html_e( 'View Fleet', 'raoof-cars' ); ?></a>
		</div>
	</div>
</section>
