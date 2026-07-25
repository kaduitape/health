<?php
/**
 * 404 template.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="v-container v-404">
	<p class="v-404__code">404</p>
	<h1><?php esc_html_e( 'That page has moved on', 'vitalis' ); ?></h1>
	<p class="v-lede v-mx-auto" style="margin-bottom:var(--v-space-6)">
		<?php esc_html_e( 'We retire articles that are no longer supported by current evidence. Search for the topic instead — it may have been replaced by an updated review.', 'vitalis' ); ?>
	</p>

	<div style="max-width:560px;margin-inline:auto">
		<?php get_search_form(); ?>
	</div>

	<div class="v-row" style="justify-content:center;margin-top:var(--v-space-6)">
		<a class="v-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'vitalis' ); ?></a>
		<a class="v-btn v-btn--secondary" href="<?php echo esc_url( home_url( '/topics/' ) ); ?>"><?php esc_html_e( 'Browse topics', 'vitalis' ); ?></a>
	</div>
</div>

<?php
get_footer();
