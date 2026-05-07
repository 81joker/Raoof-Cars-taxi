<?php
/**
 * Search template.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section class="container section with-sidebar">
	<div>
		<h1><?php printf( esc_html__( 'Search Results for: %s', 'raoof-cars' ), esc_html( get_search_query() ) ); ?></h1>
		<div class="posts-grid">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
				<?php endwhile; ?>
				<?php raoof_cars_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</div>
	</div>
	<?php get_sidebar(); ?>
</section>
<?php
get_footer();
