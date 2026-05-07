<?php
/**
 * Main index fallback.
 *
 * @package Raoof_Cars
 */

get_header();
?>
<section >
	<div >
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
                <P>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta vitae laudantium est! Optio odit corrupti quos delectus ipsa obcaecati molestias nihil sint, temporibus dolor nisi quaerat laboriosam! Iste, illo iusto.
                </P>
			<?php endwhile; ?>
	
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
?>
