<?php
/**
 * Collapsible table of contents shown inside the article flow on mobile.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

if ( ! vitalis_has_toc() ) {
	return;
}

$items = vitalis_get_toc();
?>
<nav class="v-toc v-toc--inline" aria-label="<?php esc_attr_e( 'Table of contents', 'vitalis' ); ?>">
	<button class="v-toc__title" type="button" data-toc-toggle aria-expanded="false">
		<?php esc_html_e( 'On this page', 'vitalis' ); ?>
		<?php echo vitalis_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
	<ol hidden>
		<?php foreach ( $items as $item ) : ?>
			<li><a href="#<?php echo esc_attr( $item['id'] ); ?>"<?php echo 3 === $item['level'] ? ' style="padding-inline-start:var(--v-space-5)"' : ''; ?>><?php echo esc_html( $item['text'] ); ?></a></li>
		<?php endforeach; ?>
	</ol>
</nav>
