<?php
/**
 * Breadcrumbs.
 *
 * Returns a plain array so the same trail can be rendered as HTML and emitted
 * as BreadcrumbList JSON-LD without duplicating the logic.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the breadcrumb trail for the current view.
 *
 * @return array<int,array{name:string,url:string}>
 */
function vitalis_get_breadcrumbs() {
	$trail = array(
		array(
			'name' => __( 'Home', 'vitalis' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_singular( array( 'post', 'review', 'study' ) ) ) {
		$post_type = get_post_type();

		if ( 'review' === $post_type ) {
			$trail[] = array(
				'name' => __( 'Reviews', 'vitalis' ),
				'url'  => get_post_type_archive_link( 'review' ),
			);
		} elseif ( 'study' === $post_type ) {
			$trail[] = array(
				'name' => __( 'Research', 'vitalis' ),
				'url'  => get_post_type_archive_link( 'study' ),
			);
		}

		$term = vitalis_primary_term();

		if ( $term ) {
			// Walk hierarchical ancestors so pillar → cluster structure is visible.
			$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );

			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );

				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$trail[] = array(
						'name' => $ancestor->name,
						'url'  => get_term_link( $ancestor ),
					);
				}
			}

			$trail[] = array(
				'name' => $term->name,
				'url'  => get_term_link( $term ),
			);
		}

		$trail[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
			$trail[] = array(
				'name' => get_the_title( $ancestor_id ),
				'url'  => get_permalink( $ancestor_id ),
			);
		}

		$trail[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) ) as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );

				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$trail[] = array(
						'name' => $ancestor->name,
						'url'  => get_term_link( $ancestor ),
					);
				}
			}

			$trail[] = array(
				'name' => $term->name,
				'url'  => get_term_link( $term ),
			);
		}
	} elseif ( is_author() ) {
		$trail[] = array(
			'name' => __( 'Our experts', 'vitalis' ),
			'url'  => home_url( '/experts/' ),
		);

		$trail[] = array(
			'name' => get_the_author_meta( 'display_name', get_queried_object_id() ),
			'url'  => get_author_posts_url( get_queried_object_id() ),
		);
	} elseif ( is_search() ) {
		$trail[] = array(
			'name' => sprintf(
				/* translators: %s: search query. */
				__( 'Search results for “%s”', 'vitalis' ),
				get_search_query()
			),
			'url'  => get_search_link(),
		);
	} elseif ( is_post_type_archive() ) {
		$trail[] = array(
			'name' => post_type_archive_title( '', false ),
			'url'  => get_post_type_archive_link( get_post_type() ),
		);
	} elseif ( is_404() ) {
		$trail[] = array(
			'name' => __( 'Page not found', 'vitalis' ),
			'url'  => '',
		);
	}

	/**
	 * Filter the breadcrumb trail.
	 *
	 * @param array $trail Breadcrumb items.
	 */
	return apply_filters( 'vitalis_breadcrumbs', $trail );
}

/**
 * Print the breadcrumb navigation.
 *
 * The last item is not a link and carries aria-current="page", which is what
 * screen readers announce as the current location.
 *
 * @return void
 */
function vitalis_the_breadcrumbs() {
	$trail = vitalis_get_breadcrumbs();

	if ( count( $trail ) < 2 ) {
		return;
	}

	$last = count( $trail ) - 1;
	?>
	<nav class="v-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'vitalis' ); ?>">
		<ol>
			<?php foreach ( $trail as $i => $crumb ) : ?>
				<li>
					<?php if ( $i === $last || empty( $crumb['url'] ) ) : ?>
						<span aria-current="page"><?php echo esc_html( $crumb['name'] ); ?></span>
					<?php else : ?>
						<a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['name'] ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
}
