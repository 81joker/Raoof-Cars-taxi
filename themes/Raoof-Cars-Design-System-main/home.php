<?php
/**
 * Blog index template.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section class="container section with-sidebar">
	<div>
		<h1><?php single_post_title(); ?></h1>
		<div class="posts-grid">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
				<?php endwhile; ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php raoof_cars_pagination(); ?>
	</div>
	<?php get_sidebar(); ?>
</section>
<?php
get_footer();
