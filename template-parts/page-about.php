<?php
/**
 * About Us page.
 */
$c = ohc_about_content();
?>
<section class="ohc-page-hero ohc-blobs">
	<div class="ohc-container ohc-center ohc-reveal">
		<span class="ohc-badge"><?php echo esc_html( $c['hero_badge'] ); ?></span>
		<h1 class="ohc-hero-title"><?php echo ohc_kses( $c['hero_title'] ); // phpcs:ignore ?></h1>
		<p class="ohc-lead ohc-lead--narrow"><?php echo esc_html( $c['hero_desc'] ); ?></p>
	</div>
</section>

<section class="ohc-section">
	<div class="ohc-container ohc-split">
		<div class="ohc-split__text ohc-reveal">
			<span class="ohc-badge ohc-badge--orange">Our Mission</span>
			<h2 class="ohc-title"><?php echo ohc_kses( $c['mission_title'] ); // phpcs:ignore ?></h2>
			<?php foreach ( $c['mission_text'] as $p ) : ?>
				<p class="ohc-text"><?php echo esc_html( $p ); ?></p>
			<?php endforeach; ?>
			<div class="ohc-stats">
				<?php foreach ( $c['stats'] as $s ) : ?>
					<div class="ohc-stat">
						<strong data-ohc-count="<?php echo esc_attr( $s[0] ); ?>" data-suffix="<?php echo esc_attr( $s[1] ); ?>"><?php echo esc_html( $s[0] . $s[1] ); ?></strong>
						<span><?php echo esc_html( $s[2] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ohc-split__media ohc-reveal" style="--d:2">
			<div class="ohc-photo"><img src="<?php echo esc_url( $c['mission_img'] ); ?>" alt="Optimize Health Clinic interior" loading="lazy"></div>
		</div>
	</div>
</section>

<section class="ohc-section ohc-section--soft">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge ohc-badge--orange">Our Ethos</span>
			<h2 class="ohc-title"><?php echo esc_html( $c['values_title'] ); ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $c['values_desc'] ); ?></p>
		</div>
		<div class="ohc-feature-grid">
			<?php foreach ( $c['values'] as $i => $v ) : ?>
				<div class="ohc-feature-card ohc-reveal" style="--d:<?php echo (int) ( $i + 1 ); ?>">
					<span class="ohc-icon-box ohc-icon-box--<?php echo esc_attr( $v[1] ); ?>"><?php echo ohc_icon( $v[0] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $v[2] ); ?></h3>
					<p><?php echo esc_html( $v[3] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ohc-section">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<h2 class="ohc-title"><?php echo esc_html( $c['gallery_title'] ); ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $c['gallery_desc'] ); ?></p>
		</div>
		<div class="ohc-gallery">
			<?php foreach ( $c['gallery'] as $i => $g ) : ?>
				<figure class="ohc-gallery__item ohc-reveal" style="--d:<?php echo (int) ( $i + 1 ); ?>">
					<img src="<?php echo esc_url( $g[0] ); ?>" alt="<?php echo esc_attr( $g[1] ); ?>" loading="lazy">
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/part', 'cta', array(
	'title' => $c['cta_title'],
	'text'  => '',
	'note'  => '',
	'dark'  => true,
) );
