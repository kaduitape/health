<?php
/**
 * Template tags — small output helpers shared by every template part.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Estimated reading time in whole minutes.
 *
 * Uses 225 wpm (the median adult silent reading speed for expository prose)
 * and adds 12 seconds per image, which is what makes the estimate feel honest
 * on image-heavy reviews.
 *
 * @param int|null $post_id Post ID.
 * @return int Minutes, minimum 1.
 */
function vitalis_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
	$images  = substr_count( $content, '<img' ) + substr_count( $content, 'wp:image' );
	$minutes = ( $words / 225 ) + ( $images * 0.2 );

	return max( 1, (int) ceil( $minutes ) );
}

/**
 * Print the reading time with an icon.
 *
 * @param int|null $post_id Post ID.
 * @return void
 */
function vitalis_the_reading_time( $post_id = null ) {
	printf(
		'<span class="v-meta v-reading-time">%s %s</span>',
		vitalis_icon( 'clock' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_html(
			sprintf(
				/* translators: %d: number of minutes. */
				_n( '%d min read', '%d min read', vitalis_reading_time( $post_id ), 'vitalis' ),
				vitalis_reading_time( $post_id )
			)
		)
	);
}

/**
 * True when the post was updated meaningfully after publication.
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function vitalis_is_updated( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	return get_the_modified_time( 'U', $post_id ) - get_the_time( 'U', $post_id ) > DAY_IN_SECONDS;
}

/**
 * Published / updated date pair, formatted for a health publication.
 *
 * Both dates are always exposed: readers of medical content need to know how
 * fresh the guidance is, and Google uses the pair to assess content decay.
 *
 * @param int|null $post_id Post ID.
 * @return void
 */
function vitalis_the_dates( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	?>
	<span>
		<?php echo vitalis_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php esc_html_e( 'Published', 'vitalis' ); ?>
		<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y', $post_id ) ); ?></time>
	</span>
	<?php if ( vitalis_is_updated( $post_id ) ) : ?>
		<span>
			<?php echo vitalis_icon( 'refresh' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php esc_html_e( 'Updated', 'vitalis' ); ?>
			<time datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_modified_date( 'F j, Y', $post_id ) ); ?></time>
		</span>
	<?php endif; ?>
	<?php
}

/**
 * Primary term for a post, preferring the `topic` taxonomy.
 *
 * @param int|null $post_id Post ID.
 * @return WP_Term|null
 */
function vitalis_primary_term( $post_id = null ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$taxonomies = array( 'topic', 'category', 'product_type' );

	foreach ( $taxonomies as $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );

		if ( $terms && ! is_wp_error( $terms ) ) {
			return $terms[0];
		}
	}

	return null;
}

/**
 * Print the category/topic eyebrow link for a card.
 *
 * @param int|null $post_id Post ID.
 * @return void
 */
function vitalis_the_eyebrow( $post_id = null ) {
	$term = vitalis_primary_term( $post_id );

	if ( ! $term ) {
		return;
	}

	printf(
		'<a class="v-card__cat" href="%s">%s</a>',
		esc_url( get_term_link( $term ) ),
		esc_html( $term->name )
	);
}

/**
 * Inline SVG icon set.
 *
 * Icons ship as sanitised inline SVG rather than an icon font: no extra
 * request, no FOIT, and they inherit `currentColor` for dark mode.
 *
 * @param string $name  Icon key.
 * @param string $class Optional extra class.
 * @return string SVG markup, or an empty string when unknown.
 */
function vitalis_icon( $name, $class = '' ) {
	$paths = array(
		'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'calendar'   => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'refresh'    => '<path d="M21 12a9 9 0 1 1-2.6-6.4"/><path d="M21 4v5h-5"/>',
		'shield'     => '<path d="M12 3l7 3v6c0 4.4-2.9 7.9-7 9-4.1-1.1-7-4.6-7-9V6z"/><path d="M9.5 12.5l2 2 3.5-4"/>',
		'check'      => '<path d="M20 6L9 17l-5-5"/>',
		'search'     => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
		'menu'       => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'      => '<path d="M18 6L6 18M6 6l12 12"/>',
		'chevron'    => '<path d="M6 9l6 6 6-6"/>',
		'arrow-right'=> '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-up'   => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'sun'        => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'moon'       => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>',
		'star'       => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.6l6.2-.9z"/>',
		'flask'      => '<path d="M9 3h6M10 3v6L4.5 18a2 2 0 0 0 1.7 3h11.6a2 2 0 0 0 1.7-3L14 9V3"/><path d="M7.5 14h9"/>',
		'book'       => '<path d="M4 5a2 2 0 0 1 2-2h13v18H6a2 2 0 0 1-2-2z"/><path d="M8 3v18"/>',
		'users'      => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M17 5.5a3.5 3.5 0 0 1 0 7M18 20a6.5 6.5 0 0 0-2-4.7"/>',
		'heart'      => '<path d="M12 20s-7-4.5-9-9a4.8 4.8 0 0 1 9-3 4.8 4.8 0 0 1 9 3c-2 4.5-9 9-9 9z"/>',
		'leaf'       => '<path d="M20 4S9 3 6 8s2 12 2 12"/><path d="M20 4c0 9-6 12-12 16"/>',
		'brain'      => '<path d="M9 4a3 3 0 0 0-3 3 3 3 0 0 0-1 5.8V16a3 3 0 0 0 4 2.8V4z"/><path d="M15 4a3 3 0 0 1 3 3 3 3 0 0 1 1 5.8V16a3 3 0 0 1-4 2.8V4z"/>',
		'moon-sleep' => '<path d="M20 13a8 8 0 1 1-9-9 6 6 0 0 0 9 9z"/><path d="M15 3h4l-4 4h4"/>',
		'scale'      => '<path d="M12 3v18M5 7h14"/><path d="M5 7l-3 7h6zM19 7l-3 7h6z"/>',
		'play'       => '<path d="M8 5l12 7-12 7z" fill="currentColor" stroke="none"/>',
		'mail'       => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'link'       => '<path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/>',
		'quote'      => '<path d="M9 7H5v6h4l-2 4h3l2-4V7zM19 7h-4v6h4l-2 4h3l2-4V7z" fill="currentColor" stroke="none"/>',
		'award'      => '<circle cx="12" cy="9" r="5"/><path d="M8.5 13.5L7 21l5-2.5L17 21l-1.5-7.5"/>',
		'target'     => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/>',
		'alert'      => '<path d="M12 3l9.5 17H2.5z"/><path d="M12 9v5M12 17.5v.5"/>',
		'info'       => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
		'lock'       => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'twitter'    => '<path d="M22 5.9a8 8 0 0 1-2.4.7 4 4 0 0 0 1.8-2.2 8 8 0 0 1-2.6 1A4.1 4.1 0 0 0 11.7 9 11.6 11.6 0 0 1 3.3 4.7a4.1 4.1 0 0 0 1.3 5.5A4 4 0 0 1 2.8 9.7a4.1 4.1 0 0 0 3.3 4 4.1 4.1 0 0 1-1.9.1 4.1 4.1 0 0 0 3.8 2.9A8.3 8.3 0 0 1 2 18.4a11.6 11.6 0 0 0 6.3 1.8c7.5 0 11.7-6.3 11.7-11.8v-.5A8.3 8.3 0 0 0 22 5.9z"/>',
		'facebook'   => '<path d="M14 8.5V7c0-.8.2-1.2 1.4-1.2H17V3h-2.5C11.7 3 11 4.4 11 6.6v1.9H9V11h2v10h3V11h2.2l.3-2.5z"/>',
		'linkedin'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 10v7M8 7v.5M12 17v-4a2 2 0 0 1 4 0v4"/>',
		'instagram'  => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
		'youtube'    => '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9.5l5 2.5-5 2.5z" fill="currentColor" stroke="none"/>',
		'share'      => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 10.6l6.8-4M8.6 13.4l6.8 4"/>',
		'globe'      => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18z"/>',
		'sparkle'    => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M18 15l.8 2.2L21 18l-2.2.8L18 21l-.8-2.2L15 18l2.2-.8z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="v-icon %1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $class ),
		$paths[ $name ] // Static, developer-authored markup.
	);
}

/**
 * Render an article card.
 *
 * @param array $args {
 *     @type string $variant  '', 'lead', 'horizontal', 'overlay', 'ranked'.
 *     @type int    $rank     Rank number for the ranked variant.
 *     @type bool   $excerpt  Show the excerpt.
 *     @type string $size     Image size.
 * }
 * @return void
 */
function vitalis_the_card( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'variant' => '',
			'rank'    => 0,
			'excerpt' => true,
			'size'    => 'vitalis-card',
			'reveal'  => true,
		)
	);

	set_query_var( 'vitalis_card_args', $args );
	get_template_part( 'template-parts/content/card' );
}

/**
 * Truncate a string on a word boundary.
 *
 * @param string $text  Source text.
 * @param int    $words Word budget.
 * @return string
 */
function vitalis_trim( $text, $words = 24 ) {
	return wp_trim_words( wp_strip_all_tags( $text ), $words, '&hellip;' );
}

/**
 * Format a term list as plain text (used in meta descriptions and schema).
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy.
 * @return string
 */
function vitalis_term_names( $post_id, $taxonomy = 'topic' ) {
	$terms = get_the_terms( $post_id, $taxonomy );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}

/**
 * Print an accessible pagination block.
 *
 * @return void
 */
function vitalis_the_pagination() {
	$links = paginate_links(
		array(
			'mid_size'  => 1,
			'end_size'  => 1,
			'prev_text' => vitalis_icon( 'chevron' ) . '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'vitalis' ) . '</span>',
			'next_text' => vitalis_icon( 'chevron' ) . '<span class="screen-reader-text">' . esc_html__( 'Next page', 'vitalis' ) . '</span>',
			'type'      => 'array',
		)
	);

	if ( ! $links ) {
		return;
	}

	echo '<nav class="v-pagination" aria-label="' . esc_attr__( 'Archive pagination', 'vitalis' ) . '">';
	echo implode( '', $links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- paginate_links() escapes.
	echo '</nav>';
}

/**
 * A site option with a sensible default (used across templates and schema).
 *
 * @param string $key     Option key without prefix.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function vitalis_option( $key, $default = '' ) {
	return get_theme_mod( 'vitalis_' . $key, $default );
}
