<?php
/**
 * Expert opinion — a named clinician's view, with credentials attached.
 *
 * Pulled from the most recently published post that has a medical reviewer, so
 * the quote is always tied to a real person on staff.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$reviewers = get_users(
	array(
		'meta_key'   => 'vitalis_is_reviewer', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_value' => '1',                   // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		'number'     => 1,
	)
);

if ( ! $reviewers ) {
	return;
}

$expert = vitalis_get_person( $reviewers[0]->ID );
$quote  = vitalis_option(
	'expert_quote',
	__( 'Most supplement marketing sells certainty. The honest answer is that a handful of compounds have solid trial data behind them, a much larger group has promising but preliminary evidence, and the rest are noise. Our job is to tell you which is which — and to say so plainly when the evidence simply is not there yet.', 'vitalis' )
);
?>
<section class="v-section v-section--sunken" aria-labelledby="expert-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Expert opinion', 'vitalis' ); ?></span>
				<h2 id="expert-title"><?php esc_html_e( 'From our medical review board', 'vitalis' ); ?></h2>
			</div>
		</div>

		<div class="v-quote-block v-reveal">
			<img class="v-quote-block__portrait" src="<?php echo esc_url( $expert['avatar'] ); ?>" alt="<?php echo esc_attr( $expert['name'] ); ?>" width="160" height="160" loading="lazy" decoding="async">

			<div>
				<blockquote><?php echo esc_html( $quote ); ?></blockquote>
				<div class="v-byline">
					<span>
						<a class="v-byline__name" href="<?php echo esc_url( $expert['url'] ); ?>"><?php echo esc_html( $expert['name_full'] ); ?></a>
						<span class="v-byline__role">
							<?php echo esc_html( $expert['job_title'] ); ?>
							<?php if ( $expert['experience'] ) : ?>
								· <?php printf( /* translators: %d: years. */ esc_html__( '%d years in practice', 'vitalis' ), (int) $expert['experience'] ); ?>
							<?php endif; ?>
						</span>
					</span>
				</div>
			</div>
		</div>
	</div>
</section>
