<?php
/**
 * Fallback template (blog / archives).
 */
get_header();
?>
<section class="ohc-section">
	<div class="ohc-container ohc-prose">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'ohc-post' ); ?>>
					<h2 class="ohc-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>Nothing found.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
