<?php
/**
 * Latest scientific studies, presented as a dated research log.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$studies = new WP_Query(
	array(
		'post_type'      => 'study',
		'posts_per_page' => 5,
		'no_found_rows'  => true,
	)
);

if ( ! $studies->have_posts() ) {
	return;
}
?>
<section class="v-section" aria-labelledby="research-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Research desk', 'vitalis' ); ?></span>
				<h2 id="research-title"><?php esc_html_e( 'Latest scientific studies', 'vitalis' ); ?></h2>
				<p><?php esc_html_e( 'New papers from PubMed, Cochrane and major journals — summarised, with the limitations stated up front.', 'vitalis' ); ?></p>
			</div>
			<a class="v-section-head__link" href="<?php echo esc_url( get_post_type_archive_link( 'study' ) ); ?>">
				<?php esc_html_e( 'Research archive', 'vitalis' ); ?>
				<?php echo vitalis_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div>
			<?php
			while ( $studies->have_posts() ) :
				$studies->the_post();
				$citations = vitalis_get_citations();
				?>
				<article class="v-study v-reveal">
					<div class="v-study__date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></div>
					<div>
						<h3 class="v-study__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="v-meta" style="margin-bottom:var(--v-space-3)"><?php echo esc_html( vitalis_trim( get_the_excerpt(), 28 ) ); ?></p>
						<div class="v-study__journal">
							<?php if ( $citations && $citations[0]['source'] ) : ?>
								<span class="v-badge v-badge--neutral"><?php echo esc_html( $citations[0]['source'] ); ?></span>
							<?php endif; ?>
							<?php $evidence = get_the_terms( get_the_ID(), 'evidence_level' ); ?>
							<?php if ( $evidence && ! is_wp_error( $evidence ) ) : ?>
								<span class="v-badge v-badge--info"><?php echo esc_html( $evidence[0]->name ); ?></span>
							<?php endif; ?>
							<span><?php printf( /* translators: %d: minutes. */ esc_html__( '%d min read', 'vitalis' ), (int) vitalis_reading_time() ); ?></span>
						</div>
					</div>
				</article>
				<?php
			endwhile;

			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
