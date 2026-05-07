<?php
/**
 * Main index fallback.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section class="container section">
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
</section>
<?php
get_footer();
