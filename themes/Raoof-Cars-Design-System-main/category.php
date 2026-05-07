<?php
/**
 * Category archive template.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section class="container section with-sidebar">
	<div>
		<header class="archive-header">
			<?php single_cat_title( '<h1>', true ); ?>
			<?php if ( category_description() ) : ?>
				<div class="archive-description"><?php echo wp_kses_post( category_description() ); ?></div>
			<?php endif; ?>
		</header>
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
