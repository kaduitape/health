<?php
/**
 * Byline block: author, medical reviewer, dates, reading time.
 *
 * Every name links to a full profile page — a byline that cannot be verified
 * is not a trust signal.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$author   = vitalis_get_person( (int) get_post_field( 'post_author' ) );
$reviewer = vitalis_get_reviewer();
?>
<div class="v-authorship">
	<div class="v-authorship__people">
		<?php if ( $author ) : ?>
			<div class="v-byline">
				<img class="v-byline__avatar" src="<?php echo esc_url( $author['avatar'] ); ?>" alt="" width="34" height="34" loading="lazy" decoding="async">
				<span>
					<?php esc_html_e( 'Written by', 'vitalis' ); ?>
					<a class="v-byline__name" href="<?php echo esc_url( $author['url'] ); ?>" rel="author"><?php echo esc_html( $author['name_full'] ); ?></a>
					<?php if ( $author['job_title'] ) : ?>
						<span class="v-byline__role"><?php echo esc_html( $author['job_title'] ); ?></span>
					<?php endif; ?>
				</span>
			</div>
		<?php endif; ?>

		<?php if ( $reviewer ) : ?>
			<div class="v-byline">
				<img class="v-byline__avatar" src="<?php echo esc_url( $reviewer['avatar'] ); ?>" alt="" width="34" height="34" loading="lazy" decoding="async">
				<span>
					<span class="v-verified">
						<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php esc_html_e( 'Medically reviewed by', 'vitalis' ); ?>
					</span>
					<a class="v-byline__name" href="<?php echo esc_url( $reviewer['url'] ); ?>"><?php echo esc_html( $reviewer['name_full'] ); ?></a>
					<?php if ( $reviewer['job_title'] ) : ?>
						<span class="v-byline__role"><?php echo esc_html( $reviewer['job_title'] ); ?></span>
					<?php endif; ?>
				</span>
			</div>
		<?php endif; ?>
	</div>

	<div class="v-authorship__dates">
		<?php vitalis_the_dates(); ?>
		<span><?php echo vitalis_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php printf( /* translators: %d: minutes. */ esc_html__( '%d min read', 'vitalis' ), (int) vitalis_reading_time() ); ?>
		</span>
	</div>
</div>
