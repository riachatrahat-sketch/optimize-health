<?php
/**
 * Confirm Your Order page.
 * Set each Stripe Payment Link's "After payment → redirect" to:
 *   https://YOURSITE/order-confirmation/?kit=optimize-dna   (or optimize-pgx / optimize-sti)
 * so the right kit is pre-selected here.
 */
?>
<section class="ohc-page-hero ohc-blobs">
	<div class="ohc-container ohc-center ohc-reveal">
		<span class="ohc-badge">Almost done</span>
		<h1 class="ohc-hero-title">Confirm Your <span class="ohc-text-gradient">Order</span></h1>
		<p class="ohc-lead ohc-lead--narrow">Thank you for your purchase. Please confirm where we should ship your kit so we can send it out right away.</p>
	</div>
</section>

<section class="ohc-section ohc-section--tight-top">
	<div class="ohc-container ohc-form-split">
		<div class="ohc-form-card ohc-reveal">
			<?php echo ohc_form( 'order' ); // phpcs:ignore ?>
		</div>
		<aside class="ohc-info-card ohc-reveal" style="--d:2">
			<h2 class="ohc-info-card__title">What happens next</h2>
			<ol class="ohc-next">
				<li><span class="ohc-icon-box ohc-icon-box--blue ohc-icon-box--sm"><?php echo ohc_icon( 'box', 18 ); // phpcs:ignore ?></span><div><strong>We ship your kit</strong><small>Discreet packaging, sent to the address you confirm.</small></div></li>
				<li><span class="ohc-icon-box ohc-icon-box--orange ohc-icon-box--sm"><?php echo ohc_icon( 'swab', 18 ); // phpcs:ignore ?></span><div><strong>Collect your sample</strong><small>Follow the simple instructions inside the box.</small></div></li>
				<li><span class="ohc-icon-box ohc-icon-box--blue ohc-icon-box--sm"><?php echo ohc_icon( 'mail', 18 ); // phpcs:ignore ?></span><div><strong>Return it prepaid</strong><small>Use the prepaid mailer to send it to the lab.</small></div></li>
				<li><span class="ohc-icon-box ohc-icon-box--orange ohc-icon-box--sm"><?php echo ohc_icon( 'report', 18 ); // phpcs:ignore ?></span><div><strong>Get your results</strong><small>Review them with a healthcare professional.</small></div></li>
			</ol>
			<p class="ohc-info-card__help">Questions about your order? Call <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', ohc_opt( 'phone' ) ) ); ?>"><?php echo esc_html( ohc_opt( 'phone' ) ); ?></a></p>
		</aside>
	</div>
</section>
