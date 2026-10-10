<?php
/**
 * Theme setup, menus, assets.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 112,
			'width'       => 380,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ohc-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );
	// Version = file modified time, so browsers always get the newest CSS/JS after an update.
	$css_ver = OHC_VERSION . '.' . filemtime( OHC_DIR . '/assets/css/main.css' );
	$js_ver  = OHC_VERSION . '.' . filemtime( OHC_DIR . '/assets/js/main.js' );
	wp_enqueue_style( 'ohc-main', OHC_URI . '/assets/css/main.css', array(), $css_ver );
	wp_enqueue_script( 'ohc-main', OHC_URI . '/assets/js/main.js', array(), $js_ver, true );
} );

/* Mark JS as available (enables scroll animations). If main.js fails to run within 3s, show everything. */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('ohc-js');setTimeout(function(){if(!window.ohcReady){document.documentElement.classList.remove('ohc-js');}},3000);</script>\n";
}, 0 );

/* Preconnect to Google Fonts for faster text rendering. */
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://images.unsplash.com';
	}
	return $urls;
}, 10, 2 );

/* Body class per page type (ohc-page--kit, ohc-page--service …). */
add_filter( 'body_class', function ( $classes ) {
	$type = ohc_page_type( ohc_current_slug() );
	if ( $type ) {
		$classes[] = 'ohc-page--' . $type;
	}
	return $classes;
} );

/* Meta description for the theme pages (skipped if an SEO plugin is active). */
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'All_in_One_SEO_Pack' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	$slug = ohc_current_slug();
	$type = ohc_page_type( $slug );
	$desc = '';
	if ( is_front_page() ) {
		$desc = 'Optimize Health Clinic in Youngstown, OH – hormone replacement, peptide therapy, medical weight loss, aesthetics, hair restoration, advanced diagnostics and at-home testing kits.';
	} elseif ( 'service' === $type ) {
		$s    = ohc_services()[ $slug ];
		$desc = $s['desc'];
	} elseif ( 'kit' === $type ) {
		$k    = ohc_kit( $slug );
		$desc = wp_strip_all_tags( $k['hero_desc'] );
	} elseif ( 'testing' === $type ) {
		$desc = ohc_testing_content()['desc'];
	} elseif ( 'about' === $type ) {
		$desc = ohc_about_content()['hero_desc'];
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 30, '…' ) ) . '">' . "\n";
	}
}, 1 );

/* Header menu: Home, Services (the orange "Order Now" button is added in header.php). */
function ohc_header_menu() {
	$items   = array(
		'home'     => 'Home',
		'services' => 'Services',
	);
	$current = is_front_page() ? 'home' : ohc_current_slug();
	if ( 'service' === ohc_page_type( $current ) || 'kit' === ohc_page_type( $current ) || 'at-home-testing' === $current ) {
		$current = 'services';
	}
	echo '<ul class="ohc-nav__list">';
	foreach ( $items as $slug => $label ) {
		$on = ( $slug === $current );
		echo '<li' . ( $on ? ' class="current-menu-item"' : '' ) . '><a href="' . esc_url( ohc_url( $slug ) ) . '"' . ( $on ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>'; // phpcs:ignore
	}
	echo '</ul>';
}

/* Footer "Our Services" links (label => page slug). Edit here to change them. */
function ohc_footer_menu() {
	$items = array(
		'Primary Care'          => 'services',
		'Weight Management'     => 'weight-loss',
		'Hormone Therapy'       => 'hormone-replacement',
		'Hair Restoration'      => 'hair-restoration',
		'Regenerative Medicine' => 'services',
	);
	echo '<ul class="ohc-footer__links">';
	foreach ( $items as $label => $slug ) {
		echo '<li><a href="' . esc_url( ohc_url( $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
