<?php
/**
 * "Schedule your consultation" call-to-action band.
 * args: title, text, note, dark (bool), service (slug to preselect on the form)
 */
$ohc_title   = isset( $args['title'] ) ? $args['title'] : 'Begin Your Journey to Better Health';
$ohc_text    = isset( $args['text'] ) ? $args['text'] : '';
$ohc_note    = isset( $args['note'] ) ? $args['note'] : '';
$ohc_dark    = ! empty( $args['dark'] );
$ohc_link    = ohc_url( 'appointment' );
if ( ! empty( $args['service'] ) ) {
	$ohc_link = add_query_arg( 'service', $args['service'], $ohc_link );
}
?>
<section class="ohc-section ohc-cta-band<?php echo $ohc_dark ? ' ohc-cta-band--dark' : ''; ?>">
	<div class="ohc-container">
		<div class="ohc-cta-band__box ohc-reveal">
			<span class="ohc-accent-line" aria-hidden="true"></span>
			<h2 class="ohc-title"><?php echo esc_html( $ohc_title ); ?></h2>
			<?php if ( $ohc_text ) : ?>
				<p class="ohc-lead"><?php echo esc_html( $ohc_text ); ?></p>
			<?php endif; ?>
			<a class="ohc-btn ohc-btn--primary ohc-btn--lg" href="<?php echo esc_url( $ohc_link ); ?>">Schedule Your Consultation <?php echo ohc_icon( 'arrow-right', 20 ); // phpcs:ignore ?></a>
			<?php if ( $ohc_note ) : ?>
				<p class="ohc-cta-band__note"><?php echo ohc_icon( 'lock', 14 ); // phpcs:ignore ?> <?php echo esc_html( $ohc_note ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
