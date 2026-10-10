<?php
/**
 * Site footer – shown on every page.
 */
$ohc_phone = ohc_opt( 'phone' );
$ohc_email = ohc_opt( 'email' );
$ohc_fb    = ohc_opt( 'facebook' );
$ohc_ig    = ohc_opt( 'instagram' );
$ohc_tel   = preg_replace( '/[^0-9+]/', '', $ohc_phone );
?>
</main>

<footer class="ohc-footer">
	<div class="ohc-footer__glow" aria-hidden="true"></div>

	<div class="ohc-container ohc-footer__grid">

		<div class="ohc-footer__col ohc-footer__brand">
			<?php echo ohc_logo( 'ohc-footer__logo' ); // phpcs:ignore ?>
			<p class="ohc-footer__desc">A serene refuge for your wellness journey. We provide tailored interventions grounded in science to optimize your health and vitality.</p>
			<div class="ohc-footer__social">
				<?php if ( $ohc_fb ) : ?>
					<a href="<?php echo esc_url( $ohc_fb ); ?>" target="_blank" rel="noopener" aria-label="Optimize Health Clinic on Facebook"><?php echo ohc_icon( 'facebook', 18 ); // phpcs:ignore ?></a>
				<?php endif; ?>
				<?php if ( $ohc_ig ) : ?>
					<a href="<?php echo esc_url( $ohc_ig ); ?>" target="_blank" rel="noopener" aria-label="Optimize Health Clinic on Instagram"><?php echo ohc_icon( 'instagram', 18 ); // phpcs:ignore ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="ohc-footer__col">
			<h2 class="ohc-footer__heading">Our Services</h2>
			<?php ohc_footer_menu(); ?>
		</div>

		<div class="ohc-footer__col">
			<h2 class="ohc-footer__heading">Contact Us</h2>
			<ul class="ohc-footer__contact">
				<li>
					<span class="ohc-footer__ico"><?php echo ohc_icon( 'map-pin', 18 ); // phpcs:ignore ?></span>
					<a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( str_replace( "\n", ' ', ohc_opt( 'address' ) ) ) ); ?>" target="_blank" rel="noopener"><?php echo nl2br( esc_html( ohc_opt( 'address' ) ) ); ?></a>
				</li>
				<li>
					<span class="ohc-footer__ico"><?php echo ohc_icon( 'phone', 18 ); // phpcs:ignore ?></span>
					<a href="tel:<?php echo esc_attr( $ohc_tel ); ?>"><?php echo esc_html( $ohc_phone ); ?></a>
				</li>
				<li>
					<span class="ohc-footer__ico"><?php echo ohc_icon( 'mail', 18 ); // phpcs:ignore ?></span>
					<a href="mailto:<?php echo esc_attr( $ohc_email ); ?>"><?php echo esc_html( $ohc_email ); ?></a>
				</li>
			</ul>
		</div>

		<div class="ohc-footer__col">
			<h2 class="ohc-footer__heading">Clinic Hours</h2>
			<p class="ohc-open-status" data-ohc-open hidden><span class="ohc-live-dot" aria-hidden="true"></span><span data-ohc-open-text></span></p>
			<ul class="ohc-footer__hours">
				<li data-days="1,2,3,4,5" data-hours="<?php echo esc_attr( ohc_opt( 'hours_wk' ) ); ?>"><span>Mon - Fri</span><span class="ohc-footer__time"><?php echo esc_html( ohc_opt( 'hours_wk' ) ); ?></span></li>
				<li data-days="6" data-hours="<?php echo esc_attr( ohc_opt( 'hours_sat' ) ); ?>"><span>Saturday</span><span class="ohc-footer__time"><?php echo esc_html( ohc_opt( 'hours_sat' ) ); ?></span></li>
				<li data-days="0" data-hours="<?php echo esc_attr( ohc_opt( 'hours_sun' ) ); ?>"><span>Sunday</span><span class="ohc-footer__time<?php echo 'closed' === strtolower( ohc_opt( 'hours_sun' ) ) ? ' is-closed' : ''; ?>"><?php echo esc_html( ohc_opt( 'hours_sun' ) ); ?></span></li>
			</ul>
		</div>
	</div>

	<div class="ohc-footer__bottom">
		<div class="ohc-container ohc-footer__bottom-inner">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Optimize Health Clinic. All rights reserved.</p>
			<?php
			$ohc_privacy = get_privacy_policy_url();
			$ohc_terms   = get_page_by_path( 'terms-of-service' );
			if ( $ohc_privacy || $ohc_terms ) :
				?>
				<div class="ohc-footer__legal">
					<?php if ( $ohc_privacy ) : ?><a href="<?php echo esc_url( $ohc_privacy ); ?>">Privacy Policy</a><?php endif; ?>
					<?php if ( $ohc_terms ) : ?><a href="<?php echo esc_url( get_permalink( $ohc_terms ) ); ?>">Terms of Service</a><?php endif; ?>
				</div>
			<?php endif; ?>
			<p class="ohc-footer__credit">Website designed &amp; developed by <a href="https://businesspartner.live/" target="_blank" rel="noopener">Business Partner</a></p>
			<a class="ohc-to-top" href="#ohc-header" aria-label="Back to top"><?php echo ohc_icon( 'arrow-right', 18 ); // phpcs:ignore ?></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
