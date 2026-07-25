<?php
/**
 * Search results.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="v-page-hero">
	<div class="v-page-hero__inner">
		<?php vitalis_the_breadcrumbs(); ?>
		<h1>
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Results for “%s”', 'vitalis' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p>
			<?php
			printf(
				/* translators: %s: result count. */
				esc_html__( '%s matching articles, reviews and research digests.', 'vitalis' ),
				esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
			);
			?>
		</p>
	</div>
</div>

<div class="v-container" style="padding-top:var(--v-space-7)">
	<?php get_search_form(); ?>

	<?php if ( have_posts() ) : ?>
		<div class="v-grid" style="margin-top:var(--v-space-6)">
			<?php
			while ( have_posts() ) :
				the_post();
				vitalis_the_card();
			endwhile;
			?>
		</div>

		<?php vitalis_the_pagination(); ?>
	<?php else : ?>
		<div style="margin-top:var(--v-space-6);max-width:60ch">
			<h2><?php esc_html_e( 'No matches', 'vitalis' ); ?></h2>
			<p class="v-text-muted"><?php esc_html_e( 'Try a broader term — for example “magnesium” rather than “magnesium glycinate for sleep quality”.', 'vitalis' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
