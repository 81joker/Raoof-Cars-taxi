<?php
/**
 * Front page template.
 *
 * @package Raoof_Cars
 */

get_header();
get_template_part( 'template-parts/sections/hero' );
?>
<section class="container section">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</section>

<section class="container section posts-grid">
	<h2><?php esc_html_e( 'Latest Articles', 'raoof-cars' ); ?></h2>
	<?php
	$latest = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 6,
			'ignore_sticky_posts' => true,
		)
	);
	if ( $latest->have_posts() ) :
		while ( $latest->have_posts() ) :
			$latest->the_post();
			get_template_part( 'template-parts/content/content', get_post_type() );
		endwhile;
		wp_reset_postdata();
	else :
		get_template_part( 'template-parts/content/content', 'none' );
	endif;
	?>
</section>
<?php
get_footer();
