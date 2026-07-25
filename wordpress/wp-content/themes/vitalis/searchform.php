<?php
/**
 * Search form.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="v-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Search for:', 'vitalis' ); ?></label>
	<div class="v-search__field">
		<?php echo vitalis_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<input type="search" id="<?php echo esc_attr( $id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search nutrition, supplements, conditions…', 'vitalis' ); ?>">
		<button class="v-btn v-btn--sm" type="submit"><?php esc_html_e( 'Search', 'vitalis' ); ?></button>
	</div>
</form>
