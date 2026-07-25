<?php
/**
 * Editor's picks — hand-selected features, shown as portrait overlay cards.
 *
 * Uses the `editors-pick` tag so editors curate this block from the post editor
 * rather than from a settings screen.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$picks = new WP_Query(
	array(
		'post_type'      => array( 'post', 'review' ),
		'posts_per_page' => 4,
		'no_found_rows'  => true,
		'tag'            => 'editors-pick',
	)
);

if ( ! $picks->have_posts() ) {
	$picks = new WP_Query(
		array(
			'post_type'      => array( 'post', 'review' ),
			'posts_per_page' => 4,
			'no_found_rows'  => true,
			'offset'         => 5,
		)
	);
}

if ( ! $picks->have_posts() ) {
	return;
}
?>
<section class="v-section" aria-labelledby="picks-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Curated', 'vitalis' ); ?></span>
				<h2 id="picks-title"><?php esc_html_e( "Editor's picks", 'vitalis' ); ?></h2>
				<p><?php esc_html_e( 'The features our editors think are worth your time this month.', 'vitalis' ); ?></p>
			</div>
		</div>

		<div class="v-grid v-grid--4">
			<?php
			while ( $picks->have_posts() ) :
				$picks->the_post();
				vitalis_the_card(
					array(
						'variant' => 'overlay',
						'size'    => 'vitalis-portrait',
						'excerpt' => false,
					)
				);
			endwhile;

			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
