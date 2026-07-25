<?php
/**
 * FAQ accordion. Emitted as FAQPage schema by inc/schema.php.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$faq = vitalis_get_faq();

if ( ! $faq ) {
	return;
}
?>
<section class="v-faq" aria-labelledby="faq-title">
	<h2 id="faq-title"><?php esc_html_e( 'Frequently asked questions', 'vitalis' ); ?></h2>

	<?php foreach ( $faq as $index => $pair ) : ?>
		<?php $panel_id = 'faq-panel-' . $index; ?>
		<div class="v-faq__item">
			<h3 style="margin:0">
				<button
					class="v-faq__q"
					type="button"
					data-accordion-trigger
					aria-expanded="false"
					aria-controls="<?php echo esc_attr( $panel_id ); ?>"
				>
					<span><?php echo esc_html( $pair['q'] ); ?></span>
					<span class="v-faq__chev"><?php echo vitalis_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</h3>
			<div class="v-faq__a" id="<?php echo esc_attr( $panel_id ); ?>">
				<div><p><?php echo esc_html( $pair['a'] ); ?></p></div>
			</div>
		</div>
	<?php endforeach; ?>
</section>
