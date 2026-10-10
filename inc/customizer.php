<?php
/**
 * Appearance → Customize:
 *   "Clinic Settings" – phone, email, address, hours, social links, form email, home videos.
 *   "Test Kits"       – Stripe link, prices and video for each kit.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'customize_register', function ( $wp_customize ) {

	/* ---------- Clinic Settings ---------- */
	$wp_customize->add_section( 'ohc_clinic', array(
		'title'    => __( 'Clinic Settings', 'optimize-health' ),
		'priority' => 30,
	) );

	$d = ohc_clinic_defaults();
	$fields = array(
		'phone'        => array( 'Phone', 'text' ),
		'email'        => array( 'Public email', 'email' ),
		'address'      => array( 'Address', 'textarea' ),
		'hours_wk'     => array( 'Hours: Mon – Fri', 'text' ),
		'hours_sat'    => array( 'Hours: Saturday', 'text' ),
		'hours_sun'    => array( 'Hours: Sunday', 'text' ),
		'facebook'     => array( 'Facebook URL', 'url' ),
		'instagram'    => array( 'Instagram URL', 'url' ),
		'notify_email' => array( 'Send form submissions to (email)', 'email' ),
		'home_videos'  => array( 'Homepage video gallery – YouTube links, one per line (empty = hidden)', 'textarea' ),
		'stat_patients'=> array( 'Stat: patients treated (e.g. 15k+)', 'text' ),
		'stat_years'   => array( 'Stat: years of experience (e.g. 15+)', 'text' ),
	);

	foreach ( $fields as $key => $f ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $f[1] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $f[1] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $f[1] ) {
			$sanitize = 'sanitize_textarea_field';
		}
		$default = isset( $d[ $key ] ) ? $d[ $key ] : ( 'notify_email' === $key ? get_option( 'admin_email' ) : '' );
		$wp_customize->add_setting( 'ohc_' . $key, array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
		) );
		$wp_customize->add_control( 'ohc_' . $key, array(
			'label'   => $f[0],
			'section' => 'ohc_clinic',
			'type'    => $f[1],
		) );
	}

	/* ---------- Test Kits ---------- */
	$wp_customize->add_section( 'ohc_kits', array(
		'title'       => __( 'Test Kits', 'optimize-health' ),
		'priority'    => 31,
		'description' => __( 'Stripe payment link, prices and YouTube video for each kit. Leave "Old price" empty to show one price only. Leave video empty to hide the video.', 'optimize-health' ),
	) );

	foreach ( ohc_kits() as $slug => $kit ) {
		$key = str_replace( '-', '_', $slug );
		$kit_fields = array(
			'stripe'    => array( 'Stripe payment link', 'url', 'esc_url_raw' ),
			'price_old' => array( 'Old price (crossed out)', 'text', 'sanitize_text_field' ),
			'price_new' => array( 'Price', 'text', 'sanitize_text_field' ),
			'price_tag' => array( 'Price label (e.g. Launch Special)', 'text', 'sanitize_text_field' ),
			'video'     => array( 'YouTube video ID', 'text', 'sanitize_text_field' ),
		);
		foreach ( $kit_fields as $field => $f ) {
			$id = 'ohc_' . $key . '_' . $field;
			$wp_customize->add_setting( $id, array(
				'default'           => $kit[ $field ],
				'sanitize_callback' => $f[2],
			) );
			$wp_customize->add_control( $id, array(
				'label'   => $kit['name'] . ' – ' . $f[0],
				'section' => 'ohc_kits',
				'type'    => $f[1],
			) );
		}
	}
} );
