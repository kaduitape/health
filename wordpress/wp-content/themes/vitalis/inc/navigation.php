<?php
/**
 * Navigation model for the mega menu.
 *
 * A four-column mega panel can't be expressed well by WordPress menus alone,
 * so the structure is built from the `topic` taxonomy: top-level topics become
 * nav items, their children become the columns' links, and each panel promotes
 * the most recent article in that topic.
 *
 * Sites that prefer manual control can short-circuit the whole thing with the
 * `vitalis_mega_menu` filter.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the mega-menu structure.
 *
 * @return array<int,array{label:string,url:string,columns:array,feature:?WP_Post}>
 */
function vitalis_mega_menu() {
	$cached = wp_cache_get( 'vitalis_mega_menu' );

	if ( is_array( $cached ) ) {
		return apply_filters( 'vitalis_mega_menu', $cached );
	}

	$menu    = array();
	$parents = get_terms(
		array(
			'taxonomy'   => 'topic',
			'parent'     => 0,
			'hide_empty' => false,
			'number'     => 6,
		)
	);

	if ( is_wp_error( $parents ) ) {
		$parents = array();
	}

	foreach ( $parents as $parent ) {
		$children = get_terms(
			array(
				'taxonomy'   => 'topic',
				'parent'     => $parent->term_id,
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $children ) ) {
			$children = array();
		}

		// Split children into up to three balanced columns.
		$columns = array();
		$chunk   = max( 1, (int) ceil( count( $children ) / 3 ) );

		foreach ( array_chunk( $children, $chunk ) as $index => $group ) {
			$columns[] = array(
				'title' => 0 === $index ? $parent->name : '',
				'links' => array_map(
					function ( $term ) {
						return array(
							'label' => $term->name,
							'url'   => get_term_link( $term ),
						);
					},
					$group
				),
			);
		}

		$feature = get_posts(
			array(
				'post_type'      => array( 'post', 'review' ),
				'posts_per_page' => 1,
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy'         => 'topic',
						'field'            => 'term_id',
						'terms'            => $parent->term_id,
						'include_children' => true,
					),
				),
			)
		);

		$menu[] = array(
			'label'   => $parent->name,
			'url'     => get_term_link( $parent ),
			'columns' => $columns,
			'feature' => $feature ? $feature[0] : null,
		);
	}

	wp_cache_set( 'vitalis_mega_menu', $menu, '', HOUR_IN_SECONDS );

	/**
	 * Filter the mega menu structure.
	 *
	 * @param array $menu Nav items.
	 */
	return apply_filters( 'vitalis_mega_menu', $menu );
}

/**
 * Clear the cached menu when topics change.
 *
 * @return void
 */
function vitalis_flush_mega_menu_cache() {
	wp_cache_delete( 'vitalis_mega_menu' );
}
add_action( 'created_topic', 'vitalis_flush_mega_menu_cache' );
add_action( 'edited_topic', 'vitalis_flush_mega_menu_cache' );
add_action( 'delete_topic', 'vitalis_flush_mega_menu_cache' );
