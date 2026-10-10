<?php
/**
 * Reusable card grids.
 *   get_template_part( 'template-parts/part', 'cards', array( 'kind' => 'services' ) )
 *   get_template_part( 'template-parts/part', 'cards', array( 'kind' => 'kits' ) )
 */
$ohc_kind = isset( $args['kind'] ) ? $args['kind'] : 'services';
$ohc_i    = 0;

if ( 'kits' === $ohc_kind ) : ?>
	<div class="ohc-kit-grid">
		<?php foreach ( array_keys( ohc_kits() ) as $ohc_slug ) :
			$k = ohc_kit( $ohc_slug );
			$ohc_i++;
			?>
			<a class="ohc-kit-card ohc-reveal" style="--d:<?php echo (int) $ohc_i; ?>" href="<?php echo esc_url( ohc_url( $ohc_slug ) ); ?>">
				<div class="ohc-kit-card__media">
					<img src="<?php echo esc_url( ohc_img( $k['card_img'] ) ); ?>" alt="<?php echo esc_attr( $k['name'] . ' ' . $k['sub'] ); ?>" loading="lazy" width="760" height="507">
					<span class="ohc-kit-card__tag"><?php echo esc_html( $k['tag'] ); ?></span>
				</div>
				<div class="ohc-kit-card__body">
					<span class="ohc-icon-box ohc-icon-box--<?php echo 0 === $ohc_i % 2 ? 'orange' : 'blue'; ?>"><?php echo ohc_icon( $k['icon'] ); // phpcs:ignore ?></span>
					<h3 class="ohc-kit-card__name"><?php echo esc_html( $k['name'] ); ?></h3>
					<p class="ohc-kit-card__sub"><?php echo esc_html( $k['sub'] ); ?></p>
					<p class="ohc-kit-card__text"><?php echo esc_html( $k['card_text'] ); ?></p>
					<div class="ohc-kit-card__foot">
						<?php echo ohc_price_html( $k ); // phpcs:ignore ?>
						<span class="ohc-btn ohc-btn--primary ohc-btn--sm ohc-kit-card__cta">View Test <?php echo ohc_icon( 'arrow-right', 16 ); // phpcs:ignore ?></span>
					</div>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
<?php else :
	// Services grid. 'include_kits' => true adds the 3 test kits as cards too (Services page).
	$ohc_cards = array();
	foreach ( ohc_services() as $ohc_slug => $s ) {
		$ohc_cards[] = array( $ohc_slug, $s['title'], $s['card_sub'], $s['card_text'], $s['card_img'], $s['icon'], isset( $s['card_img_fb'] ) ? $s['card_img_fb'] : '' );
	}
	if ( ! empty( $args['include_kits'] ) ) {
		foreach ( array_keys( ohc_kits() ) as $ohc_slug ) {
			$k           = ohc_kit( $ohc_slug );
			$ohc_cards[] = array( $ohc_slug, $k['name'], $k['svc_sub'], $k['svc_text'], ohc_img( $k['card_img'] ), $k['icon'], '' );
		}
	}
	?>
	<div class="ohc-service-grid">
		<?php foreach ( $ohc_cards as $card ) :
			list( $ohc_slug, $ohc_title, $ohc_sub, $ohc_text, $ohc_cimg, $ohc_icon, $ohc_cfb ) = $card;
			$ohc_i++;
			?>
			<article class="ohc-service-card ohc-reveal" style="--d:<?php echo (int) ( ( $ohc_i - 1 ) % 3 + 1 ); ?>">
				<a class="ohc-service-card__media" href="<?php echo esc_url( ohc_url( $ohc_slug ) ); ?>" tabindex="-1" aria-hidden="true">
					<?php echo ohc_pic( $ohc_cimg, '', array( 'ratio' => 0.6, 'sizes' => '(max-width: 720px) 92vw, (max-width: 1024px) 46vw, 380px', 'fallback' => $ohc_cfb ) ); // phpcs:ignore ?>
				</a>
				<div class="ohc-service-card__body">
					<span class="ohc-icon-box ohc-icon-box--<?php echo 0 === $ohc_i % 2 ? 'orange' : 'blue'; ?>"><?php echo ohc_icon( $ohc_icon ); // phpcs:ignore ?></span>
					<h3 class="ohc-service-card__title"><a href="<?php echo esc_url( ohc_url( $ohc_slug ) ); ?>"><?php echo esc_html( $ohc_title ); ?></a></h3>
					<p class="ohc-service-card__sub"><?php echo esc_html( $ohc_sub ); ?></p>
					<p class="ohc-service-card__text"><?php echo esc_html( $ohc_text ); ?></p>
					<a class="ohc-link-arrow" href="<?php echo esc_url( ohc_url( $ohc_slug ) ); ?>">Read More <?php echo ohc_icon( 'arrow-right', 16 ); // phpcs:ignore ?><span class="screen-reader-text"> about <?php echo esc_html( $ohc_title ); ?></span></a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
