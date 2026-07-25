<?php
/**
 * Editorial content model.
 *
 * Posts cover journalism and evidence explainers. Two additional types carry
 * the commercial and scientific surfaces of the publication:
 *
 *   review — a tested product assessment (Review + Product schema)
 *   study  — a plain-language digest of a peer-reviewed paper (ScholarlyArticle)
 *
 * Taxonomies are shared across all three so topic clusters stay coherent and
 * internal linking can be generated automatically.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom post types.
 *
 * @return void
 */
function vitalis_register_post_types() {
	register_post_type(
		'review',
		array(
			'labels'              => array(
				'name'               => __( 'Reviews', 'vitalis' ),
				'singular_name'      => __( 'Review', 'vitalis' ),
				'add_new_item'       => __( 'Add New Review', 'vitalis' ),
				'edit_item'          => __( 'Edit Review', 'vitalis' ),
				'search_items'       => __( 'Search Reviews', 'vitalis' ),
				'all_items'          => __( 'All Reviews', 'vitalis' ),
			),
			'public'              => true,
			'has_archive'         => 'reviews',
			'menu_icon'           => 'dashicons-awards',
			'menu_position'       => 6,
			'show_in_rest'        => true,
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'custom-fields', 'comments' ),
			'taxonomy'            => array( 'topic', 'product_type' ),
			'rewrite'             => array(
				'slug'       => 'reviews',
				'with_front' => false,
			),
			'exclude_from_search' => false,
		)
	);

	register_post_type(
		'study',
		array(
			'labels'       => array(
				'name'          => __( 'Research digests', 'vitalis' ),
				'singular_name' => __( 'Research digest', 'vitalis' ),
				'add_new_item'  => __( 'Add New Research Digest', 'vitalis' ),
			),
			'public'       => true,
			'has_archive'  => 'research',
			'menu_icon'    => 'dashicons-analytics',
			'menu_position'=> 7,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions' ),
			'rewrite'      => array(
				'slug'       => 'research',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'vitalis_register_post_types' );

/**
 * Register shared taxonomies.
 *
 * `topic` is the backbone of the topic-cluster strategy: every pillar page and
 * its supporting articles share one topic term, which drives related content,
 * breadcrumbs and internal linking.
 *
 * @return void
 */
function vitalis_register_taxonomies() {
	register_taxonomy(
		'topic',
		array( 'post', 'review', 'study' ),
		array(
			'labels'            => array(
				'name'          => __( 'Topics', 'vitalis' ),
				'singular_name' => __( 'Topic', 'vitalis' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'topics',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'product_type',
		array( 'review' ),
		array(
			'labels'            => array(
				'name'          => __( 'Product types', 'vitalis' ),
				'singular_name' => __( 'Product type', 'vitalis' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'supplements',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'evidence_level',
		array( 'post', 'review', 'study' ),
		array(
			'labels'            => array(
				'name'          => __( 'Evidence levels', 'vitalis' ),
				'singular_name' => __( 'Evidence level', 'vitalis' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => false,
		)
	);
}
add_action( 'init', 'vitalis_register_taxonomies' );

/**
 * Seed the evidence-level vocabulary once, so editors pick from a controlled
 * list rather than inventing labels.
 *
 * @return void
 */
function vitalis_seed_evidence_levels() {
	if ( get_option( 'vitalis_evidence_seeded' ) ) {
		return;
	}

	$levels = array(
		'strong'      => __( 'Strong evidence — multiple RCTs or meta-analyses', 'vitalis' ),
		'moderate'    => __( 'Moderate evidence — consistent controlled trials', 'vitalis' ),
		'limited'     => __( 'Limited evidence — small or observational studies', 'vitalis' ),
		'preliminary' => __( 'Preliminary — animal or in vitro data only', 'vitalis' ),
	);

	foreach ( $levels as $slug => $description ) {
		if ( ! term_exists( $slug, 'evidence_level' ) ) {
			wp_insert_term(
				ucfirst( $slug ),
				'evidence_level',
				array(
					'slug'        => $slug,
					'description' => $description,
				)
			);
		}
	}

	update_option( 'vitalis_evidence_seeded', 1 );
}
add_action( 'admin_init', 'vitalis_seed_evidence_levels' );

/**
 * Include reviews and research digests in the main blog/archive queries so the
 * publication reads as one stream rather than three silos.
 *
 * @param WP_Query $query Query object.
 * @return void
 */
function vitalis_include_cpts_in_archives( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_home() || $query->is_search() || $query->is_tax( 'topic' ) || $query->is_author() ) {
		$query->set( 'post_type', array( 'post', 'review', 'study' ) );
	}
}
add_action( 'pre_get_posts', 'vitalis_include_cpts_in_archives' );
