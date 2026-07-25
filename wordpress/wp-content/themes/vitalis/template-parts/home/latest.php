<?php
/**
 * Latest news: one lead story plus a stacked secondary column, and a trending
 * rail built from the rolling view counter.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$latest = new WP_Query(
	array(
		'post_type'      => array( 'post', 'study' ),
		'posts_per_page' => 5,
		'no_found_rows'  => true,
	)
);

if ( ! $latest->have_posts() ) {
	return;
}

$trending = vitalis_get_trending( 5 );
?>
<section class="v-section v-section--sunken" aria-labelledby="latest-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Newsroom', 'vitalis' ); ?></span>
				<h2 id="latest-title"><?php esc_html_e( 'Latest health news', 'vitalis' ); ?></h2>
			</div>
			<a class="v-section-head__link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
				<?php esc_html_e( 'All news', 'vitalis' ); ?>
				<?php echo vitalis_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div class="v-split">
			<div>
				<?php
				$index = 0;

				while ( $latest->have_posts() ) :
					$latest->the_post();
					$index++;

					if ( 1 === $index ) {
						vitalis_the_card(
							array(
								'variant' => 'lead',
								'size'    => 'vitalis-lead',
							)
						);
					}
				endwhile;
				?>
			</div>

			<div class="v-stack-4">
				<?php
				$latest->rewind_posts();
				$index = 0;

				while ( $latest->have_posts() ) :
					$latest->the_post();
					$index++;

					if ( $index > 1 ) {
						vitalis_the_card(
							array(
								'variant' => 'horizontal',
								'size'    => 'vitalis-thumb',
								'excerpt' => false,
							)
						);
					}
				endwhile;

				wp_reset_postdata();
				?>
			</div>
		</div>

		<?php if ( $trending ) : ?>
			<div style="margin-top:var(--v-space-8)">
				<div class="v-section-head">
					<div>
						<span class="v-eyebrow"><?php esc_html_e( 'Most read this week', 'vitalis' ); ?></span>
						<h2><?php esc_html_e( 'Trending now', 'vitalis' ); ?></h2>
					</div>
				</div>

				<div class="v-picks">
					<?php foreach ( $trending as $rank => $item ) : ?>
						<a class="v-picks__item v-reveal" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
							<span class="v-picks__num"><?php echo esc_html( str_pad( $rank + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span>
								<span class="v-picks__title"><?php echo esc_html( get_the_title( $item ) ); ?></span>
								<span class="v-meta"><?php echo esc_html( vitalis_term_names( $item->ID ) ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
