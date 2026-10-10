<?php
/**
 * Optimize Health Clinic theme bootstrap.
 *
 * File map:
 *   inc/content.php     – all page text, images, prices and links (edit content here)
 *   inc/helpers.php     – small helpers (icons, settings, links)
 *   inc/setup.php       – theme supports, menus, scripts and styles
 *   inc/customizer.php  – Appearance → Customize → "Clinic Settings" / "Test Kits"
 *   inc/pages.php       – creates all pages on theme activation
 *   inc/forms.php       – appointment + order-confirmation forms (saved in admin + emailed)
 *   inc/redirects.php   – 301 redirects from the old site's URLs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OHC_VERSION', '1.0.16' );
define( 'OHC_DIR', get_template_directory() );
define( 'OHC_URI', get_template_directory_uri() );

require_once OHC_DIR . '/inc/content.php';
require_once OHC_DIR . '/inc/helpers.php';
require_once OHC_DIR . '/inc/setup.php';
require_once OHC_DIR . '/inc/customizer.php';
require_once OHC_DIR . '/inc/pages.php';
require_once OHC_DIR . '/inc/forms.php';
require_once OHC_DIR . '/inc/redirects.php';
