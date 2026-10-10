<?php
/**
 * Services page: hero, services grid, about.
 */
$c = ohc_services_page_content();
?>
<section class="ohc-hero ohc-blobs ohc-svc-page-hero">
	<div class="ohc-container ohc-split">
		<div class="ohc-split__text ohc-reveal">
			<span class="ohc-badge">✦ Premium Healthcare</span>
			<h1 class="ohc-hero-title"><?php echo ohc_kses( $c['hero_title'] ); // phpcs:ignore ?></h1>
			<p class="ohc-lead"><?php echo esc_html( $c['hero_desc'] ); ?></p>
			<a class="ohc-btn ohc-btn--primary" href="<?php echo esc_url( ohc_url( 'appointment' ) ); ?>">Get In Touch Today</a>
		</div>
		<div class="ohc-split__media ohc-reveal" style="--d:2">
			<div class="ohc-photo-card ohc-photo-card--wide">
				<img src="<?php echo esc_url( $c['hero_img'] ); ?>" alt="Online doctor consultation" fetchpriority="high">
				<div class="ohc-float ohc-float--bl">
					<span class="ohc-float__icon"><?php echo ohc_icon( 'heart', 18 ); // phpcs:ignore ?></span>
					<div><strong>Premium</strong><small>Wellness</small></div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ohc-section ohc-section--soft" id="all-services">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<h2 class="ohc-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $c['desc'] ); ?></p>
		</div>
		<?php get_template_part( 'template-parts/part', 'cards', array( 'kind' => 'services' ) ); ?>
	</div>
</section>

<section class="ohc-section">
	<div class="ohc-container ohc-split ohc-split--about">
		<div class="ohc-split__media ohc-reveal">
			<div class="ohc-photo ohc-photo--tall"><img src="<?php echo esc_url( $c['about_img'] ); ?>" alt="Caring medical professional" loading="lazy"></div>
		</div>
		<div class="ohc-split__text ohc-reveal" style="--d:2">
			<span class="ohc-badge">About Us</span>
			<h2 class="ohc-title"><?php echo esc_html( $c['about_title'] ); ?></h2>
			<?php foreach ( $c['about_text'] as $p ) : ?>
				<p class="ohc-text"><?php echo esc_html( $p ); ?></p>
			<?php endforeach; ?>
			<div class="ohc-stats">
				<?php
				$ohc_stats = array(
					array( ohc_opt( 'stat_patients' ), 'Patients Treated' ),
					array( ohc_opt( 'stat_years' ), 'Years Experience' ),
				);
				foreach ( $ohc_stats as $s ) :
					preg_match( '/^(\d+)(.*)$/', $s[0], $m );
					?>
					<div class="ohc-stat">
						<?php if ( $m ) : ?>
							<strong data-ohc-count="<?php echo esc_attr( $m[1] ); ?>" data-suffix="<?php echo esc_attr( $m[2] ); ?>"><?php echo esc_html( $s[0] ); ?></strong>
						<?php else : ?>
							<strong><?php echo esc_html( $s[0] ); ?></strong>
						<?php endif; ?>
						<span><?php echo esc_html( $s[1] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
