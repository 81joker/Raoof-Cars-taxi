<?php
/**
 * Theme functions.
 *
 * @package Raoof_Cars
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RAOOF_CARS_VERSION', '1.0.0' );
define( 'RAOOF_CARS_DIR', get_template_directory() );
define( 'RAOOF_CARS_URI', get_template_directory_uri() );

// function raoof_cars_theme_setup() {
// 	load_theme_textdomain( 'raoof-cars', RAOOF_CARS_DIR . '/languages' );

// 	add_theme_support( 'title-tag' );
// 	add_theme_support( 'post-thumbnails' );
// 	add_theme_support( 'automatic-feed-links' );
// 	add_theme_support( 'align-wide' );
// 	add_theme_support( 'responsive-embeds' );
// 	add_theme_support( 'wp-block-styles' );
// 	add_theme_support( 'editor-styles' );
// 	add_editor_style( array( 'colors_and_type.css', 'assets/css/theme.css' ) );
// 	add_theme_support(
// 		'custom-logo',
// 		array(
// 			'height'      => 120,
// 			'width'       => 320,
// 			'flex-height' => true,
// 			'flex-width'  => true,
// 		)
// 	);

// 	register_nav_menus(
// 		array(
// 			'primary' => esc_html__( 'Primary Menu', 'raoof-cars' ),
// 			'footer'  => esc_html__( 'Footer Menu', 'raoof-cars' ),
// 		)
// 	);
// }
// add_action( 'after_setup_theme', 'raoof_cars_theme_setup' );

// function raoof_cars_widgets_init() {
// 	register_sidebar(
// 		array(
// 			'name'          => esc_html__( 'Sidebar', 'raoof-cars' ),
// 			'id'            => 'sidebar-1',
// 			'description'   => esc_html__( 'Main blog sidebar.', 'raoof-cars' ),
// 			'before_widget' => '<section id="%1$s" class="widget %2$s">',
// 			'after_widget'  => '</section>',
// 			'before_title'  => '<h3 class="widget-title">',
// 			'after_title'   => '</h3>',
// 		)
// 	);

// 	register_sidebar(
// 		array(
// 			'name'          => esc_html__( 'Footer Widgets', 'raoof-cars' ),
// 			'id'            => 'footer-1',
// 			'description'   => esc_html__( 'Footer widget area.', 'raoof-cars' ),
// 			'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',
// 			'after_widget'  => '</section>',
// 			'before_title'  => '<h3 class="footer-widget-title">',
// 			'after_title'   => '</h3>',
// 		)
// 	);
// }
// add_action( 'widgets_init', 'raoof_cars_widgets_init' );

function raoof_cars_enqueue_assets() {
	wp_enqueue_style( 'raoof-google-fonts', 'https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&family=Cairo:wght@400;600;700;900&family=Cormorant+Garamond:ital,wght@1,700&display=swap', array(), null );
	wp_enqueue_style( 'raoof-colors', RAOOF_CARS_URI . '/assets/css/colors_and_type.css', array(), filemtime( RAOOF_CARS_DIR . '/assets/css/colors_and_type.css' ) );
	wp_enqueue_style( 'raoof-style', get_stylesheet_uri(), array( 'raoof-colors' ), RAOOF_CARS_VERSION );
	wp_enqueue_style( 'raoof-theme', RAOOF_CARS_URI . '/assets/css/style.css', array( 'raoof-style' ), filemtime( RAOOF_CARS_DIR . '/assets/css/style.css' ) );

	wp_enqueue_script( 'raoof-theme-js', RAOOF_CARS_URI . '/assets/js/theme.js', array(), filemtime( RAOOF_CARS_DIR . '/assets/js/theme.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'raoof_cars_enqueue_assets' );

// function raoof_cars_customizer_register( WP_Customize_Manager $wp_customize ) {
// 	$wp_customize->add_section(
// 		'raoof_homepage',
// 		array(
// 			'title'       => esc_html__( 'Homepage Content', 'raoof-cars' ),
// 			'description' => esc_html__( 'Manage hero and footer texts.', 'raoof-cars' ),
// 			'priority'    => 30,
// 		)
// 	);

// 	$settings = array(
// 		'hero_eyebrow' => array(
// 			'default' => 'LUXURY · CHAUFFEUR · EUROPE',
// 			'label'   => __( 'Hero Eyebrow', 'raoof-cars' ),
// 		),
// 		'hero_title'   => array(
// 			'default' => 'شركة Raoof Cars للأرشاد السياحي وتأجير السيارات في جميع أنحاء أوروبا',
// 			'label'   => __( 'Hero Title', 'raoof-cars' ),
// 		),
// 		'hero_text'    => array(
// 			'default' => 'خدمة استثنائية بمعايير الضيافة الخمس نجوم، بسيارات حديثة وسائقين محترفين يتحدثون العربية.',
// 			'label'   => __( 'Hero Description', 'raoof-cars' ),
// 		),
// 		'hero_video'   => array(
// 			'default' => RAOOF_CARS_URI . '/assets/video-car.mp4',
// 			'label'   => __( 'Hero Video URL', 'raoof-cars' ),
// 		),
// 		'cta_phone'    => array(
// 			'default' => '+43 660 843 3874',
// 			'label'   => __( 'Topbar Phone', 'raoof-cars' ),
// 		),
// 		'footer_text'  => array(
// 			'default' => 'شركة Raoof Cars — خدمات تأجير السيارات الفاخرة والإرشاد السياحي في جميع أنحاء أوروبا.',
// 			'label'   => __( 'Footer Description', 'raoof-cars' ),
// 		),
// 	);

// 	foreach ( $settings as $key => $setting ) {
// 		$wp_customize->add_setting(
// 			'raoof_' . $key,
// 			array(
// 				'default'           => $setting['default'],
// 				'sanitize_callback' => 'sanitize_text_field',
// 			)
// 		);

// 		$wp_customize->add_control(
// 			'raoof_' . $key,
// 			array(
// 				'label'   => $setting['label'],
// 				'section' => 'raoof_homepage',
// 				'type'    => 'text',
// 			)
// 		);
// 	}
// }
// add_action( 'customize_register', 'raoof_cars_customizer_register' );

// function raoof_cars_excerpt_length() {
// 	return 30;
// }
// add_filter( 'excerpt_length', 'raoof_cars_excerpt_length', 999 );

// function raoof_cars_pagination() {
// 	the_posts_pagination(
// 		array(
// 			'mid_size'  => 1,
// 			'prev_text' => esc_html__( 'Previous', 'raoof-cars' ),
// 			'next_text' => esc_html__( 'Next', 'raoof-cars' ),
// 		)
// 	);
// }

// function raoof_cars_related_posts( $post_id ) {
// 	$categories = wp_get_post_categories( $post_id );
// 	if ( empty( $categories ) ) {
// 		return null;
// 	}

// 	return new WP_Query(
// 		array(
// 			'post_type'           => 'post',
// 			'posts_per_page'      => 3,
// 			'post__not_in'        => array( $post_id ),
// 			'category__in'        => $categories,
// 			'ignore_sticky_posts' => true,
// 		)
// 	);
// }
