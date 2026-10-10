<?php
get_header();
?>
<section class="ohc-section ohc-404">
	<div class="ohc-container ohc-center">
		<span class="ohc-badge">Error 404</span>
		<h1 class="ohc-title">Page not found</h1>
		<p class="ohc-lead">The page you’re looking for has moved or no longer exists.</p>
		<div class="ohc-btn-row ohc-btn-row--center">
			<a class="ohc-btn ohc-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to Homepage</a>
			<a class="ohc-btn ohc-btn--ghost" href="<?php echo esc_url( ohc_url( 'services' ) ); ?>">View Services</a>
		</div>
	</div>
</section>
<?php
get_footer();
