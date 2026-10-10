<?php
/**
 * Helpers: settings, links, images, icons.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Clinic setting from the Customizer, falling back to content.php defaults. */
function ohc_opt( $key ) {
	$defaults = ohc_clinic_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'ohc_' . $key, $default );
	return ( '' === $value || null === $value ) ? $default : $value;
}

/** URL of a page by slug (falls back to /slug/). */
function ohc_url( $slug ) {
	if ( '' === $slug || 'home' === $slug ) {
		return home_url( '/' );
	}
	if ( 0 === strpos( $slug, 'http' ) || 0 === strpos( $slug, '#' ) ) {
		return $slug;
	}
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Theme image URL. */
function ohc_img( $file ) {
	if ( 0 === strpos( $file, 'http' ) ) {
		return $file;
	}
	return OHC_URI . '/assets/images/' . $file;
}

/** Kit data merged with Customizer overrides. */
function ohc_kit( $slug ) {
	$kits = ohc_kits();
	if ( ! isset( $kits[ $slug ] ) ) {
		return null;
	}
	$kit = $kits[ $slug ];
	$key = str_replace( '-', '_', $slug );
	foreach ( array( 'stripe', 'price_old', 'price_new', 'price_tag', 'video' ) as $field ) {
		$mod = get_theme_mod( 'ohc_' . $key . '_' . $field, null );
		if ( null !== $mod ) {
			$kit[ $field ] = $mod;
		}
	}
	$kit['slug'] = $slug;
	return $kit;
}

/** Which special template a page slug uses. */
function ohc_page_type( $slug ) {
	$map = array(
		'about'              => 'about',
		'services'           => 'services',
		'at-home-testing'    => 'testing',
		'appointment'        => 'appointment',
		'order-confirmation' => 'order',
	);
	if ( isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}
	if ( array_key_exists( $slug, ohc_services() ) ) {
		return 'service';
	}
	if ( array_key_exists( $slug, ohc_kits() ) ) {
		return 'kit';
	}
	return '';
}

/** Current page slug. */
function ohc_current_slug() {
	if ( ! is_page() ) {
		return '';
	}
	$post = get_queried_object();
	return $post ? $post->post_name : '';
}

/** Logo markup. */
function ohc_logo( $class = 'ohc-logo', $file = '' ) {
	if ( has_custom_logo() ) {
		$id  = get_theme_mod( 'custom_logo' );
		$img = wp_get_attachment_image( $id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ), 'class' => $class . '__img' ) );
	} else {
		$src  = $file ? $file : ohc_opt( 'logo' );
		$size = ( 'logo-header.png' === $src ) ? array( 484, 200 ) : array( 563, 240 );
		$img  = '<img class="' . esc_attr( $class ) . '__img" src="' . esc_url( ohc_img( $src ) ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" width="' . (int) $size[0] . '" height="' . (int) $size[1] . '">';
	}
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $img . '</a>';
}

/** Allowed inline HTML for titles from content.php. */
function ohc_kses( $html ) {
	return wp_kses(
		$html,
		array(
			'span'   => array( 'class' => true ),
			'br'     => array(),
			'strong' => array(),
			'em'     => array(),
		)
	);
}

/** Inline SVG icon (24x24, stroke). */
function ohc_icon( $name, $size = 24, $extra_class = '', $draw = false ) {
	$p = array(
		'heart'        => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
		'leaf'         => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
		'bolt'         => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
		'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
		'sparkle'      => '<path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/>',
		'users'        => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'pulse'        => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
		'drop'         => '<path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>',
		'capsule'      => '<path d="M10.5 20.5 3.5 13.5a4.95 4.95 0 1 1 7-7l7 7a4.95 4.95 0 1 1-7 7z"/><path d="m8.5 8.5 7 7"/>',
		'scale'        => '<path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-3 7a3 3 0 0 0 6 0z"/><path d="M19 7l-3 7a3 3 0 0 0 6 0z"/><path d="M8 21h8"/>',
		'star'         => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
		'flask'        => '<path d="M9 3h6"/><path d="M10 3v6.5L4.5 19a1.5 1.5 0 0 0 1.3 2h12.4a1.5 1.5 0 0 0 1.3-2L14 9.5V3"/><path d="M7.5 15h9"/>',
		'brain'        => '<path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24A2.5 2.5 0 0 1 9.5 2Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24A2.5 2.5 0 0 0 14.5 2Z"/>',
		'flame'        => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
		'dumbbell'     => '<path d="m6.5 6.5 11 11"/><path d="m21 21-1-1"/><path d="m3 3 1 1"/><path d="m18 22 4-4"/><path d="m2 6 4-4"/><path d="m3 10 7-7"/><path d="m14 21 7-7"/>',
		'moon'         => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
		'dna'          => '<path d="M2 15c6.667-6 13.333 0 20-6"/><path d="M9 22c1.798-1.998 2.518-3.995 2.807-5.993"/><path d="M15 2c-1.798 1.998-2.518 3.995-2.807 5.993"/><path d="m17 6-2.5-2.5"/><path d="m14 8-1-1"/><path d="m7 18 2.5 2.5"/><path d="m3.5 14.5.5.5"/><path d="m20 9 .5.5"/><path d="m6.5 12.5 1 1"/><path d="m16.5 10.5 1 1"/><path d="m10 16 1.5 1.5"/>',
		'cart'         => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>',
		'box'          => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
		'swab'         => '<path d="M5 19 16 8"/><ellipse cx="18" cy="6" rx="2.2" ry="3.4" transform="rotate(45 18 6)"/><path d="M3 21l2-2"/>',
		'mail'         => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
		'report'       => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
		'doctor'       => '<circle cx="12" cy="7" r="4"/><path d="M5.5 21a6.5 6.5 0 0 1 13 0"/><path d="M12 14v4"/><path d="M10 16h4"/>',
		'search'       => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
		'network'      => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5 6.5 17M12 11.5l5.5 5.5"/>',
		'check-square' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
		'hourglass'    => '<path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.17a2 2 0 0 0-.59-1.42L12 12l-4.41 4.41A2 2 0 0 0 7 17.83V22"/><path d="M7 2v4.17a2 2 0 0 0 .59 1.42L12 12l4.41-4.41A2 2 0 0 0 17 6.17V2"/>',
		'lock'         => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'check'        => '<polyline points="20 6 9 17 4 12"/>',
		'arrow-right'  => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
		'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'map-pin'      => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
		'calendar'     => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
		'clock'        => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'facebook'     => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram'    => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
		'chevron-left' => '<polyline points="15 18 9 12 15 6"/>',
		'chevron-right'=> '<polyline points="9 18 15 12 9 6"/>',
		'menu'         => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
		'close'        => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'info'         => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
		'alert'        => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
	);

	if ( 'play' === $name ) {
		return '<svg class="ohc-icon ' . esc_attr( $extra_class ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>';
	}
	if ( ! isset( $p[ $name ] ) ) {
		$name = 'check';
	}
	if ( $draw ) {
		// pathLength="1" lets CSS "draw" each line of the icon.
		$p[ $name ] = preg_replace( '/<(path|circle|rect|line|polyline|polygon|ellipse)\b/', '<$1 pathLength="1"', $p[ $name ] );
	}
	return '<svg class="ohc-icon ' . esc_attr( $extra_class ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/** Price block used on kit pages, cards and the sticky bar. */
function ohc_price_html( $kit, $show_tag = true ) {
	$out = '<div class="ohc-price">';
	if ( ! empty( $kit['price_old'] ) ) {
		$out .= '<span class="ohc-price__old">' . esc_html( $kit['price_old'] ) . '</span>';
	}
	$out .= '<span class="ohc-price__new">' . esc_html( $kit['price_new'] ) . '</span>';
	if ( $show_tag && ! empty( $kit['price_tag'] ) ) {
		$out .= '<span class="ohc-price__tag">' . esc_html( $kit['price_tag'] ) . '</span>';
	}
	return $out . '</div>';
}

/** YouTube video placeholder (iframe is only loaded on click). */
function ohc_video( $video_id, $label = 'Why It Matters' ) {
	if ( empty( $video_id ) ) {
		return '';
	}
	$id = preg_replace( '/[^A-Za-z0-9_-]/', '', $video_id );
	ob_start();
	?>
	<div class="ohc-video" data-video-id="<?php echo esc_attr( $id ); ?>">
		<img class="ohc-video__thumb" src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg' ); ?>" alt="" loading="lazy">
		<button class="ohc-video__play" type="button" aria-label="<?php echo esc_attr( 'Play video: ' . $label ); ?>">
			<span class="ohc-video__btn"><?php echo ohc_icon( 'play', 30 ); // phpcs:ignore ?></span>
			<span class="ohc-video__label"><?php echo esc_html( $label ); ?></span>
		</button>
	</div>
	<?php
	return ob_get_clean();
}

/** Turn YouTube links / IDs (one per line or comma separated) into a list of video IDs. */
function ohc_youtube_ids( $raw ) {
	$ids = array();
	foreach ( preg_split( '/[\s,]+/', (string) $raw ) as $part ) {
		$part = trim( $part );
		if ( '' === $part ) {
			continue;
		}
		if ( preg_match( '~(?:v=|youtu\.be/|/shorts/|/embed/|/live/)([A-Za-z0-9_-]{11})~', $part, $m ) ) {
			$ids[] = $m[1];
		} elseif ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $part ) ) {
			$ids[] = $part;
		}
	}
	return array_values( array_unique( $ids ) );
}

/** Unsplash photo URL (free licence, fast global CDN). */
function ohc_us( $id ) {
	return 'https://images.unsplash.com/photo-' . $id;
}

/**
 * Responsive, fast-loading <img>.
 * Unsplash photos get a srcset (600/900/1200/1600 px, WebP/AVIF automatically) so phones
 * download small files. If a photo ever fails, the browser swaps to $fallback.
 */
function ohc_pic( $url, $alt = '', $args = array() ) {
	$a = wp_parse_args( $args, array(
		'class'    => '',
		'sizes'    => '(max-width: 1024px) 92vw, 560px',
		'ratio'    => 0.75, // height / width
		'eager'    => false,
		'fallback' => '',
	) );
	$attrs = array();
	if ( false !== strpos( $url, 'images.unsplash.com' ) ) {
		$base   = strtok( $url, '?' );
		$build  = function ( $w ) use ( $base, $a ) {
			return $base . '?auto=format&fit=crop&q=72&w=' . $w . '&h=' . (int) round( $w * $a['ratio'] );
		};
		$src    = $build( 1200 );
		$srcset = array();
		foreach ( array( 600, 900, 1200, 1600 ) as $w ) {
			$srcset[] = $build( $w ) . ' ' . $w . 'w';
		}
		$attrs['srcset'] = implode( ', ', $srcset );
		$attrs['sizes']  = $a['sizes'];
	} else {
		$src = $url;
	}
	$attrs['width']    = 1200;
	$attrs['height']   = (int) round( 1200 * $a['ratio'] );
	$attrs['decoding'] = 'async';
	if ( $a['eager'] ) {
		$attrs['fetchpriority'] = 'high';
	} else {
		$attrs['loading'] = 'lazy';
	}
	$html = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '"';
	if ( $a['class'] ) {
		$html .= ' class="' . esc_attr( $a['class'] ) . '"';
	}
	foreach ( $attrs as $k => $v ) {
		$html .= ' ' . $k . '="' . esc_attr( $v ) . '"';
	}
	if ( $a['fallback'] ) {
		$html .= ' onerror="this.onerror=null;this.removeAttribute(\'srcset\');this.src=\'' . esc_js( esc_url( $a['fallback'] ) ) . '\';"';
	}
	return $html . '>';
}
