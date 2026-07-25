<?php
/**
 * Archive template — topics, categories, tags, post types, dates.
 *
 * Topic archives double as pillar pages, so the term description is treated as
 * editorial copy rather than metadata.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

$term = is_tax() || is_category() || is_tag() ? get_queried_object() : null;
?>
<div class="v-page-hero">
	<div class="v-page-hero__inner">
		<?php vitalis_the_breadcrumbs(); ?>

		<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>

		<?php if ( $term && $term->description ) : ?>
			<p><?php echo esc_html( $term->description ); ?></p>
		<?php endif; ?>

		<div class="v-page-hero__meta">
			<span>
				<?php
				printf(
					/* translators: %s: article count. */
					esc_html__( '%s articles', 'vitalis' ),
					esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
				);
				?>
			</span>
			<span><?php esc_html_e( 'Reviewed by our medical team', 'vitalis' ); ?></span>
			<span><?php printf( esc_html__( 'Last updated %s', 'vitalis' ), esc_html( get_the_modified_date( 'F Y' ) ) ); ?></span>
		</div>
	</div>
</div>

<div class="v-container">
	<?php
	// Sibling topics act as a filter rail and spread link equity across the cluster.
	if ( $term && 'topic' === $term->taxonomy ) :
		$siblings = get_terms(
			array(
				'taxonomy'   => 'topic',
				'parent'     => $term->parent,
				'hide_empty' => true,
			)
		);

		if ( ! is_wp_error( $siblings ) && count( $siblings ) > 1 ) :
			?>
			<nav class="v-filter-rail" aria-label="<?php esc_attr_e( 'Related topics', 'vitalis' ); ?>">
				<?php foreach ( $siblings as $sibling ) : ?>
					<a class="v-chip<?php echo $sibling->term_id === $term->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $sibling ) ); ?>">
						<?php echo esc_html( $sibling->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
			<?php
		endif;
	endif;
	?>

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
		<p style="margin-top:var(--v-space-6)"><?php esc_html_e( 'Nothing published in this section yet.', 'vitalis' ); ?></p>
	<?php endif; ?>
</div>

<section class="v-section">
	<div class="v-container">
		<?php get_template_part( 'template-parts/global/newsletter' ); ?>
	</div>
</section>

<?php
get_footer();
