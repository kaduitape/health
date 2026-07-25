<?php
/**
 * Single article template.
 *
 * Document order is deliberate and matches how a reader assesses a health
 * article: what it is → who is accountable → the short answer → the evidence →
 * the sources → what to read next.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$vitalis_takeaways = vitalis_get_list( 'takeaways' );
	$vitalis_summary   = get_post_meta( get_the_ID(), '_vitalis_summary', true );
	?>

	<div class="v-container">
		<?php vitalis_the_breadcrumbs(); ?>
	</div>

	<article <?php post_class( 'v-article' ); ?>>

		<header class="v-article-header v-container--narrow">
			<?php
			$vitalis_term = vitalis_primary_term();

			if ( $vitalis_term ) :
				?>
				<a class="v-badge" href="<?php echo esc_url( get_term_link( $vitalis_term ) ); ?>"><?php echo esc_html( $vitalis_term->name ); ?></a>
			<?php endif; ?>

			<h1 class="v-article-header__title"><?php the_title(); ?></h1>

			<?php if ( has_excerpt() ) : ?>
				<p class="v-article-header__standfirst"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>

			<?php get_template_part( 'template-parts/content/authorship' ); ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="v-container v-article-hero">
				<div class="v-ratio-16x9 v-rounded">
					<?php
					// Not lazy: this is the LCP element and is preloaded in <head>.
					the_post_thumbnail(
						'vitalis-hero',
						array(
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
				</div>
				<?php if ( wp_get_attachment_caption( get_post_thumbnail_id() ) ) : ?>
					<figcaption class="v-meta" style="margin-top:var(--v-space-3)">
						<?php echo esc_html( wp_get_attachment_caption( get_post_thumbnail_id() ) ); ?>
					</figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="v-container">
			<div class="v-article-grid">

				<?php // ---------- Sticky table of contents ---------- ?>
				<aside class="v-article-rail">
					<?php get_template_part( 'template-parts/content/toc' ); ?>

					<div class="v-share" style="margin-top:var(--v-space-5)">
						<span class="v-share__label"><?php esc_html_e( 'Share', 'vitalis' ); ?></span>
						<?php get_template_part( 'template-parts/content/share' ); ?>
					</div>
				</aside>

				<?php // ---------- Article body ---------- ?>
				<div class="v-article-body" data-article-body>

					<?php get_template_part( 'template-parts/content/evidence-bar' ); ?>

					<?php if ( $vitalis_summary ) : ?>
						<div class="v-summary-box">
							<h2><?php esc_html_e( 'The short answer', 'vitalis' ); ?></h2>
							<p><?php echo esc_html( $vitalis_summary ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( $vitalis_takeaways ) : ?>
						<div class="v-key-takeaways">
							<div class="v-key-takeaways__head">
								<?php echo vitalis_icon( 'sparkle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<h2><?php esc_html_e( 'Key takeaways', 'vitalis' ); ?></h2>
							</div>
							<ul>
								<?php foreach ( $vitalis_takeaways as $vitalis_point ) : ?>
									<li><?php echo esc_html( $vitalis_point ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php get_template_part( 'template-parts/content/toc', 'inline' ); ?>

					<div class="entry-content">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<nav class="v-pagination" aria-label="' . esc_attr__( 'Article pages', 'vitalis' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php get_template_part( 'template-parts/content/recommended' ); ?>
					<?php get_template_part( 'template-parts/content/faq' ); ?>
					<?php get_template_part( 'template-parts/content/references' ); ?>
					<?php get_template_part( 'template-parts/content/disclaimer' ); ?>
					<?php get_template_part( 'template-parts/content/author-bio' ); ?>

				</div>

				<?php // ---------- Optional wide-screen rail ---------- ?>
				<?php if ( is_active_sidebar( 'sidebar-article' ) ) : ?>
					<aside class="v-article-aside">
						<?php dynamic_sidebar( 'sidebar-article' ); ?>
					</aside>
				<?php endif; ?>

			</div>
		</div>
	</article>

	<section class="v-section v-section--sunken">
		<div class="v-container">
			<?php get_template_part( 'template-parts/content/related' ); ?>
		</div>
	</section>

	<section class="v-section">
		<div class="v-container">
			<?php get_template_part( 'template-parts/global/newsletter' ); ?>
		</div>
	</section>

	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="v-container v-container--narrow">';
		comments_template();
		echo '</div>';
	}

endwhile;

get_footer();
