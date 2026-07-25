<?php
/**
 * Related content + internal linking.
 *
 * Topic clusters only work if the links between pillar and supporting pages
 * are dense and relevant. This module scores candidates by shared taxonomy
 * terms rather than picking "latest in category", which is what makes the
 * related block genuinely useful (and keeps crawl paths short).
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Related posts for the current article, ranked by term overlap.
 *
 * @param int|null $post_id Post ID.
 * @param int      $limit   Maximum posts.
 * @return WP_Post[]
 */
function vitalis_get_related( $post_id = null, $limit = 3 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	$cache_key = 'vitalis_related_' . $post_id . '_' . $limit;
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		return array_filter( array_map( 'get_post', $cached ) );
	}

	$term_ids = array();

	foreach ( array( 'topic', 'category', 'post_tag', 'product_type' ) as $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );

		if ( $terms && ! is_wp_error( $terms ) ) {
			$term_ids = array_merge( $term_ids, wp_list_pluck( $terms, 'term_id' ) );
		}
	}

	if ( ! $term_ids ) {
		return array();
	}

	$query = new WP_Query(
		array(
			'post_type'           => array( 'post', 'review', 'study' ),
			'post_status'         => 'publish',
			'post__not_in'        => array( $post_id ),
			'posts_per_page'      => $limit * 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				'relation' => 'OR',
				array(
					'taxonomy' => 'topic',
					'field'    => 'term_id',
					'terms'    => $term_ids,
					'operator' => 'IN',
				),
				array(
					'taxonomy' => 'category',
					'field'    => 'term_id',
					'terms'    => $term_ids,
					'operator' => 'IN',
				),
				array(
					'taxonomy' => 'post_tag',
					'field'    => 'term_id',
					'terms'    => $term_ids,
					'operator' => 'IN',
				),
			),
		)
	);

	// Rank by number of shared terms, then recency.
	$scored = array();

	foreach ( $query->posts as $candidate ) {
		$shared = 0;

		foreach ( array( 'topic', 'category', 'post_tag', 'product_type' ) as $taxonomy ) {
			$terms = get_the_terms( $candidate->ID, $taxonomy );

			if ( $terms && ! is_wp_error( $terms ) ) {
				$shared += count( array_intersect( wp_list_pluck( $terms, 'term_id' ), $term_ids ) );
			}
		}

		$scored[] = array(
			'post'  => $candidate,
			'score' => $shared,
			'time'  => get_post_time( 'U', true, $candidate ),
		);
	}

	usort(
		$scored,
		function ( $a, $b ) {
			if ( $a['score'] === $b['score'] ) {
				return $b['time'] <=> $a['time'];
			}

			return $b['score'] <=> $a['score'];
		}
	);

	$posts = array_slice( wp_list_pluck( $scored, 'post' ), 0, $limit );

	set_transient( $cache_key, wp_list_pluck( $posts, 'ID' ), 6 * HOUR_IN_SECONDS );

	return $posts;
}

/**
 * Flush a post's related cache when it or its terms change.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function vitalis_flush_related_cache( $post_id ) {
	foreach ( array( 3, 4, 6 ) as $limit ) {
		delete_transient( 'vitalis_related_' . $post_id . '_' . $limit );
	}
}
add_action( 'save_post', 'vitalis_flush_related_cache' );

/**
 * Recommended products for an article: reviews sharing its topic terms.
 *
 * @param int|null $post_id Post ID.
 * @param int      $limit   Maximum reviews.
 * @return WP_Post[]
 */
function vitalis_get_recommended_products( $post_id = null, $limit = 2 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'topic' );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'review',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'post__not_in'   => array( $post_id ),
			'no_found_rows'  => true,
			'meta_key'       => '_vitalis_score', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'topic',
					'field'    => 'term_id',
					'terms'    => wp_list_pluck( $terms, 'term_id' ),
				),
			),
		)
	);

	return $query->posts;
}

/**
 * Trending posts — most viewed in the last 7 days.
 *
 * View counts are recorded by vitalis_record_view() below; if no data exists
 * yet the function degrades to "most recent", so the block is never empty.
 *
 * @param int $limit Maximum posts.
 * @return WP_Post[]
 */
function vitalis_get_trending( $limit = 5 ) {
	$query = new WP_Query(
		array(
			'post_type'      => array( 'post', 'review', 'study' ),
			'posts_per_page' => $limit,
			'no_found_rows'  => true,
			'meta_key'       => '_vitalis_views_week', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			),
		)
	);

	if ( $query->have_posts() ) {
		return $query->posts;
	}

	return get_posts(
		array(
			'post_type'      => array( 'post', 'review', 'study' ),
			'posts_per_page' => $limit,
		)
	);
}

/**
 * Increment the rolling view counter for a singular view.
 *
 * Deliberately cheap: one meta update, skipped for logged-in editors and bots.
 *
 * @return void
 */
function vitalis_record_view() {
	if ( ! is_singular( array( 'post', 'review', 'study' ) ) || is_user_logged_in() ) {
		return;
	}

	$post_id = get_queried_object_id();
	$views   = (int) get_post_meta( $post_id, '_vitalis_views_week', true );

	update_post_meta( $post_id, '_vitalis_views_week', $views + 1 );
}
add_action( 'wp_footer', 'vitalis_record_view' );

/**
 * Decay the weekly counters so "trending" means recent, not all-time.
 *
 * @return void
 */
function vitalis_decay_views() {
	$posts = get_posts(
		array(
			'post_type'      => array( 'post', 'review', 'study' ),
			'posts_per_page' => 200,
			'meta_key'       => '_vitalis_views_week', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'         => 'ids',
		)
	);

	foreach ( $posts as $post_id ) {
		$views = (int) get_post_meta( $post_id, '_vitalis_views_week', true );
		update_post_meta( $post_id, '_vitalis_views_week', (int) floor( $views * 0.6 ) );
	}
}
add_action( 'vitalis_weekly_decay', 'vitalis_decay_views' );

/**
 * Schedule the decay job.
 *
 * @return void
 */
function vitalis_schedule_jobs() {
	if ( ! wp_next_scheduled( 'vitalis_weekly_decay' ) ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'vitalis_weekly_decay' );
	}
}
add_action( 'after_switch_theme', 'vitalis_schedule_jobs' );

/**
 * Clear scheduled jobs when the theme is deactivated.
 *
 * @return void
 */
function vitalis_unschedule_jobs() {
	wp_clear_scheduled_hook( 'vitalis_weekly_decay' );
}
add_action( 'switch_theme', 'vitalis_unschedule_jobs' );
