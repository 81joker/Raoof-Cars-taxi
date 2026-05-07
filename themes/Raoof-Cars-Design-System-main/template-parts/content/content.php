<?php
/**
 * Generic content card.
 *
 * @package Raoof_Cars
 */
?>
<article <?php post_class( 'post-card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="post-thumb-link" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large' ); ?>
		<?php endif; ?>
	</a>
	<div class="post-card-body">
		<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
		<h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="post-excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
