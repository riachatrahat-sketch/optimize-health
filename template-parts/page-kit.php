<?php
/**
 * Shared template for the at-home kit pages: Optimize DNA, Optimize PGx, Optimize Sexual Health.
 * Content: ohc_kits() in inc/content.php. Prices / Stripe / video: Customize → Test Kits.
 */
$k        = ohc_kit( $args['slug'] );
$ohc_img  = ohc_img( $k['img'] );
$ohc_buy  = $k['stripe'];
$ohc_ndom = count( $k['domains'] );
?>

<!-- HERO -->
<section class="ohc-hero ohc-kit-hero ohc-blobs">
	<div class="ohc-container ohc-split ohc-split--hero">
		<div class="ohc-split__text">
			<span class="ohc-badge ohc-reveal"><?php echo esc_html( $k['hero_badge'] ); ?></span>
			<h1 class="ohc-hero-title ohc-hero-title--caps ohc-reveal" style="--d:1"><?php echo ohc_kses( $k['hero_title'] ); // phpcs:ignore ?></h1>
			<p class="ohc-lead ohc-reveal" style="--d:2"><?php echo esc_html( $k['hero_desc'] ); ?></p>
			<ul class="ohc-feature-list<?php echo 2 === (int) $k['features_cols'] ? ' ohc-feature-list--2' : ''; ?> ohc-reveal" style="--d:3">
				<?php foreach ( $k['features'] as $f ) : ?>
					<li><span class="ohc-feature-list__check"><?php echo ohc_icon( 'check', 14 ); // phpcs:ignore ?></span><?php echo esc_html( $f ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p class="ohc-hook ohc-reveal" style="--d:4"><?php echo esc_html( $k['hook'] ); ?></p>
			<div class="ohc-btn-row ohc-reveal" style="--d:4">
				<a class="ohc-btn ohc-btn--primary" href="#order">Order Now — <?php echo esc_html( $k['price_new'] ); ?></a>
				<a class="ohc-btn ohc-btn--ghost" href="#how-it-works">How It Works</a>
			</div>
		</div>
		<div class="ohc-split__media ohc-reveal" style="--d:2">
			<div class="ohc-photo-card ohc-photo-card--product">
				<img src="<?php echo esc_url( $ohc_img ); ?>" alt="<?php echo esc_attr( $k['name'] . ' ' . $k['sub'] . ' by Optimize Health Clinic' ); ?>" width="1080" height="720" fetchpriority="high">
				<?php foreach ( $k['float'] as $i => $fl ) : ?>
					<div class="ohc-float <?php echo 0 === $i ? 'ohc-float--tr' : 'ohc-float--bl'; ?>">
						<span class="ohc-float__icon<?php echo 0 === $i ? ' is-blue' : ''; ?>">
							<?php
							if ( 0 === strpos( $fl[0], 'icon:' ) ) {
								echo ohc_icon( substr( $fl[0], 5 ), 18 ); // phpcs:ignore
							} else {
								echo esc_html( $fl[0] );
							}
							?>
						</span>
						<div><strong><?php echo esc_html( $fl[1] ); ?></strong><small><?php echo esc_html( $fl[2] ); ?></small></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ORDER -->
<section class="ohc-section ohc-section--tight" id="order">
	<div class="ohc-container">
		<div class="ohc-order-card ohc-reveal">
			<div class="ohc-order-card__left">
				<span class="ohc-badge">The Kit</span>
				<h2 class="ohc-order-card__name"><?php echo esc_html( $k['name'] ); ?></h2>
				<p class="ohc-order-card__sub"><?php echo esc_html( $k['sub'] ); ?></p>
				<?php echo ohc_price_html( $k ); // phpcs:ignore ?>
				<?php if ( ! empty( $k['price_note'] ) ) : ?>
					<p class="ohc-order-card__note"><?php echo esc_html( $k['price_note'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="ohc-order-card__right">
				<a class="ohc-btn ohc-btn--primary ohc-btn--lg ohc-btn--block" href="<?php echo esc_url( $ohc_buy ); ?>"><?php echo esc_html( $k['order_btn'] ); ?></a>
				<p class="ohc-order-card__trust"><?php echo ohc_icon( 'lock', 14 ); // phpcs:ignore ?> <?php echo esc_html( $k['trust'] ); ?></p>
				<ul class="ohc-points">
					<?php foreach ( $k['points'] as $pt ) : ?>
						<li><span><?php echo ohc_icon( 'check', 14 ); // phpcs:ignore ?></span><?php echo esc_html( $pt ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- HOW IT WORKS -->
<section class="ohc-section ohc-section--soft" id="how-it-works">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge">How It Works</span>
			<h2 class="ohc-title">Simple, At-Home Testing</h2>
			<p class="ohc-lead"><?php echo esc_html( $k['how_desc'] ); ?></p>
		</div>
		<div class="ohc-steps-wrap" data-ohc-steps>
		<div class="ohc-steps__track" aria-hidden="true"><div class="ohc-steps__fill"></div><div class="ohc-steps__pulse"></div></div>
		<ol class="ohc-steps">
			<?php foreach ( $k['steps'] as $i => $st ) : ?>
				<li class="ohc-step<?php echo ! empty( $st[3] ) ? ' is-optional' : ''; ?>" style="--i:<?php echo (int) $i; ?>">
					<span class="ohc-step__icon"><?php echo ohc_icon( $st[0], 26, '', true ); // phpcs:ignore ?></span>
					<span class="ohc-step__num">Step <?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3 class="ohc-step__title"><?php echo esc_html( $st[1] ); ?></h3>
					<?php if ( ! empty( $st[3] ) ) : ?><span class="ohc-step__opt">Optional</span><?php endif; ?>
					<?php if ( ! empty( $st[2] ) ) : ?><p class="ohc-step__desc"><?php echo esc_html( $st[2] ); ?></p><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
		</div>
	</div>
</section>

<!-- BLUEPRINT + VIDEO -->
<section class="ohc-section">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge"><?php echo esc_html( $k['bp_badge'] ); ?></span>
			<h2 class="ohc-title">And Why It Matters</h2>
		</div>
		<div class="ohc-split<?php echo empty( $k['video'] ) ? ' ohc-split--single' : ''; ?>">
			<div class="ohc-split__text ohc-reveal">
				<p class="ohc-eyebrow"><?php echo esc_html( $k['bp_eyebrow'] ); ?></p>
				<h3 class="ohc-title ohc-title--sm ohc-hero-title--caps"><?php echo ohc_kses( $k['bp_title'] ); // phpcs:ignore ?></h3>
				<p class="ohc-text"><?php echo esc_html( $k['bp_text'] ); ?></p>
				<?php if ( ! empty( $k['bp_points'] ) ) : ?>
					<ul class="ohc-vp">
						<?php foreach ( $k['bp_points'] as $i => $vp ) : ?>
							<li class="ohc-vp__item">
								<span class="ohc-icon-box ohc-icon-box--sm ohc-icon-box--<?php echo 1 === $i ? 'orange' : 'blue'; ?>"><?php echo ohc_icon( 'check', 18 ); // phpcs:ignore ?></span>
								<div><h4><?php echo esc_html( $vp[0] ); ?></h4><p><?php echo esc_html( $vp[1] ); ?></p></div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="ohc-btn ohc-btn--primary" href="#order"><?php echo esc_html( $k['order_short'] ); ?> — <?php echo esc_html( $k['price_new'] ); ?></a>
			</div>
			<?php if ( ! empty( $k['video'] ) ) : ?>
				<div class="ohc-split__media ohc-reveal" style="--d:2">
					<?php echo ohc_video( $k['video'], 'Why It Matters' ); // phpcs:ignore ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $k['bp_note'] ) ) : ?>
			<div class="ohc-notice ohc-notice--warn ohc-reveal">
				<span class="ohc-notice__icon"><?php echo ohc_icon( 'alert', 22 ); // phpcs:ignore ?></span>
				<div><strong><?php echo esc_html( $k['bp_note'][0] ); ?></strong><p><?php echo esc_html( $k['bp_note'][1] ); ?></p></div>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- PILLARS -->
<section class="ohc-section ohc-section--soft ohc-blobs">
	<div class="ohc-container">
		<div class="ohc-feature-grid">
			<?php foreach ( $k['pillars'] as $i => $p ) : ?>
				<div class="ohc-feature-card ohc-reveal" style="--d:<?php echo (int) ( $i + 1 ); ?>">
					<span class="ohc-icon-box ohc-icon-box--<?php echo 1 === $i ? 'blue' : 'orange'; ?>"><?php echo ohc_icon( $p[0] ); // phpcs:ignore ?></span>
					<h3><?php echo esc_html( $p[1] ); ?></h3>
					<p><?php echo esc_html( $p[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SCOPE / DOMAIN EXPLORER -->
<section class="ohc-section">
	<div class="ohc-container">
		<div class="ohc-section-head ohc-reveal">
			<span class="ohc-badge"><?php echo esc_html( $k['scope_badge'] ); ?></span>
			<h2 class="ohc-title"><?php echo ohc_kses( $k['scope_title'] ); // phpcs:ignore ?></h2>
			<p class="ohc-lead"><?php echo esc_html( $k['scope_desc'] ); ?></p>
			<div class="ohc-scope-stats">
				<?php foreach ( $k['scope_stats'] as $st ) : ?>
					<div class="ohc-scope-stat">
						<strong <?php echo $st[2] ? 'data-ohc-count="' . esc_attr( $st[0] ) . '"' : 'class="is-word"'; ?>><?php echo esc_html( $st[0] ); ?></strong>
						<span><?php echo ohc_kses( $st[1] ); // phpcs:ignore ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="ohc-dx ohc-reveal" data-ohc-dx data-label="<?php echo esc_attr( $k['scope_label'] ); ?>" data-total="<?php echo (int) $ohc_ndom; ?>">
			<div class="ohc-dx__list" role="tablist" aria-label="<?php echo esc_attr( $k['scope_label'] . 's' ); ?>">
				<?php foreach ( $k['domains'] as $i => $d ) : ?>
					<div class="ohc-dx__item<?php echo 0 === $i ? ' is-active' : ''; ?>" data-i="<?php echo (int) $i; ?>" data-icon="<?php echo esc_attr( $d[0] ); ?>">
						<button class="ohc-dx__tab" type="button" role="tab" id="ohc-dx-tab-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="ohc-dx-panel">
							<span class="ohc-dx__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="ohc-dx__title"><?php echo esc_html( $d[1] ); ?></span>
						</button>
						<div class="ohc-dx__body"><p><?php echo esc_html( $d[2] ); ?></p></div>
						<template class="ohc-dx__icon"><?php echo ohc_icon( $d[0], 34 ); // phpcs:ignore ?></template>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="ohc-dx__panel" id="ohc-dx-panel" role="tabpanel" aria-live="polite">
				<span class="ohc-dx__mark" data-dx-mark>01</span>
				<div class="ohc-dx__content" data-dx-content>
					<span class="ohc-dx__icon-lg" data-dx-icon><?php echo ohc_icon( $k['domains'][0][0], 34 ); // phpcs:ignore ?></span>
					<span class="ohc-dx__count" data-dx-count><?php echo esc_html( strtoupper( $k['scope_label'] ) . ' 01 / ' . str_pad( (string) $ohc_ndom, 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3 class="ohc-dx__heading" data-dx-heading><?php echo esc_html( $k['domains'][0][1] ); ?></h3>
					<p class="ohc-dx__desc" data-dx-desc><?php echo esc_html( $k['domains'][0][2] ); ?></p>
				</div>
				<div class="ohc-dx__foot">
					<div class="ohc-dx__dots">
						<?php for ( $i = 0; $i < $ohc_ndom; $i++ ) : ?>
							<button type="button" class="ohc-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-i="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( $k['scope_label'] . ' ' . ( $i + 1 ) ); ?>"></button>
						<?php endfor; ?>
					</div>
					<div class="ohc-dx__nav">
						<button type="button" class="ohc-slider-nav__arrow" data-dx="prev" aria-label="Previous"><?php echo ohc_icon( 'chevron-left', 18 ); // phpcs:ignore ?></button>
						<button type="button" class="ohc-slider-nav__arrow" data-dx="next" aria-label="Next"><?php echo ohc_icon( 'chevron-right', 18 ); // phpcs:ignore ?></button>
					</div>
				</div>
				<div class="ohc-dx__progress"><span></span></div>
			</div>
		</div>

		<?php if ( ! empty( $k['scope_note'] ) ) : ?>
			<div class="ohc-notice ohc-notice--warn ohc-reveal">
				<span class="ohc-notice__icon"><?php echo ohc_icon( 'alert', 22 ); // phpcs:ignore ?></span>
				<div><strong><?php echo esc_html( $k['scope_note'][0] ); ?></strong><p><?php echo esc_html( $k['scope_note'][1] ); ?></p></div>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- FINAL ORDER CARD -->
<section class="ohc-section ohc-section--tight-top" id="final-order">
	<div class="ohc-container">
		<div class="ohc-final ohc-reveal">
			<div class="ohc-final__text">
				<span class="ohc-badge ohc-badge--glass"><?php echo esc_html( $k['cta_badge'] ); ?></span>
				<h2 class="ohc-final__title"><?php echo ohc_kses( $k['cta_title'] ); // phpcs:ignore ?></h2>
				<p><?php echo esc_html( $k['cta_text'] ); ?></p>
				<?php echo ohc_price_html( $k ); // phpcs:ignore ?>
				<a class="ohc-btn ohc-btn--primary ohc-btn--lg" href="<?php echo esc_url( $ohc_buy ); ?>"><?php echo esc_html( $k['order_short'] ); ?> <?php echo ohc_icon( 'arrow-right', 18 ); // phpcs:ignore ?></a>
				<p class="ohc-final__trust"><?php echo ohc_icon( 'lock', 14 ); // phpcs:ignore ?> <?php echo esc_html( $k['trust'] ); ?></p>
			</div>
			<div class="ohc-final__media">
				<img src="<?php echo esc_url( $ohc_img ); ?>" alt="<?php echo esc_attr( $k['name'] . ' ' . $k['sub'] ); ?>" loading="lazy" width="1080" height="720">
			</div>
		</div>
	</div>
</section>

<!-- DISCLAIMER -->
<section class="ohc-section ohc-section--tight-top">
	<div class="ohc-container">
		<div class="ohc-disclaimer">
			<span class="ohc-notice__icon"><?php echo ohc_icon( 'info', 22 ); // phpcs:ignore ?></span>
			<div><h2>Disclaimer</h2><p><?php echo esc_html( $k['disclaimer'] ); ?></p></div>
		</div>
	</div>
</section>

<!-- STICKY ORDER BAR -->
<div class="ohc-kit-bar" data-ohc-kit-bar aria-hidden="true">
	<div class="ohc-container ohc-kit-bar__inner">
		<div class="ohc-kit-bar__info">
			<span class="ohc-kit-bar__name"><?php echo esc_html( $k['name'] . ' — ' . $k['sub'] ); ?></span>
			<?php echo ohc_price_html( $k ); // phpcs:ignore ?>
		</div>
		<a class="ohc-btn ohc-btn--primary" href="<?php echo esc_url( $ohc_buy ); ?>" tabindex="-1"><?php echo esc_html( $k['order_short'] ); ?></a>
	</div>
</div>
