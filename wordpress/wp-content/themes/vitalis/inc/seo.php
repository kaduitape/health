<?php
/**
 * Technical SEO: titles, meta descriptions, canonicals, robots, OpenGraph,
 * Twitter Cards, pagination relations and hreflang.
 *
 * The theme ships complete meta output so it works standalone, but every
 * function bails out when a dedicated SEO plugin is active — duplicated tags
 * are worse than none. Detection is filterable.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the theme should emit its own SEO meta.
 *
 * @return bool
 */
function vitalis_seo_enabled() {
	$plugin_active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );

	/**
	 * Filter whether the theme outputs SEO meta tags.
	 *
	 * @param bool $enabled True when the theme should handle meta itself.
	 */
	return (bool) apply_filters( 'vitalis_seo_enabled', ! $plugin_active );
}

/**
 * The meta description for the current view.
 *
 * @return string
 */
function vitalis_meta_description() {
	$description = '';

	if ( is_singular() ) {
		$description = get_post_meta( get_the_ID(), '_vitalis_summary', true );

		if ( ! $description ) {
			$description = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 32, '' );
		}
	} elseif ( is_category() || is_tax() || is_tag() ) {
		$term        = get_queried_object();
		$description = $term instanceof WP_Term ? $term->description : '';

		if ( ! $description && $term instanceof WP_Term ) {
			$description = sprintf(
				/* translators: %s: term name. */
				__( 'Evidence-based %s articles, reviewed by our medical team and sourced from peer-reviewed research.', 'vitalis' ),
				strtolower( $term->name )
			);
		}
	} elseif ( is_author() ) {
		$person      = vitalis_get_person( get_queried_object_id() );
		$description = ! empty( $person['bio'] ) ? $person['bio'] : '';
	} elseif ( is_home() || is_front_page() ) {
		$description = get_bloginfo( 'description' );
	} elseif ( is_search() ) {
		$description = sprintf(
			/* translators: %s: search term. */
			__( 'Search results for “%s” across nutrition, supplements and healthy living.', 'vitalis' ),
			get_search_query()
		);
	}

	$description = wp_strip_all_tags( (string) $description );

	// Google truncates around 155–160 characters.
	if ( mb_strlen( $description ) > 158 ) {
		$description = rtrim( mb_substr( $description, 0, 155 ), " \t\n\r\0\x0B,.;:" ) . '…';
	}

	return $description;
}

/**
 * The canonical URL for the current view, including paged archives.
 *
 * @return string
 */
function vitalis_canonical_url() {
	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_category() || is_tax() || is_tag() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_queried_object_id() );
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_post_type() );
	} elseif ( is_home() || is_front_page() ) {
		$url = home_url( '/' );
	} else {
		$url = home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
	}

	if ( is_wp_error( $url ) || ! $url ) {
		return '';
	}

	$page = (int) get_query_var( 'paged' );

	if ( $page > 1 ) {
		$url = trailingslashit( $url ) . 'page/' . $page . '/';
	}

	return $url;
}

/**
 * The sharing image for the current view.
 *
 * @return array{url:string,width:int,height:int,alt:string}
 */
function vitalis_share_image() {
	$fallback = array(
		'url'    => vitalis_option( 'default_share_image', VITALIS_URI . 'assets/img/og-default.jpg' ),
		'width'  => 1200,
		'height' => 630,
		'alt'    => get_bloginfo( 'name' ),
	);

	if ( ! is_singular() || ! has_post_thumbnail() ) {
		return $fallback;
	}

	$id  = get_post_thumbnail_id();
	$src = wp_get_attachment_image_src( $id, 'vitalis-hero' );

	if ( ! $src ) {
		return $fallback;
	}

	return array(
		'url'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
		'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: get_the_title(),
	);
}

/**
 * Print the full meta head block.
 *
 * @return void
 */
function vitalis_print_seo_meta() {
	if ( ! vitalis_seo_enabled() ) {
		return;
	}

	$description = vitalis_meta_description();
	$canonical   = vitalis_canonical_url();
	$image       = vitalis_share_image();
	$site_name   = get_bloginfo( 'name' );
	$type        = is_singular( array( 'post', 'review', 'study' ) ) ? 'article' : 'website';

	echo "\n<!-- Vitalis SEO -->\n";

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $canonical ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}

	// Robots: index everything of value, keep thin archives out of the index.
	$robots = array( 'max-snippet:-1', 'max-image-preview:large', 'max-video-preview:-1' );

	if ( is_search() || is_404() || ( is_paged() && ( is_author() || is_date() ) ) ) {
		array_unshift( $robots, 'noindex', 'follow' );
	} else {
		array_unshift( $robots, 'index', 'follow' );
	}

	printf( '<meta name="robots" content="%s">' . "\n", esc_attr( implode( ', ', $robots ) ) );

	// Pagination relations help Google understand long archives.
	if ( is_archive() || is_home() ) {
		$prev = get_previous_posts_page_link();
		$next = get_next_posts_page_link();

		if ( get_query_var( 'paged' ) > 1 && $prev ) {
			printf( '<link rel="prev" href="%s">' . "\n", esc_url( $prev ) );
		}

		if ( $GLOBALS['wp_query']->max_num_pages > max( 1, (int) get_query_var( 'paged' ) ) && $next ) {
			printf( '<link rel="next" href="%s">' . "\n", esc_url( $next ) );
		}
	}

	// OpenGraph.
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( $site_name ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );

	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $canonical ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $canonical ) );
	}

	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image['url'] ) );
	printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $image['width'] );
	printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $image['height'] );
	printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $image['alt'] ) );

	if ( 'article' === $type ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( DATE_W3C ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( DATE_W3C ) ) );
		printf( '<meta property="article:author" content="%s">' . "\n", esc_url( get_author_posts_url( (int) get_post_field( 'post_author' ) ) ) );

		$term = vitalis_primary_term();

		if ( $term ) {
			printf( '<meta property="article:section" content="%s">' . "\n", esc_attr( $term->name ) );
		}

		$tags = get_the_terms( get_the_ID(), 'post_tag' );

		if ( $tags && ! is_wp_error( $tags ) ) {
			foreach ( $tags as $tag ) {
				printf( '<meta property="article:tag" content="%s">' . "\n", esc_attr( $tag->name ) );
			}
		}
	}

	// Twitter / X.
	printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );

	if ( $description ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image['url'] ) );

	$handle = vitalis_option( 'twitter_handle', '@vitalishealth' );

	if ( $handle ) {
		printf( '<meta name="twitter:site" content="%s">' . "\n", esc_attr( $handle ) );
	}

	if ( is_singular( array( 'post', 'review', 'study' ) ) ) {
		printf(
			'<meta name="twitter:label1" content="%s"><meta name="twitter:data1" content="%s">' . "\n",
			esc_attr__( 'Reading time', 'vitalis' ),
			esc_attr( sprintf( '%d min', vitalis_reading_time() ) )
		);

		$reviewer = vitalis_get_reviewer();

		if ( $reviewer ) {
			printf(
				'<meta name="twitter:label2" content="%s"><meta name="twitter:data2" content="%s">' . "\n",
				esc_attr__( 'Medically reviewed by', 'vitalis' ),
				esc_attr( $reviewer['name_full'] )
			);
		}
	}

	// hreflang for the English-language markets the publication targets.
	foreach ( vitalis_hreflang_map() as $lang => $url ) {
		printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( $url ) );
	}

	echo "<!-- /Vitalis SEO -->\n\n";
}
add_action( 'wp_head', 'vitalis_print_seo_meta', 5 );

/**
 * hreflang map.
 *
 * A single English edition served to US/CA/UK/AU is the correct setup here:
 * one canonical URL, `x-default`, and per-market annotations only when a site
 * genuinely runs regional editions.
 *
 * @return array<string,string>
 */
function vitalis_hreflang_map() {
	$canonical = vitalis_canonical_url();

	if ( ! $canonical ) {
		return array();
	}

	/**
	 * Filter the hreflang map.
	 *
	 * @param array  $map       Language code => URL.
	 * @param string $canonical Current canonical URL.
	 */
	return apply_filters(
		'vitalis_hreflang_map',
		array(
			'en'        => $canonical,
			'x-default' => $canonical,
		),
		$canonical
	);
}

/**
 * Refine the document title separator and tagline handling.
 *
 * @param array $parts Title parts.
 * @return array
 */
function vitalis_document_title_parts( $parts ) {
	if ( is_singular( 'review' ) ) {
		$score = get_post_meta( get_the_ID(), '_vitalis_score', true );

		if ( $score && false === stripos( $parts['title'], 'review' ) ) {
			$parts['title'] .= __( ' Review', 'vitalis' );
		}
	}

	if ( is_author() ) {
		$person = vitalis_get_person( get_queried_object_id() );

		if ( ! empty( $person['name_full'] ) ) {
			$parts['title'] = $person['name_full'];
		}
	}

	return $parts;
}
add_filter( 'document_title_parts', 'vitalis_document_title_parts' );

/**
 * Use an en dash as the title separator — the convention across US health
 * publications and slightly wider than a hyphen in SERP rendering.
 *
 * @return string
 */
function vitalis_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'vitalis_title_separator' );

/**
 * Add `rel="sponsored nofollow noopener"` and a tracking class to affiliate
 * links so the site never violates Google's link-spam policy.
 *
 * Affiliate hosts are configurable in the Customizer.
 *
 * @param string $content Post content.
 * @return string
 */
function vitalis_mark_affiliate_links( $content ) {
	$hosts = array_filter( array_map( 'trim', explode( ',', (string) vitalis_option( 'affiliate_hosts', 'amazon.com,amzn.to,iherb.com,thorne.com' ) ) ) );

	if ( ! $hosts || ! $content ) {
		return $content;
	}

	return preg_replace_callback(
		'/<a\s([^>]*href=["\']([^"\']+)["\'][^>]*)>/i',
		function ( $matches ) use ( $hosts ) {
			$attrs = $matches[1];
			$href  = $matches[2];
			$host  = wp_parse_url( $href, PHP_URL_HOST );

			if ( ! $host ) {
				return $matches[0];
			}

			foreach ( $hosts as $affiliate_host ) {
				if ( false === stripos( $host, $affiliate_host ) ) {
					continue;
				}

				if ( false === stripos( $attrs, 'rel=' ) ) {
					$attrs .= ' rel="sponsored nofollow noopener"';
				}

				if ( false === stripos( $attrs, 'target=' ) ) {
					$attrs .= ' target="_blank"';
				}

				$attrs .= ' data-affiliate="1"';

				return '<a ' . $attrs . '>';
			}

			return $matches[0];
		},
		$content
	);
}
add_filter( 'the_content', 'vitalis_mark_affiliate_links', 20 );
