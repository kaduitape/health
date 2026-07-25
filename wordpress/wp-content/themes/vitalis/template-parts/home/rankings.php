<?php
/**
 * Supplement rankings — the commercial block, framed as an assessment.
 *
 * Scores come from the review post type, so the ranking can never disagree
 * with the underlying review.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$ranked = new WP_Query(
	array(
		'post_type'      => 'review',
		'posts_per_page' => 4,
		'no_found_rows'  => true,
		'meta_key'       => '_vitalis_score', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
	)
);

if ( ! $ranked->have_posts() ) {
	return;
}
?>
<section class="v-section v-section--sunken" aria-labelledby="rankings-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Tested by our team', 'vitalis' ); ?></span>
				<h2 id="rankings-title"><?php esc_html_e( 'Best supplements, ranked', 'vitalis' ); ?></h2>
				<p><?php esc_html_e( 'Scored on ingredient quality, third-party testing, dosing accuracy and value. We buy every product at retail price.', 'vitalis' ); ?></p>
			</div>
			<a class="v-section-head__link" href="<?php echo esc_url( get_post_type_archive_link( 'review' ) ); ?>">
				<?php esc_html_e( 'All reviews', 'vitalis' ); ?>
				<?php echo vitalis_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div class="v-grid v-grid--4">
			<?php
			$rank = 0;

			while ( $ranked->have_posts() ) :
				$ranked->the_post();
				$rank++;

				vitalis_the_card(
					array(
						'variant' => 'ranked',
						'rank'    => $rank,
						'excerpt' => false,
					)
				);
			endwhile;

			wp_reset_postdata();
			?>
		</div>

		<p class="v-meta" style="margin-top:var(--v-space-5)">
			<?php echo esc_html( vitalis_option( 'affiliate_disclosure', __( 'We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission — this never affects our scoring.', 'vitalis' ) ) ); ?>
			<a href="<?php echo esc_url( home_url( '/affiliate-disclosure/' ) ); ?>"><?php esc_html_e( 'Full disclosure', 'vitalis' ); ?></a>
		</p>
	</div>
</section>
