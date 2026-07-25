<?php
/**
 * Vitalis Health — theme bootstrap.
 *
 * Loads the theme's modules in dependency order. Every module is a plain
 * namespace-free file that hooks itself into WordPress; nothing here executes
 * work directly, which keeps the boot path cheap on every request.
 *
 * @package Vitalis
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme constants.
 *
 * VITALIS_VERSION is used for asset cache-busting. Bump it on every release;
 * in development the file modification time is used instead (see enqueue.php).
 */
define( 'VITALIS_VERSION', '1.0.0' );
define( 'VITALIS_DIR', trailingslashit( get_template_directory() ) );
define( 'VITALIS_URI', trailingslashit( get_template_directory_uri() ) );

/**
 * Module map. Order matters: setup registers the post types and taxonomies
 * that the SEO and schema modules query.
 */
$vitalis_modules = array(
	'inc/setup.php',            // Theme supports, menus, image sizes, sidebars.
	'inc/enqueue.php',          // Styles, scripts, preloads, critical CSS.
	'inc/post-types.php',       // Reviews CPT + editorial taxonomies.
	'inc/navigation.php',       // Mega-menu structure built from topics.
	'inc/template-tags.php',    // Reusable output helpers used by templates.
	'inc/breadcrumbs.php',      // Accessible breadcrumb trail.
	'inc/toc.php',              // Heading anchors + automatic table of contents.
	'inc/media.php',            // Lazy loading, WebP, automatic alt text, sizes.
	'inc/eeat.php',             // Author credentials, medical review, citations.
	'inc/related.php',          // Topic-cluster related-article engine.
	'inc/seo.php',              // Titles, meta, canonical, OpenGraph, Twitter.
	'inc/schema.php',           // JSON-LD graph builder.
	'inc/customizer.php',       // Brand + disclosure options.
	'inc/performance.php',      // Core Web Vitals housekeeping.
);

foreach ( $vitalis_modules as $vitalis_module ) {
	$vitalis_path = VITALIS_DIR . $vitalis_module;

	if ( is_readable( $vitalis_path ) ) {
		require_once $vitalis_path;
	}
}

unset( $vitalis_modules, $vitalis_module, $vitalis_path );
