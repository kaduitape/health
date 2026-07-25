<?php
/**
 * Search overlay. Opened from the header button or the "/" shortcut.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$vitalis_popular = get_terms(
	array(
		'taxonomy'   => 'topic',
		'number'     => 8,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
	)
);
?>
<div class="v-search" data-search aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search the site', 'vitalis' ); ?>">
	<div class="v-search__panel">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="v-search-field"><?php esc_html_e( 'Search for:', 'vitalis' ); ?></label>
			<div class="v-search__field">
				<?php echo vitalis_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<input
					type="search"
					id="v-search-field"
					name="s"
					value="<?php echo esc_attr( get_search_query() ); ?>"
					placeholder="<?php esc_attr_e( 'Search nutrition, supplements, conditions…', 'vitalis' ); ?>"
					autocomplete="off"
				>
				<button class="v-icon-btn" type="button" data-search-close aria-label="<?php esc_attr_e( 'Close search', 'vitalis' ); ?>">
					<?php echo vitalis_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</form>

		<?php if ( $vitalis_popular && ! is_wp_error( $vitalis_popular ) ) : ?>
			<p class="v-search__hint"><?php esc_html_e( 'Popular topics', 'vitalis' ); ?></p>
			<div class="v-row">
				<?php foreach ( $vitalis_popular as $vitalis_term ) : ?>
					<a class="v-chip" href="<?php echo esc_url( get_term_link( $vitalis_term ) ); ?>"><?php echo esc_html( $vitalis_term->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
