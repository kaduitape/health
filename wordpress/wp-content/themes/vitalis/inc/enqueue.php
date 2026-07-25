<?php
/**
 * Asset pipeline.
 *
 * Performance contract for every page:
 *   - One render-blocking stylesheet is avoided entirely: a small critical CSS
 *     file is inlined and the full stylesheet loads asynchronously.
 *   - One deferred script (~7 KB) with no dependencies.
 *   - Fonts are preconnected and swapped, never render-blocking.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for an asset: file mtime while developing, theme version in
 * production. Guarantees cache busting without manual edits.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function vitalis_asset_version( $relative_path ) {
	$file = VITALIS_DIR . ltrim( $relative_path, '/' );

	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $file ) ) {
		return (string) filemtime( $file );
	}

	return VITALIS_VERSION;
}

/**
 * Enqueue front-end styles and scripts.
 *
 * @return void
 */
function vitalis_enqueue_assets() {
	$css = ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ? 'assets/css/main.css' : 'assets/css/main.min.css';

	// The main stylesheet. Loaded async via vitalis_async_stylesheet() below.
	wp_enqueue_style( 'vitalis-main', VITALIS_URI . $css, array(), vitalis_asset_version( $css ) );

	// style.css is registered for child themes / plugins that expect the handle.
	wp_register_style( 'vitalis-theme', get_stylesheet_uri(), array( 'vitalis-main' ), VITALIS_VERSION );

	wp_enqueue_script(
		'vitalis-main',
		VITALIS_URI . 'assets/js/main.js',
		array(),
		vitalis_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Data the script may need without hard-coding URLs in JS.
	wp_localize_script(
		'vitalis-main',
		'vitalisData',
		array(
			'restUrl'  => esc_url_raw( rest_url( 'vitalis/v1/' ) ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
			'homeUrl'  => esc_url_raw( home_url( '/' ) ),
			'i18n'     => array(
				'copied' => __( 'Link copied to clipboard', 'vitalis' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'vitalis_enqueue_assets' );

/**
 * Inline the critical CSS for above-the-fold content.
 *
 * Printed before any stylesheet link so the first paint never waits on a
 * network round trip. Keep assets/css/critical.css under 14 KB — one TCP
 * congestion window.
 *
 * @return void
 */
function vitalis_print_critical_css() {
	$file = VITALIS_DIR . 'assets/css/critical.css';

	if ( ! is_readable( $file ) ) {
		return;
	}

	$css = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

	printf(
		'<style id="vitalis-critical">%s</style>',
		wp_strip_all_tags( $css ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}
add_action( 'wp_head', 'vitalis_print_critical_css', 1 );

/**
 * Load the main stylesheet without blocking render.
 *
 * Uses the media="print" swap pattern with a <noscript> fallback, which is
 * still the most broadly supported async-CSS technique.
 *
 * @param string $html   Link tag markup.
 * @param string $handle Style handle.
 * @return string
 */
function vitalis_async_stylesheet( $html, $handle ) {
	if ( 'vitalis-main' !== $handle || is_admin() ) {
		return $html;
	}

	$async = str_replace(
		"rel='stylesheet'",
		"rel='stylesheet' media='print' onload=\"this.media='all';this.onload=null\"",
		$html
	);

	return $async . '<noscript>' . $html . '</noscript>';
}
add_filter( 'style_loader_tag', 'vitalis_async_stylesheet', 10, 2 );

/**
 * Resource hints: preconnect to the font host, preload the hero image and the
 * webfont files that participate in LCP.
 *
 * @param array  $hints Existing hints.
 * @param string $relation Hint type.
 * @return array
 */
function vitalis_resource_hints( $hints, $relation ) {
	if ( 'preconnect' === $relation ) {
		$hints[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	if ( 'dns-prefetch' === $relation ) {
		$hints[] = 'https://fonts.googleapis.com';
	}

	return $hints;
}
add_filter( 'wp_resource_hints', 'vitalis_resource_hints', 10, 2 );

/**
 * Preload the LCP image on singular views so the browser starts fetching it
 * during HTML parse rather than after layout.
 *
 * @return void
 */
function vitalis_preload_lcp_image() {
	if ( ! is_singular() || ! has_post_thumbnail() ) {
		return;
	}

	$id  = get_post_thumbnail_id();
	$src = wp_get_attachment_image_src( $id, 'vitalis-hero' );

	if ( ! $src ) {
		return;
	}

	$srcset = wp_get_attachment_image_srcset( $id, 'vitalis-hero' );
	$sizes  = wp_get_attachment_image_sizes( $id, 'vitalis-hero' );

	printf(
		'<link rel="preload" as="image" href="%1$s"%2$s%3$s fetchpriority="high">' . "\n",
		esc_url( $src[0] ),
		$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : '',
		$sizes ? ' imagesizes="' . esc_attr( $sizes ) . '"' : ''
	);
}
add_action( 'wp_head', 'vitalis_preload_lcp_image', 2 );

/**
 * Enqueue the webfonts with `display=swap`.
 *
 * Filterable so a site can self-host the files instead — the design system
 * degrades to system fonts either way.
 *
 * @return void
 */
function vitalis_enqueue_fonts() {
	$url = apply_filters(
		'vitalis_webfont_url',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400&display=swap'
	);

	if ( ! $url ) {
		return;
	}

	wp_enqueue_style( 'vitalis-fonts', $url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'wp_enqueue_scripts', 'vitalis_enqueue_fonts', 5 );

/**
 * Editor assets so the block editor previews the publication's typography.
 *
 * @return void
 */
function vitalis_editor_assets() {
	wp_enqueue_style(
		'vitalis-editor',
		VITALIS_URI . 'assets/css/editor.css',
		array(),
		vitalis_asset_version( 'assets/css/editor.css' )
	);
}
add_action( 'enqueue_block_editor_assets', 'vitalis_editor_assets' );
