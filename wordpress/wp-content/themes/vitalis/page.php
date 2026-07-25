<?php
/**
 * Default page template.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="v-page-hero">
		<div class="v-page-hero__inner">
			<?php vitalis_the_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="v-container">
		<div class="v-doc">
			<aside class="v-article-rail">
				<?php get_template_part( 'template-parts/content/toc' ); ?>
			</aside>

			<div class="v-doc__body entry-content" data-article-body>
				<span class="v-doc__updated">
					<?php echo vitalis_icon( 'refresh' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php printf( /* translators: %s: date. */ esc_html__( 'Last updated %s', 'vitalis' ), esc_html( get_the_modified_date( 'F j, Y' ) ) ); ?>
				</span>

				<?php the_content(); ?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
