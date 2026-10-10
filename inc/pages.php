<?php
/**
 * Creates every page, the homepage setting and the menus the first time the
 * theme is activated. Existing pages with the same slug are never touched.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ohc_required_pages() {
	$pages = array(
		'home'            => 'Home',
		'about'           => 'About Us',
		'services'        => 'Services',
		'at-home-testing' => 'At-Home Testing',
	);
	foreach ( ohc_services() as $slug => $s ) {
		$pages[ $slug ] = $s['title'];
	}
	foreach ( ohc_kits() as $slug => $k ) {
		$pages[ $slug ] = $k['name'] . ' – ' . $k['sub'];
	}
	$pages['appointment']        = 'Book Appointment';
	$pages['order-confirmation'] = 'Confirm Your Order';
	return $pages;
}

function ohc_run_setup() {
	// Pretty permalinks are required for /about/, /services/ … to work.
	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	$ids = array();
	foreach ( ohc_required_pages() as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => '',
		) );
	}

	// Homepage = "Home" page.
	if ( ! empty( $ids['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	flush_rewrite_rules();
	update_option( 'ohc_setup_version', OHC_VERSION );
}

add_action( 'after_switch_theme', 'ohc_run_setup' );

/* Safety net: if activation hook did not run (e.g. theme uploaded over itself), run once from admin. */
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && get_option( 'ohc_setup_version' ) !== OHC_VERSION ) {
		ohc_run_setup();
	}
} );

/* Keep the order-confirmation page out of search engines. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( in_array( ohc_current_slug(), array( 'order-confirmation' ), true ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );
