<?php
/**
 * Single post template.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section class="container section with-sidebar">
	<div>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'single-article' ); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry-meta">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<span><?php the_category( ', ' ); ?></span>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="featured-image"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<div class="entry-tags"><?php the_tags( '', ' ', '' ); ?></div>
			</article>
			<?php
			$related = raoof_cars_related_posts( get_the_ID() );
			if ( $related && $related->have_posts() ) :
				?>
				<section class="related-posts">
					<h2><?php esc_html_e( 'Related Posts', 'raoof-cars' ); ?></h2>
					<div class="posts-grid">
						<?php while ( $related->have_posts() ) : $related->the_post(); ?>
							<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
						<?php endwhile; ?>
					</div>
				</section>
				<?php
				wp_reset_postdata();
			endif;
			?>
			<?php comments_template(); ?>
		<?php endwhile; ?>
	</div>
	<?php get_sidebar(); ?>
</section>
<?php
get_footer();
