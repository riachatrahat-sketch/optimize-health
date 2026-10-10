<?php
/**
 * Book Appointment page.
 */
?>
<section class="ohc-page-hero ohc-blobs">
	<div class="ohc-container ohc-center ohc-reveal">
		<span class="ohc-badge">Book Appointment</span>
		<h1 class="ohc-hero-title">Schedule Your <span class="ohc-text-gradient">Consultation</span></h1>
		<p class="ohc-lead ohc-lead--narrow">Send us your details and our patient care team will contact you to confirm a time that works for you.</p>
	</div>
</section>

<section class="ohc-section ohc-section--tight-top">
	<div class="ohc-container ohc-form-split">
		<div class="ohc-form-card ohc-reveal">
			<?php echo ohc_form( 'appointment' ); // phpcs:ignore ?>
		</div>
		<aside class="ohc-info-card ohc-reveal" style="--d:2">
			<h2 class="ohc-info-card__title">Prefer to talk?</h2>
			<ul class="ohc-contact-list">
				<li><span class="ohc-icon-box ohc-icon-box--orange ohc-icon-box--sm"><?php echo ohc_icon( 'phone', 18 ); // phpcs:ignore ?></span><div><small>Call Now</small><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', ohc_opt( 'phone' ) ) ); ?>"><?php echo esc_html( ohc_opt( 'phone' ) ); ?></a></div></li>
				<li><span class="ohc-icon-box ohc-icon-box--blue ohc-icon-box--sm"><?php echo ohc_icon( 'mail', 18 ); // phpcs:ignore ?></span><div><small>Mail Us</small><a href="mailto:<?php echo esc_attr( ohc_opt( 'email' ) ); ?>"><?php echo esc_html( ohc_opt( 'email' ) ); ?></a></div></li>
				<li><span class="ohc-icon-box ohc-icon-box--blue ohc-icon-box--sm"><?php echo ohc_icon( 'map-pin', 18 ); // phpcs:ignore ?></span><div><small>Visit Us</small><span><?php echo nl2br( esc_html( ohc_opt( 'address' ) ) ); ?></span></div></li>
			</ul>
			<div class="ohc-hours">
				<h3><?php echo ohc_icon( 'clock', 18 ); // phpcs:ignore ?> Clinic Hours</h3>
				<p><span>Mon - Fri</span><strong><?php echo esc_html( ohc_opt( 'hours_wk' ) ); ?></strong></p>
				<p><span>Saturday</span><strong><?php echo esc_html( ohc_opt( 'hours_sat' ) ); ?></strong></p>
				<p><span>Sunday</span><strong><?php echo esc_html( ohc_opt( 'hours_sun' ) ); ?></strong></p>
			</div>
		</aside>
	</div>
</section>
