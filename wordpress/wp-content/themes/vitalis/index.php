<?php
/**
 * Fallback archive / blog index.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="v-container">
	<?php vitalis_the_breadcrumbs(); ?>

	<header class="v-archive-head">
		<div>
			<span class="v-eyebrow"><?php esc_html_e( 'Newsroom', 'vitalis' ); ?></span>
			<h1><?php echo esc_html( is_home() && ! is_front_page() ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Latest articles', 'vitalis' ) ); ?></h1>
		</div>
		<p class="v-archive-head__count">
			<?php
			printf(
				/* translators: %s: number of articles. */
				esc_html__( '%s articles · all medically reviewed', 'vitalis' ),
				esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
			);
			?>
		</p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="v-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				vitalis_the_card();
			endwhile;
			?>
		</div>

		<?php vitalis_the_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No articles found.', 'vitalis' ); ?></p>
	<?php endif; ?>
</div>

<section class="v-section">
	<div class="v-container">
		<?php get_template_part( 'template-parts/global/newsletter' ); ?>
	</div>
</section>

<?php
get_footer();
