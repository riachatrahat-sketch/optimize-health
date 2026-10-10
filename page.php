<?php
/**
 * Pages. Theme pages (about, services, service details, kits, forms) are
 * matched by slug – see ohc_page_type() in inc/helpers.php. Any other page
 * (e.g. Privacy Policy) shows its normal editor content.
 */
get_header();

while ( have_posts() ) :
	the_post();
	$ohc_slug = ohc_current_slug();
	$ohc_type = ohc_page_type( $ohc_slug );

	if ( $ohc_type ) {
		get_template_part( 'template-parts/page', $ohc_type, array( 'slug' => $ohc_slug ) );
	} else {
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
	}
endwhile;

get_footer();
