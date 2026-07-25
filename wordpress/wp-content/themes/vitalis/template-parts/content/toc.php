<?php
/**
 * Sticky table of contents (desktop rail).
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

if ( ! vitalis_has_toc() ) {
	return;
}

$items = vitalis_get_toc();
?>
<nav class="v-toc" data-toc aria-labelledby="v-toc-title">
	<h2 class="v-toc__title" id="v-toc-title"><?php esc_html_e( 'On this page', 'vitalis' ); ?></h2>
	<ol>
		<?php foreach ( $items as $item ) : ?>
			<li<?php echo 3 === $item['level'] ? ' class="is-sub"' : ''; ?>>
				<a href="#<?php echo esc_attr( $item['id'] ); ?>"<?php echo 3 === $item['level'] ? ' style="padding-inline-start:var(--v-space-5)"' : ''; ?>>
					<?php echo esc_html( $item['text'] ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
