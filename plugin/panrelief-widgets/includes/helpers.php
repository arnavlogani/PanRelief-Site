<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build href/target/rel attributes from an Elementor URL control value.
 */
function prx_link_attrs( $link, $fallback = '#' ) {
	$url = ( is_array( $link ) && ! empty( $link['url'] ) ) ? $link['url'] : $fallback;
	if ( is_string( $url ) && '' !== $url && '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		$url = home_url( $url ); // site-relative links keep working in sub-folder installs
	}
	$out = ' href="' . esc_url( $url ) . '"';
	if ( is_array( $link ) ) {
		if ( ! empty( $link['is_external'] ) ) {
			$out .= ' target="_blank"';
		}
		$rel = array();
		if ( ! empty( $link['nofollow'] ) ) {
			$rel[] = 'nofollow';
		}
		if ( ! empty( $link['is_external'] ) ) {
			$rel[] = 'noopener';
		}
		if ( $rel ) {
			$out .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
		}
		if ( ! empty( $link['custom_attributes'] ) ) {
			foreach ( explode( ',', $link['custom_attributes'] ) as $pair ) {
				$kv = array_map( 'trim', explode( '|', $pair, 2 ) );
				if ( ! empty( $kv[0] ) && preg_match( '/^[a-z][a-z0-9_\-]*$/i', $kv[0] ) && 'href' !== strtolower( $kv[0] ) ) {
					$out .= ' ' . $kv[0] . '="' . esc_attr( isset( $kv[1] ) ? $kv[1] : '' ) . '"';
				}
			}
		}
	}
	return $out;
}

/**
 * Image URL from a MEDIA control value.
 */
function prx_media_url( $media, $fallback = '' ) {
	if ( is_array( $media ) && ! empty( $media['url'] ) ) {
		return $media['url'];
	}
	return $fallback;
}

/**
 * Render the logo (image or text fallback).
 */
function prx_logo( $media, $text, $link, $class ) {
	$url = prx_site_logo( prx_media_url( $media ) );
	echo '<a class="' . esc_attr( $class ) . '"' . prx_link_attrs( $link, home_url( '/' ) ) . ' aria-label="' . esc_attr( $text ) . '">'; // phpcs:ignore
	if ( $url ) {
		echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $text ) . '">';
	} else {
		echo '<span class="prx-logo-txt">' . prx_svg( 'wheat' ) . esc_html( $text ) . '</span>'; // phpcs:ignore
	}
	echo '</a>';
}

/**
 * Social icons.
 */
function prx_socials( $items ) {
	if ( empty( $items ) ) {
		return;
	}
	echo '<div class="prx-socials">';
	foreach ( $items as $item ) {
		$net  = isset( $item['network'] ) ? $item['network'] : 'facebook';
		$href = trim( (string) ( $item['link']['url'] ?? '' ) );
		// Placeholders: use the real phone / LinkedIn from Settings > PanRelief, otherwise hide the icon.
		if ( 'phone' === $net && ( '' === $href || preg_match( '/^tel:\+?1?0{7,}$/', preg_replace( '/[^0-9tel:+]/', '', $href ) ) ) ) {
			$ph = preg_replace( '/[^0-9+]/', '', (string) prx_opt( 'phone' ) );
			if ( '' === $ph ) {
				continue;
			}
			$item['link'] = array( 'url' => 'tel:' . $ph );
		} elseif ( 'email' !== $net && 'phone' !== $net && ( '' === $href || '#' === $href ) ) {
			$alt = (string) prx_opt( $net );
			if ( '' === $alt ) {
				continue;
			}
			$item['link'] = array( 'url' => $alt, 'is_external' => true );
		}
		$lbl = isset( $item['label'] ) && '' !== $item['label'] ? $item['label'] : ucfirst( $net );
		echo '<a' . prx_link_attrs( $item['link'] ) . ' aria-label="' . esc_attr( $lbl ) . '">' . prx_svg( 'soc_' . $net ) . '</a>'; // phpcs:ignore
	}
	echo '</div>';
}

/**
 * Search form.
 */
function prx_search_form( $placeholder, $class = '' ) {
	$id = 'prxs-' . wp_rand( 1000, 99999 );
	echo '<form class="prx-search ' . esc_attr( $class ) . '" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '">';
	echo '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Search', 'panrelief-widgets' ) . '</label>';
	echo '<input id="' . esc_attr( $id ) . '" type="search" name="s" placeholder="' . esc_attr( $placeholder ) . '" autocomplete="off">';
	echo '<button type="submit" aria-label="' . esc_attr__( 'Search', 'panrelief-widgets' ) . '">' . prx_svg( 'search' ) . '</button>'; // phpcs:ignore
	echo '</form>';
}

/**
 * Allow simple inline formatting in short texts (bold, em, span, br, a).
 */
function prx_inline( $text ) {
	return wp_kses( $text, array(
		'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(), 'br' => array(),
		'span'   => array( 'class' => true, 'style' => true ),
		'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
	) );
}

/**
 * Inline animated petals background (crisp vector).
 */
function prx_petals_svg() {
	static $svg = null;
	if ( null === $svg ) {
		$svg = (string) @file_get_contents( PRX_DIR . 'assets/img/petals.svg' ); // phpcs:ignore
	}
	return $svg;
}

function prx_icon_choices() {
	return array(
		'none'   => 'None',
		'hand'   => 'Heart in hand',
		'search' => 'Search',
		'plus'   => 'Plus',
		'arrow'  => 'Arrow',
		'heart'  => 'Heart',
		'pin'    => 'Map pin',
		'map'    => 'Map',
		'people' => 'People',
	);
}

/**
 * The PanRelief video, sized for the web. Used when a widget is left on the default
 * video (empty, or the original 39 MB "panrelief_best_of" master), so the light files
 * ship with the plugin and need no Media Library setup.
 *
 * @param string $url The URL set in the widget ('' = default).
 * @return array{land:string,port:string,poster:string}|null Null when a different video was chosen.
 */
function prx_web_video( $url ) {
	$url = trim( (string) $url );
	if ( '' !== $url && false === strpos( basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ), 'panrelief_best_of' ) ) {
		return null;
	}
	return array(
		'land'   => PRX_URL . 'assets/video/hero-720.mp4',
		'port'   => PRX_URL . 'assets/video/hero-portrait.mp4',
		'poster' => PRX_URL . 'assets/video/hero-poster.jpg',
	);
}

/**
 * Hero video: always load it from THIS site. Links to another install (e.g. the old /panrelief/ copy)
 * hang or fail, so they are mapped to the same file in this site's Media Library / uploads folder.
 */
function prx_local_video( $url ) {
	$name = 'panrelief_best_of_1080p.mp4';
	$url  = trim( (string) $url );
	if ( '' !== $url ) {
		$host = wp_parse_url( $url, PHP_URL_HOST );
		$base = wp_parse_url( home_url( '/' ) );
		$same = ! $host || ( $host === ( $base['host'] ?? '' ) && 0 === strpos( (string) wp_parse_url( $url, PHP_URL_PATH ), rtrim( (string) ( $base['path'] ?? '/' ), '/' ) . '/' ) );
		$old_copy = $host && false !== strpos( $host, 'demo-ontech.cc' );
		if ( $same || ( $host && $host !== ( $base['host'] ?? '' ) && ! $old_copy ) ) {
			return $url; // own file, or a real CDN / other domain: keep it.
		}
		$name = basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	}
	$key   = 'prx_vid_' . md5( $name );
	$found = get_transient( $key );
	if ( false === $found ) {
		global $wpdb;
		$found = '';
		$stem  = preg_replace( '/\.[a-z0-9]+$/i', '', $name );
		$id    = $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type='attachment' AND post_mime_type LIKE 'video/%%' AND guid LIKE %s ORDER BY ID DESC LIMIT 1", '%' . $wpdb->esc_like( $stem ) . '%' ) ); // phpcs:ignore
		if ( ! $id ) { // any PanRelief video in the Media Library
			$id = $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type='attachment' AND post_mime_type LIKE 'video/%' AND ( guid LIKE '%panrelief%' OR post_title LIKE '%panrelief%' ) ORDER BY ID DESC LIMIT 1" ); // phpcs:ignore
		}
		if ( $id ) {
			$found = (string) wp_get_attachment_url( $id );
		}
		if ( '' === $found && '' !== $url ) {
			$up    = wp_upload_dir( null, false );
			$path  = (string) wp_parse_url( $url, PHP_URL_PATH );
			$rel   = strstr( $path, '/uploads/' );
			$found = ( $rel && file_exists( $up['basedir'] . substr( $rel, 8 ) ) ) ? $up['baseurl'] . substr( $rel, 8 ) : '';
		}
		set_transient( $key, $found, '' === $found ? 10 * MINUTE_IN_SECONDS : DAY_IN_SECONDS );
	}
	return $found;
}

/**
 * Logo: never load it from another website. A logo that points at a different domain
 * (e.g. the old demo-ontech.cc copy) is replaced by the copy saved in this site's Media Library.
 */
function prx_site_logo( $url ) {
	$url = (string) $url;
	if ( '' === $url ) {
		return $url;
	}
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! $host || $host === wp_parse_url( home_url(), PHP_URL_HOST ) || false === strpos( $url, 'demo-ontech.cc' ) ) {
		return $url;
	}
	$id = (int) get_option( 'prx_logo_id' );
	if ( $id && wp_get_attachment_url( $id ) ) {
		return wp_get_attachment_url( $id );
	}
	return ''; // falls back to the text logo until the local copy exists
}

/**
 * Copy the PanRelief logo into this site's Media Library once (admin only).
 */
function prx_import_logo() {
	if ( (int) get_option( 'prx_logo_id' ) && wp_get_attachment_url( (int) get_option( 'prx_logo_id' ) ) ) {
		return;
	}
	if ( get_transient( 'prx_logo_try' ) ) {
		return;
	}
	set_transient( 'prx_logo_try', 1, HOUR_IN_SECONDS );
	$bundled = PRX_DIR . 'assets/img/logo.png';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	if ( file_exists( $bundled ) ) {
		$tmp = wp_tempnam( 'panrelief-logo.png' );
		copy( $bundled, $tmp );
	} else {
		$tmp = download_url( 'https://demo-ontech.cc/panrelief/wp-content/uploads/2026/11/logo.png', 30 );
	}
	if ( is_wp_error( $tmp ) || ! $tmp ) {
		return;
	}
	$id = media_handle_sideload( array( 'name' => 'panrelief-logo.png', 'tmp_name' => $tmp ), 0, 'PanRelief logo' );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', 'PanRelief' );
	update_option( 'prx_logo_id', (int) $id );
}
add_action( 'admin_init', 'prx_import_logo' );

/**
 * Alt text for an image: the Media Library description if there is one, else a sensible default.
 */
function prx_alt( $media, $default = 'PanRelief volunteers at a community food drive' ) {
	$id  = is_array( $media ) && ! empty( $media['id'] ) ? (int) $media['id'] : 0;
	$alt = $id ? trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) : '';
	if ( '' === $alt && is_array( $media ) && ! empty( $media['alt'] ) ) {
		$alt = (string) $media['alt'];
	}
	return '' !== $alt ? $alt : $default;
}

/** An icon for a button that has none, picked from where it links. */
function prx_auto_icon( $url ) {
	$u = strtolower( (string) $url );
	if ( false !== strpos( $u, 'volunteer' ) ) {
		return 'people';
	}
	if ( false !== strpos( $u, 'gap-map' ) ) {
		return 'map';
	}
	if ( false !== strpos( $u, 'donate' ) ) {
		return 'hand';
	}
	return '';
}
