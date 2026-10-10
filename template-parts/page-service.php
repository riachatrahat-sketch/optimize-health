<?php
/**
 * Shared template for every service page (HRT, Peptide, Weight Loss …).
 * Content comes from ohc_services() in inc/content.php.
 */
$ohc_slug = $args['slug'];
$s        = ohc_services()[ $ohc_slug ];
$ohc_book = add_query_arg( 'service', $ohc_slug, ohc_url( 'appointment' ) );
?>

<!-- HERO -->
<section class="ohc-hero ohc-svc-hero">
	<div class="ohc-container ohc-split">
		<div class="ohc-split__text ohc-reveal">
			<nav class="ohc-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ohc_url( 'services' ) ); ?>">Services</a><span aria-hidden="true">/</span><span><?php echo esc_html( $s['menu'] ); ?></span></nav>
			<span class="ohc-accent-line" aria-hidden="true"></span>
			<h1 class="ohc-hero-title ohc-hero-title--blue"><?php echo esc_html( $s['title'] ); ?></h1>
			<p class="ohc-subtitle"><?php echo esc_html( $s['subtitle'] ); ?></p>
			<p class="ohc-lead"><?php echo esc_html( $s['desc'] ); ?></p>
			<div class="ohc-btn-row">
				<a class="ohc-btn ohc-btn--primary" href="<?php echo esc_url( $ohc_book ); ?>">Book a Consultation</a>
				<a class="ohc-btn ohc-btn--ghost" href="#about-treatment">Learn More</a>
			</div>
		</div>
		<div class="ohc-split__media ohc-reveal" style="--d:2">
			<div class="ohc-deco-photo">
				<span class="ohc-deco-photo__circle" aria-hidden="true"></span>
				<span class="ohc-deco-photo__square" aria-hidden="true"></span>
				<?php echo ohc_pic( $s['hero_img'], $s['hero_alt'], array( 'eager' => true, 'ratio' => 0.8, 'fallback' => isset( $s['hero_img_fb'] ) ? $s['hero_img_fb'] : '' ) ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>

<!-- WHAT IS -->
<section class="ohc-section" id="about-treatment">
	<div class="ohc-container ohc-split">
		<div class="ohc-split__media ohc-reveal">
			<div class="ohc-photo"><?php echo ohc_pic( $s['info_img'], $s['info_alt'], array( 'fallback' => isset( $s['info_img_fb'] ) ? $s['info_img_fb'] : '' ) ); // phpcs:ignore ?></div>
		</div>
		<div class="ohc-split__text ohc-reveal" style="--d:2">
			<span class="ohc-accent-line" aria-hidden="true"></span>
			<h2 class="ohc-title ohc-title--blue"><?php echo esc_html( $s['info_title'] ); ?></h2>
			<p class="ohc-text"><?php echo esc_html( $s['info_text'] ); ?></p>
			<ul class="ohc-checks">
				<?php foreach ( $s['info_points'] as $pt ) : ?>
					<li><span class="ohc-checks__icon"><?php echo ohc_icon( 'check', 16 ); // phpcs:ignore ?></span><?php echo esc_html( $pt ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<?php if ( ! empty( $s['benefits'] ) ) : ?>
<!-- BENEFITS -->
<section class="ohc-section ohc-section--soft">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-accent-line ohc-accent-line--center" aria-hidden="true"></span>
			<h2 class="ohc-title ohc-title--blue"><?php echo esc_html( $s['benefits']['title'] ); ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $s['benefits']['desc'] ); ?></p>
		</div>
		<div class="ohc-benefit-grid">
			<?php foreach ( $s['benefits']['items'] as $i => $b ) : ?>
				<div class="ohc-benefit-card ohc-reveal" style="--d:<?php echo (int) ( $i % 3 + 1 ); ?>">
					<span class="ohc-icon-box ohc-icon-box--blue"><?php echo ohc_icon( $b[0] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $b[1] ); ?></h3>
					<p><?php echo esc_html( $b[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( ! empty( $s['approach'] ) ) : ?>
<!-- APPROACH -->
<section class="ohc-section">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-accent-line ohc-accent-line--center" aria-hidden="true"></span>
			<h2 class="ohc-title ohc-title--blue"><?php echo esc_html( $s['approach']['title'] ); ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $s['approach']['desc'] ); ?></p>
		</div>
		<div class="ohc-split">
			<div class="ohc-split__media ohc-reveal">
				<div class="ohc-photo"><?php echo ohc_pic( $s['approach']['img'], $s['approach']['alt'], array( 'fallback' => isset( $s['approach']['img_fb'] ) ? $s['approach']['img_fb'] : '' ) ); // phpcs:ignore ?></div>
			</div>
			<ol class="ohc-split__text ohc-num-steps">
				<?php foreach ( $s['approach']['steps'] as $i => $st ) : ?>
					<li class="ohc-num-step ohc-reveal" style="--d:<?php echo (int) ( $i + 1 ); ?>">
						<span class="ohc-num-step__n"><?php echo (int) ( $i + 1 ); ?></span>
						<div><h3><?php echo esc_html( $st[0] ); ?></h3><p><?php echo esc_html( $st[1] ); ?></p></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- WHO CAN BENEFIT -->
<section class="ohc-section ohc-section--soft">
	<div class="ohc-container ohc-split">
		<div class="ohc-split__text ohc-reveal">
			<span class="ohc-accent-line" aria-hidden="true"></span>
			<h2 class="ohc-title ohc-title--blue"><?php echo esc_html( $s['who_title'] ); ?></h2>
			<p class="ohc-text"><?php echo esc_html( $s['who_text'] ); ?></p>
			<div class="ohc-who">
				<?php foreach ( $s['who'] as $w ) : ?>
					<div class="ohc-who__row">
						<span class="ohc-icon-circle"><?php echo ohc_icon( $w[0] ); // phpcs:ignore ?></span>
						<div><h3><?php echo esc_html( $w[1] ); ?></h3><p><?php echo esc_html( $w[2] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ohc-split__media ohc-reveal" style="--d:2">
			<div class="ohc-photo"><?php echo ohc_pic( $s['who_img'], $s['who_alt'], array( 'fallback' => isset( $s['who_img_fb'] ) ? $s['who_img_fb'] : '' ) ); // phpcs:ignore ?></div>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/part', 'cta', array(
	'title'   => $s['cta_title'],
	'text'    => $s['cta_text'],
	'note'    => $s['cta_note'],
	'service' => $ohc_slug,
) );
