<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="ohc-page-head">
		<div class="ohc-container">
			<h1 class="ohc-page-head__title"><?php the_title(); ?></h1>
		</div>
	</section>
	<section class="ohc-section ohc-section--tight">
		<div class="ohc-container ohc-prose">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
