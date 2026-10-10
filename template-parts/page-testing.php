<?php
/**
 * At-Home Testing listing page.
 */
$c = ohc_testing_content();
?>
<section class="ohc-page-hero ohc-blobs">
	<div class="ohc-container ohc-center ohc-reveal">
		<span class="ohc-badge"><?php echo esc_html( $c['badge'] ); ?></span>
		<h1 class="ohc-hero-title"><?php echo ohc_kses( $c['title'] ); // phpcs:ignore ?></h1>
		<p class="ohc-lead ohc-lead--narrow"><?php echo esc_html( $c['desc'] ); ?></p>
	</div>
</section>

<section class="ohc-section ohc-section--tight-top">
	<div class="ohc-container">
		<?php get_template_part( 'template-parts/part', 'cards', array( 'kind' => 'kits' ) ); ?>

		<div class="ohc-disclaimer ohc-disclaimer--spaced ohc-reveal">
			<span class="ohc-notice__icon ohc-notice__icon--blue"><?php echo ohc_icon( 'info', 22 ); // phpcs:ignore ?></span>
			<div>
				<h2><?php echo esc_html( $c['disclosure_title'] ); ?></h2>
				<p><?php echo esc_html( $c['disclosure'] ); ?></p>
			</div>
		</div>
	</div>
</section>
