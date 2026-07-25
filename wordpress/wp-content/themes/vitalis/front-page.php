<?php
/**
 * Home page.
 *
 * Composed entirely of template parts so the running order can be changed
 * without touching markup. The sequence below is deliberate: credibility
 * (hero + trust), then breadth (topics), then depth (news, features, research),
 * then commerce (rankings, reviews), then relationship (newsletter).
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php get_template_part( 'template-parts/home/hero' ); ?>
<?php get_template_part( 'template-parts/home/ticker' ); ?>

<section class="v-section" aria-labelledby="topics-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Start here', 'vitalis' ); ?></span>
				<h2 id="topics-title"><?php esc_html_e( 'Explore by topic', 'vitalis' ); ?></h2>
				<p><?php esc_html_e( 'Every topic hub is maintained by a named editor and re-reviewed on a fixed schedule.', 'vitalis' ); ?></p>
			</div>
			<a class="v-section-head__link" href="<?php echo esc_url( home_url( '/topics/' ) ); ?>">
				<?php esc_html_e( 'All topics', 'vitalis' ); ?>
				<?php echo vitalis_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<?php get_template_part( 'template-parts/home/categories' ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/home/latest' ); ?>
<?php get_template_part( 'template-parts/home/editors-picks' ); ?>
<?php get_template_part( 'template-parts/home/rankings' ); ?>
<?php get_template_part( 'template-parts/home/research' ); ?>
<?php get_template_part( 'template-parts/home/expert-opinion' ); ?>
<?php get_template_part( 'template-parts/home/video' ); ?>
<?php get_template_part( 'template-parts/home/testimonials' ); ?>

<section class="v-section">
	<div class="v-container">
		<?php get_template_part( 'template-parts/global/newsletter' ); ?>
	</div>
</section>

<?php
get_footer();
