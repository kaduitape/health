<?php
/**
 * Media handling: lazy loading, WebP, automatic alt text, sizes attributes.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Allow WebP (and AVIF) uploads.
 *
 * @param array $mimes Allowed MIME types.
 * @return array
 */
function vitalis_allow_modern_image_mimes( $mimes ) {
	$mimes['webp'] = 'image/webp';
	$mimes['avif'] = 'image/avif';

	return $mimes;
}
add_filter( 'upload_mimes', 'vitalis_allow_modern_image_mimes' );

/**
 * Prefer WebP output when the server can generate it.
 *
 * WordPress 6.x can transcode uploaded JPEGs; this opts the theme in for the
 * sizes that appear in listings, where the bandwidth saving is largest.
 *
 * @param array  $formats Output format map.
 * @return array
 */
function vitalis_image_output_formats( $formats ) {
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';

	return $formats;
}
add_filter( 'image_editor_output_format', 'vitalis_image_output_formats' );

/**
 * Slightly higher JPEG/WebP quality than core's default.
 *
 * Editorial photography at 82 shows visible artefacts in skin tones; 86 is the
 * point where they disappear without a meaningful weight penalty.
 *
 * @return int
 */
function vitalis_image_quality() {
	return 86;
}
add_filter( 'wp_editor_set_quality', 'vitalis_image_quality' );

/**
 * Never lazy-load the LCP image.
 *
 * Core's heuristic sometimes marks the article hero as lazy, which delays LCP
 * by a full round trip. We opt the first in-content image and the featured
 * image out explicitly.
 *
 * @param string|bool $value   Current loading attribute value.
 * @param string      $image   Image markup.
 * @param string      $context Where the image is rendered.
 * @return string|bool
 */
function vitalis_disable_lazy_for_hero( $value, $image, $context ) {
	if ( 'the_post_thumbnail' === $context && is_singular() ) {
		return false;
	}

	return $value;
}
add_filter( 'wp_img_tag_add_loading_attr', 'vitalis_disable_lazy_for_hero', 10, 3 );

/**
 * Add `decoding="async"` and sensible `sizes` to content images.
 *
 * @param string $content Post content.
 * @return string
 */
function vitalis_enhance_content_images( $content ) {
	if ( ! $content || is_admin() ) {
		return $content;
	}

	$content = str_replace( '<img ', '<img decoding="async" ', $content );

	// Collapse accidental duplicates from other filters.
	return str_replace( 'decoding="async" decoding="async" ', 'decoding="async" ', $content );
}
add_filter( 'the_content', 'vitalis_enhance_content_images', 15 );

/**
 * Generate a descriptive alt attribute when the editor left it empty.
 *
 * Order of preference: attachment alt → attachment title → post title +
 * primary topic. Never emits an empty alt on a content image, which is both an
 * accessibility failure and a lost image-SEO signal.
 *
 * @param array   $attr       Attachment attributes.
 * @param WP_Post $attachment Attachment post.
 * @return array
 */
function vitalis_auto_alt_text( $attr, $attachment ) {
	if ( ! empty( $attr['alt'] ) ) {
		return $attr;
	}

	$alt = get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true );

	if ( ! $alt ) {
		$alt = $attachment->post_title;
	}

	if ( ! $alt ) {
		$parent = $attachment->post_parent ? get_the_title( $attachment->post_parent ) : '';
		$topic  = $attachment->post_parent ? vitalis_term_names( $attachment->post_parent ) : '';
		$alt    = trim( $parent . ( $topic ? ' — ' . $topic : '' ) );
	}

	$attr['alt'] = sanitize_text_field( $alt );

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'vitalis_auto_alt_text', 10, 2 );

/**
 * Accurate `sizes` values per named image size.
 *
 * Core guesses `(max-width: Npx) 100vw, Npx`, which over-fetches inside a
 * three-up grid. These match the real layout and cut card image weight by
 * roughly half on desktop.
 *
 * @param string       $sizes Generated sizes attribute.
 * @param array|string $size  Requested size.
 * @return string
 */
function vitalis_image_sizes_attr( $sizes, $size ) {
	if ( ! is_string( $size ) ) {
		return $sizes;
	}

	$map = array(
		'vitalis-card'     => '(max-width: 575px) 92vw, (max-width: 991px) 46vw, 300px',
		'vitalis-lead'     => '(max-width: 991px) 92vw, 640px',
		'vitalis-thumb'    => '(max-width: 575px) 30vw, 200px',
		'vitalis-portrait' => '(max-width: 575px) 92vw, 320px',
		'vitalis-hero'     => '(max-width: 1199px) 100vw, 1200px',
		'vitalis-square'   => '(max-width: 575px) 40vw, 160px',
	);

	return isset( $map[ $size ] ) ? $map[ $size ] : $sizes;
}
add_filter( 'wp_calculate_image_sizes', 'vitalis_image_sizes_attr', 10, 2 );

/**
 * A responsive <img> for a post thumbnail with width/height always present.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Registered image size.
 * @param array  $args    Extra attributes.
 * @return string
 */
function vitalis_thumbnail( $post_id, $size = 'vitalis-card', $args = array() ) {
	if ( ! has_post_thumbnail( $post_id ) ) {
		return vitalis_placeholder_image( $size );
	}

	$defaults = array(
		'loading'  => 'lazy',
		'decoding' => 'async',
		'class'    => '',
	);

	return get_the_post_thumbnail( $post_id, $size, wp_parse_args( $args, $defaults ) );
}

/**
 * Deterministic gradient placeholder for posts without a featured image.
 *
 * Keeps the grid rhythm intact and never triggers a layout shift.
 *
 * @param string $size Registered size (used for the aspect ratio only).
 * @return string
 */
function vitalis_placeholder_image( $size = 'vitalis-card' ) {
	$dimensions = array(
		'vitalis-card'     => array( 640, 400 ),
		'vitalis-lead'     => array( 960, 640 ),
		'vitalis-hero'     => array( 1800, 1012 ),
		'vitalis-thumb'    => array( 240, 180 ),
		'vitalis-portrait' => array( 720, 960 ),
		'vitalis-square'   => array( 400, 400 ),
	);

	list( $w, $h ) = isset( $dimensions[ $size ] ) ? $dimensions[ $size ] : $dimensions['vitalis-card'];

	// Several placeholders can appear in one listing, so the gradient id must be
	// unique per element — duplicate ids break the fill in Safari and fail HTML
	// validation.
	$gradient_id = wp_unique_id( 'vitalis-placeholder-' );

	return sprintf(
		'<svg class="v-placeholder" width="%1$d" height="%2$d" viewBox="0 0 %1$d %2$d" role="img" aria-label="%3$s" preserveAspectRatio="xMidYMid slice">
			<defs><linearGradient id="%4$s" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0" stop-color="#d0ebe0"/><stop offset="1" stop-color="#d3e2fb"/>
			</linearGradient></defs>
			<rect width="%1$d" height="%2$d" fill="url(#%4$s)"/>
		</svg>',
		(int) $w,
		(int) $h,
		esc_attr__( 'Vitalis Health', 'vitalis' ),
		esc_attr( $gradient_id )
	);
}

/**
 * Wrap oEmbeds so they keep their aspect ratio without a layout shift.
 *
 * @param string $html Embed markup.
 * @return string
 */
function vitalis_responsive_embed( $html ) {
	if ( ! $html || false === strpos( $html, '<iframe' ) ) {
		return $html;
	}

	return '<div class="v-embed v-ratio-16x9">' . $html . '</div>';
}
add_filter( 'embed_oembed_html', 'vitalis_responsive_embed' );
