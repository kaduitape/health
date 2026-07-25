<?php
/**
 * Automatic table of contents.
 *
 * Parses the rendered content once per request, adds stable id anchors to
 * every H2/H3 and caches the extracted outline so the sticky rail, the inline
 * mobile TOC and the Speakable schema all read from the same source.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Per-request cache of extracted headings, keyed by post ID.
 *
 * @var array<int,array>
 */
$GLOBALS['vitalis_toc_cache'] = array();

/**
 * Add id attributes to headings in post content and record the outline.
 *
 * Runs at priority 12 — after wpautop and shortcode expansion, before any
 * output-buffering plugin.
 *
 * @param string $content Rendered post content.
 * @return string
 */
function vitalis_process_headings( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$post_id = get_the_ID();
	$items   = array();
	$used    = array();

	$content = preg_replace_callback(
		'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
		function ( $matches ) use ( &$items, &$used ) {
			$level = (int) $matches[1];
			$attrs = $matches[2];
			$inner = $matches[3];
			$text  = trim( wp_strip_all_tags( $inner ) );

			if ( '' === $text ) {
				return $matches[0];
			}

			// Reuse an author-supplied id when present, otherwise slugify.
			if ( preg_match( '/id=["\']([^"\']+)["\']/i', $attrs, $id_match ) ) {
				$id = $id_match[1];
			} else {
				$id = sanitize_title( $text );

				// Guarantee uniqueness within the document.
				if ( isset( $used[ $id ] ) ) {
					$used[ $id ]++;
					$id .= '-' . $used[ $id ];
				} else {
					$used[ $id ] = 1;
				}

				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}

			$items[] = array(
				'level' => $level,
				'id'    => $id,
				'text'  => $text,
			);

			return sprintf( '<h%1$d%2$s>%3$s</h%1$d>', $level, $attrs, $inner );
		},
		$content
	);

	$GLOBALS['vitalis_toc_cache'][ $post_id ] = $items;

	return $content;
}
add_filter( 'the_content', 'vitalis_process_headings', 12 );

/**
 * The outline for a post.
 *
 * Templates that render the TOC before the content (the sticky rail) trigger
 * a one-off render here so headings are always available in document order.
 *
 * @param int|null $post_id Post ID.
 * @return array<int,array{level:int,id:string,text:string}>
 */
function vitalis_get_toc( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( isset( $GLOBALS['vitalis_toc_cache'][ $post_id ] ) ) {
		return $GLOBALS['vitalis_toc_cache'][ $post_id ];
	}

	// Prime the cache without echoing anything.
	$post = get_post( $post_id );

	if ( ! $post ) {
		return array();
	}

	$items = array();

	if ( preg_match_all( '/<h([23])[^>]*>(.*?)<\/h\1>/is', apply_filters( 'the_content', $post->post_content ), $matches, PREG_SET_ORDER ) ) {
		$used = array();

		foreach ( $matches as $match ) {
			$text = trim( wp_strip_all_tags( $match[2] ) );

			if ( '' === $text ) {
				continue;
			}

			$id = sanitize_title( $text );

			if ( isset( $used[ $id ] ) ) {
				$used[ $id ]++;
				$id .= '-' . $used[ $id ];
			} else {
				$used[ $id ] = 1;
			}

			$items[] = array(
				'level' => (int) $match[1],
				'id'    => $id,
				'text'  => $text,
			);
		}
	}

	$GLOBALS['vitalis_toc_cache'][ $post_id ] = $items;

	return $items;
}

/**
 * Should this post show a table of contents?
 *
 * Short posts do not benefit from one, and an near-empty TOC looks like a bug.
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function vitalis_has_toc( $post_id = null ) {
	return count( vitalis_get_toc( $post_id ) ) >= 3;
}
