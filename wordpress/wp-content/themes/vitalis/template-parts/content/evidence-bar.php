<?php
/**
 * Evidence status strip.
 *
 * States, in one glance: has a clinician signed this off, when was it last
 * reviewed, how many sources back it, and how strong that evidence is.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$reviewer  = vitalis_get_reviewer();
$checker   = vitalis_get_fact_checker();
$citations = vitalis_get_citations();
$reviewed  = get_post_meta( get_the_ID(), '_vitalis_reviewed_date', true );
$evidence  = get_the_terms( get_the_ID(), 'evidence_level' );

if ( ! $reviewer && ! $citations && ! $checker ) {
	return;
}
?>
<div class="v-evidence-bar">
	<?php if ( $reviewer ) : ?>
		<span class="v-evidence-bar__item">
			<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>
				<?php esc_html_e( 'Medically reviewed by', 'vitalis' ); ?>
				<strong><?php echo esc_html( $reviewer['name_full'] ); ?></strong>
				<?php if ( $reviewed ) : ?>
					· <?php echo esc_html( date_i18n( 'M Y', strtotime( $reviewed ) ) ); ?>
				<?php endif; ?>
			</span>
		</span>
	<?php endif; ?>

	<?php if ( $checker ) : ?>
		<span class="v-evidence-bar__item">
			<?php echo vitalis_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Fact-checked by', 'vitalis' ); ?> <strong><?php echo esc_html( $checker['name'] ); ?></strong></span>
		</span>
	<?php endif; ?>

	<?php if ( $citations ) : ?>
		<span class="v-evidence-bar__item">
			<?php echo vitalis_icon( 'flask' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>
				<a href="#references">
					<?php
					printf(
						/* translators: %d: number of sources. */
						esc_html( _n( '%d peer-reviewed source', '%d peer-reviewed sources', count( $citations ), 'vitalis' ) ),
						count( $citations )
					);
					?>
				</a>
			</span>
		</span>
	<?php endif; ?>

	<?php if ( $evidence && ! is_wp_error( $evidence ) ) : ?>
		<span class="v-evidence-bar__item">
			<?php echo vitalis_icon( 'target' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Evidence:', 'vitalis' ); ?> <strong><?php echo esc_html( $evidence[0]->name ); ?></strong></span>
		</span>
	<?php endif; ?>
</div>
