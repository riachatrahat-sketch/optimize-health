<?php
/**
 * Homepage: hero slider, about, video gallery, book appointment.
 * Videos: Appearance → Customize → Clinic Settings → "Homepage video gallery".
 */
$c      = ohc_home_content();
$videos = ohc_youtube_ids( ohc_opt( 'home_videos' ) );
?>

<!-- HERO SLIDER -->
<section class="ohc-hero-slider" aria-roledescription="carousel" aria-label="Highlights">
	<div class="ohc-container">
		<div class="ohc-slides">
			<?php foreach ( $c['slides'] as $i => $s ) : ?>
				<div class="ohc-slide<?php echo 0 === $i ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' of ' . count( $c['slides'] ) ); ?>" <?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>>
					<div class="ohc-slide__content">
						<span class="ohc-badge"><?php echo esc_html( $s['badge'] ); ?></span>
						<?php if ( 0 === $i ) : ?>
							<h1 class="ohc-hero-title"><?php echo ohc_kses( $s['title'] ); // phpcs:ignore ?></h1>
						<?php else : ?>
							<h2 class="ohc-hero-title"><?php echo ohc_kses( $s['title'] ); // phpcs:ignore ?></h2>
						<?php endif; ?>
						<p class="ohc-lead"><?php echo esc_html( $s['desc'] ); ?></p>
						<div class="ohc-btn-row">
							<a class="ohc-btn ohc-btn--primary" href="<?php echo esc_url( ohc_url( $s['btn1'][1] ) ); ?>" <?php echo 0 === $i ? '' : 'tabindex="-1"'; ?>><?php echo esc_html( $s['btn1'][0] ); ?></a>
							<a class="ohc-btn ohc-btn--ghost" href="<?php echo esc_url( ohc_url( $s['btn2'][1] ) ); ?>" <?php echo 0 === $i ? '' : 'tabindex="-1"'; ?>><?php echo esc_html( $s['btn2'][0] ); ?></a>
						</div>
					</div>
					<div class="ohc-slide__media">
						<div class="ohc-photo-card">
							<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
							<div class="ohc-float ohc-float--tr"><span class="ohc-star">★</span> <?php echo esc_html( str_replace( '★ ', '', $s['badge_top'] ) ); ?></div>
							<div class="ohc-float ohc-float--bl">
								<span class="ohc-float__icon"><?php echo ohc_icon( 'users', 18 ); // phpcs:ignore ?></span>
								<div><strong><?php echo esc_html( $s['badge_big'] ); ?></strong><small><?php echo esc_html( $s['badge_small'] ); ?></small></div>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="ohc-slider-nav">
			<button class="ohc-slider-nav__arrow" type="button" data-slide="prev" aria-label="Previous slide"><?php echo ohc_icon( 'chevron-left', 20 ); // phpcs:ignore ?></button>
			<div class="ohc-slider-nav__dots">
				<?php foreach ( $c['slides'] as $i => $s ) : ?>
					<button type="button" class="ohc-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( 'Go to slide ' . ( $i + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
			<button class="ohc-slider-nav__arrow" type="button" data-slide="next" aria-label="Next slide"><?php echo ohc_icon( 'chevron-right', 20 ); // phpcs:ignore ?></button>
		</div>
	</div>
</section>

<!-- ABOUT -->
<section class="ohc-section ohc-section--soft ohc-blobs">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge"><?php echo esc_html( $c['about']['badge'] ); ?></span>
			<h2 class="ohc-title"><?php echo ohc_kses( $c['about']['title'] ); // phpcs:ignore ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $c['about']['desc'] ); ?></p>
		</div>
		<div class="ohc-feature-grid">
			<?php foreach ( $c['about']['cards'] as $i => $card ) : ?>
				<div class="ohc-feature-card ohc-reveal" style="--d:<?php echo (int) ( $i % 3 + 1 ); ?>">
					<span class="ohc-icon-box ohc-icon-box--<?php echo esc_attr( $card[1] ); ?>"><?php echo ohc_icon( $card[0] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $card[2] ); ?></h3>
					<p><?php echo esc_html( $card[3] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $videos ) :
	// With only 2 videos, repeat them so the carousel always has a preview on both sides.
	$ohc_slides = count( $videos ) === 2 ? array_merge( $videos, $videos ) : $videos;
	?>
<!-- VIDEO GALLERY -->
<section class="ohc-section ohc-vgal-section">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge">Watch &amp; Learn</span>
			<h2 class="ohc-title">Video Gallery</h2>
		</div>
	</div>
	<div class="ohc-vgal ohc-reveal" data-ohc-vgal data-count="<?php echo (int) count( $videos ); ?>">
		<div class="ohc-vgal__stage">
			<?php foreach ( $ohc_slides as $i => $vid ) : ?>
				<div class="ohc-vgal__slide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-i="<?php echo (int) $i; ?>">
					<?php echo ohc_video( $vid, 'Play video' ); // phpcs:ignore ?>
				</div>
			<?php endforeach; ?>
			<?php if ( count( $videos ) > 1 ) : ?>
				<button class="ohc-vgal__arrow ohc-vgal__arrow--prev" type="button" data-vgal="prev" aria-label="Previous video"><?php echo ohc_icon( 'chevron-left', 22 ); // phpcs:ignore ?></button>
				<button class="ohc-vgal__arrow ohc-vgal__arrow--next" type="button" data-vgal="next" aria-label="Next video"><?php echo ohc_icon( 'chevron-right', 22 ); // phpcs:ignore ?></button>
			<?php endif; ?>
		</div>
		<?php if ( count( $videos ) > 1 ) : ?>
			<div class="ohc-vgal__dots">
				<?php foreach ( $videos as $i => $vid ) : ?>
					<button type="button" class="ohc-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-vgal="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( 'Video ' . ( $i + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<!-- BOOK APPOINTMENT -->
<section class="ohc-section ohc-section--soft" id="book">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge ohc-badge--orange">Get Started</span>
			<h2 class="ohc-title">Book Appointment</h2>
			<p class="ohc-lead">Tell us a little about yourself and our patient care team will reach out to schedule your consultation.</p>
		</div>
		<div class="ohc-form-card ohc-form-card--center ohc-reveal" style="--d:1">
			<?php echo ohc_form( 'appointment', 'Submit' ); // phpcs:ignore ?>
		</div>
		<p class="ohc-book-alt ohc-reveal">Prefer to talk? Call <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', ohc_opt( 'phone' ) ) ); ?>"><?php echo esc_html( ohc_opt( 'phone' ) ); ?></a></p>
	</div>
</section>
