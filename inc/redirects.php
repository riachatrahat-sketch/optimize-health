<?php
/**
 * 301 redirects from the old website's URLs, so old links, Google results and
 * ads keep working:
 *   /custom-page?url=appointment      → /appointment/
 *   /custom-page?url=nutrigenomics    → /optimize-dna/   (old Nutrigenomics kit)
 *   /services-2/, /service-details2/ … (older Next.js site) → new pages
 * Edit the two maps below to add more.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Old "custom-page?url=XXX" value → new page slug. Unlisted values go to the page with the same slug. */
function ohc_redirect_custom_page_map() {
	return array(
		'home'                          => '',
		'advance-diagnostic-laboratory' => 'advanced-diagnostic-laboratory',
		'nutrigenomics'                 => 'optimize-dna',
		'nutrigenomics-dna-test'        => 'optimize-dna',
		'nutrithryv'                    => 'optimize-dna',
		'abouttest'                     => 'about',
		'discount'                      => '',
		'confirmation'                  => 'order-confirmation',
		'confirm-order'                 => 'order-confirmation',
		'testing'                       => 'at-home-testing',
		'contact'                       => 'appointment',
	);
}

/** Old path → new page slug. */
function ohc_redirect_path_map() {
	return array(
		'services-2'        => 'services',
		'service-details'   => 'hormone-replacement',
		'service-details2'  => 'peptide-therapy',
		'service-details3'  => 'weight-loss',
		'service-details4'  => 'sexual-wellness',
		'service-details5'  => 'aesthetics',
		'service-details6'  => 'hair-restoration',
		'contact'           => 'appointment',
		'custom-page'       => '',
		'nutrigenomics'     => 'optimize-dna',
		'advance-diagnostic-laboratory' => 'advanced-diagnostic-laboratory',
	);
}

add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $home && 0 === strpos( $path, $home ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}

	// /custom-page?url=xxx
	if ( 'custom-page' === $path && isset( $_GET['url'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$old = sanitize_title( wp_unslash( $_GET['url'] ) ); // phpcs:ignore
		$map = ohc_redirect_custom_page_map();
		$new = array_key_exists( $old, $map ) ? $map[ $old ] : $old;
		if ( '' === $new || get_page_by_path( $new ) ) {
			wp_safe_redirect( ohc_url( $new ), 301 );
			exit;
		}
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}

	$map = ohc_redirect_path_map();
	if ( array_key_exists( $path, $map ) ) {
		wp_safe_redirect( ohc_url( $map[ $path ] ), 301 );
		exit;
	}
} );
