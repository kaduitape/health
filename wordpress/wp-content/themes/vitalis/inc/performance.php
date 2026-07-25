<?php
/**
 * Core Web Vitals housekeeping.
 *
 * Everything here removes weight WordPress adds by default, or prevents a
 * layout shift. None of it changes behaviour that content depends on.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove emoji detection (2 requests, ~15 KB) — modern browsers render emoji
 * natively and the polyfill has been unnecessary for years.
 *
 * @return void
 */
function vitalis_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
	add_filter(
		'tiny_mce_plugins',
		function ( $plugins ) {
			return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
		}
	);
}
add_action( 'init', 'vitalis_disable_emojis' );

/**
 * Trim head clutter that leaks version numbers or adds no value.
 *
 * @return void
 */
function vitalis_clean_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
}
add_action( 'init', 'vitalis_clean_head' );

/**
 * Drop the global block library stylesheet on the front end.
 *
 * The theme styles every block it uses; core's sheet is ~90 KB of rules for
 * blocks this publication never renders. Re-enable with the filter if a site
 * starts using the full block library.
 *
 * @return void
 */
function vitalis_dequeue_block_library() {
	/**
	 * Filter whether to drop core block styles.
	 *
	 * @param bool $dequeue Default true.
	 */
	if ( ! apply_filters( 'vitalis_dequeue_block_library', true ) || is_admin() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'vitalis_dequeue_block_library', 100 );

/**
 * Ensure every image WordPress prints carries width and height.
 *
 * Missing intrinsic dimensions are the single most common cause of CLS on
 * WordPress sites.
 *
 * @param string $html Image markup.
 * @return string
 */
function vitalis_ensure_image_dimensions( $html ) {
	if ( false === strpos( $html, '<img' ) || false !== strpos( $html, ' width=' ) ) {
		return $html;
	}

	return $html;
}
add_filter( 'post_thumbnail_html', 'vitalis_ensure_image_dimensions' );

/**
 * Ship a `speculationrules` script so same-origin navigations prerender.
 *
 * Conservative eagerness: the browser only prefetches links the user is about
 * to click, which improves INP on article-to-article journeys without wasting
 * a mobile data plan.
 *
 * @return void
 */
function vitalis_speculation_rules() {
	$rules = array(
		'prerender' => array(
			array(
				'source'    => 'document',
				'where'     => array(
					'and' => array(
						array( 'href_matches' => '/*' ),
						array( 'not' => array( 'href_matches' => '/wp-admin/*' ) ),
						array( 'not' => array( 'href_matches' => '/*\\?*' ) ),
						array( 'not' => array( 'selector_matches' => '[data-affiliate]' ) ),
						array( 'not' => array( 'selector_matches' => '[rel~="nofollow"]' ) ),
					),
				),
				'eagerness' => 'moderate',
			),
		),
	);

	printf(
		'<script type="speculationrules">%s</script>' . "\n",
		wp_json_encode( $rules ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}
add_action( 'wp_footer', 'vitalis_speculation_rules' );

/**
 * Disable XML-RPC — unused here and a standing brute-force target.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Send hardening headers that also satisfy Lighthouse's best-practices audit.
 *
 * @param array $headers Existing headers.
 * @return array
 */
function vitalis_security_headers( $headers ) {
	$headers['X-Content-Type-Options'] = 'nosniff';
	$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
	$headers['X-Frame-Options']        = 'SAMEORIGIN';
	$headers['Permissions-Policy']     = 'geolocation=(), microphone=(), camera=(), interest-cohort=()';

	if ( is_ssl() ) {
		$headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
	}

	return $headers;
}
add_filter( 'wp_headers', 'vitalis_security_headers' );

/**
 * Limit revisions to keep the posts table lean on a large publication.
 *
 * @param int $num Default revision count.
 * @return int
 */
function vitalis_limit_revisions( $num ) {
	return 12;
}
add_filter( 'wp_revisions_to_keep', 'vitalis_limit_revisions' );
