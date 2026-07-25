<?php
/**
 * Article card — the atom of every listing on the site.
 *
 * Args are passed via vitalis_the_card() and read from the `vitalis_card_args`
 * query var so the part stays usable from any loop.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	get_query_var( 'vitalis_card_args' ),
	array(
		'variant' => '',
		'rank'    => 0,
		'excerpt' => true,
		'size'    => 'vitalis-card',
		'reveal'  => true,
	)
);

$classes = array( 'v-card' );

if ( $args['variant'] ) {
	$classes[] = 'v-card--' . $args['variant'];
}

if ( $args['reveal'] ) {
	$classes[] = 'v-reveal';
}

$is_review = 'review' === get_post_type();
$score     = $is_review ? get_post_meta( get_the_ID(), '_vitalis_score', true ) : '';
?>
<article <?php post_class( implode( ' ', $classes ) ); ?>>

	<?php if ( $args['rank'] ) : ?>
		<div class="v-card__rank" aria-hidden="true"><?php echo esc_html( $args['rank'] ); ?></div>
	<?php endif; ?>

	<div class="v-card__badges">
		<?php if ( $is_review && $score ) : ?>
			<span class="v-badge v-badge--solid">
				<?php echo vitalis_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo esc_html( $score ); ?>/10
			</span>
		<?php endif; ?>

		<?php if ( vitalis_get_reviewer() ) : ?>
			<span class="v-badge v-badge--info">
				<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Reviewed', 'vitalis' ); ?>
			</span>
		<?php endif; ?>
	</div>

	<div class="v-card__media">
		<?php echo vitalis_thumbnail( get_the_ID(), $args['size'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<div class="v-card__body">
		<?php vitalis_the_eyebrow(); ?>

		<h3 class="v-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

		<?php if ( $args['excerpt'] ) : ?>
			<p class="v-card__excerpt"><?php echo esc_html( vitalis_trim( get_the_excerpt(), 22 ) ); ?></p>
		<?php endif; ?>

		<div class="v-card__footer">
			<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
			<span aria-hidden="true">·</span>
			<?php
			printf(
				/* translators: %d: minutes. */
				esc_html__( '%d min read', 'vitalis' ),
				(int) vitalis_reading_time()
			);
			?>
		</div>
	</div>
</article>
