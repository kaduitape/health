<?php
/**
 * Home hero.
 *
 * Leads with the publication's promise and its verification model rather than
 * a product offer — the first screen has to establish why this source can be
 * trusted before it asks for anything.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$lead = get_posts(
	array(
		'post_type'      => array( 'post', 'review' ),
		'posts_per_page' => 1,
		'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	)
);
?>
<section class="v-hero" aria-labelledby="hero-title">
	<div class="v-container">
		<div class="v-hero__grid">

			<div>
				<span class="v-badge v-badge--info">
					<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'Reviewed by licensed clinicians', 'vitalis' ); ?>
				</span>

				<h1 class="v-hero__title" id="hero-title">
					<?php esc_html_e( 'Health advice you can', 'vitalis' ); ?> <em><?php esc_html_e( 'actually verify', 'vitalis' ); ?></em>
				</h1>

				<p class="v-hero__lede">
					<?php esc_html_e( 'Nutrition, supplements and healthy living, written by registered dietitians, checked line by line against peer-reviewed research, and signed off by practising clinicians. Every source is linked. Every update is dated.', 'vitalis' ); ?>
				</p>

				<div class="v-hero__actions">
					<a class="v-btn v-btn--lg" href="<?php echo esc_url( home_url( '/topics/nutrition/' ) ); ?>">
						<?php esc_html_e( 'Start with nutrition', 'vitalis' ); ?>
						<?php echo vitalis_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a class="v-btn v-btn--lg v-btn--secondary" href="<?php echo esc_url( home_url( '/medical-review-process/' ) ); ?>">
						<?php esc_html_e( 'How we review', 'vitalis' ); ?>
					</a>
				</div>

				<dl class="v-stats">
					<div>
						<dd class="v-stats__value"><span data-count-to="2400" data-count-suffix="+">0</span></dd>
						<dt class="v-stats__label"><?php esc_html_e( 'Articles reviewed', 'vitalis' ); ?></dt>
					</div>
					<div>
						<dd class="v-stats__value"><span data-count-to="38">0</span></dd>
						<dt class="v-stats__label"><?php esc_html_e( 'Clinical reviewers', 'vitalis' ); ?></dt>
					</div>
					<div>
						<dd class="v-stats__value"><span data-count-to="19400" data-count-suffix="+">0</span></dd>
						<dt class="v-stats__label"><?php esc_html_e( 'Studies cited', 'vitalis' ); ?></dt>
					</div>
					<div>
						<dd class="v-stats__value"><span data-count-to="4.9">0</span><small>/5</small></dd>
						<dt class="v-stats__label"><?php esc_html_e( 'Reader trust score', 'vitalis' ); ?></dt>
					</div>
				</dl>
			</div>

			<div class="v-hero__media">
				<div class="v-hero__frame">
					<?php
					if ( $lead ) {
						echo vitalis_thumbnail( $lead[0]->ID, 'vitalis-portrait', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo vitalis_placeholder_image( 'vitalis-portrait' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>

				<div class="v-hero__float">
					<?php echo vitalis_icon( 'flask' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div>
						<strong><?php esc_html_e( 'Independently tested', 'vitalis' ); ?></strong>
						<div class="v-meta"><?php esc_html_e( 'Third-party lab results published in full', 'vitalis' ); ?></div>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>
