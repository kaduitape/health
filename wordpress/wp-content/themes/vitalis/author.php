<?php
/**
 * Author archive — a full professional profile, not just a post list.
 *
 * This page is where Google (and a cautious reader) verifies that the byline
 * belongs to a real, qualified person, so credentials, education and areas of
 * expertise come before the article list.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

$person = vitalis_get_person( get_queried_object_id() );
?>
<div class="v-page-hero">
	<div class="v-page-hero__inner">
		<?php vitalis_the_breadcrumbs(); ?>

		<div class="v-quote-block" style="align-items:start">
			<img class="v-quote-block__portrait" src="<?php echo esc_url( $person['avatar'] ); ?>" alt="<?php echo esc_attr( $person['name'] ); ?>" width="160" height="160" fetchpriority="high" decoding="async">

			<div>
				<h1 style="margin-bottom:var(--v-space-2)"><?php echo esc_html( $person['name_full'] ); ?></h1>

				<?php if ( $person['job_title'] ) : ?>
					<p class="v-eyebrow" style="margin-bottom:var(--v-space-4)"><?php echo esc_html( $person['job_title'] ); ?></p>
				<?php endif; ?>

				<?php if ( $person['is_reviewer'] ) : ?>
					<span class="v-badge v-badge--info">
						<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php esc_html_e( 'Medical review board', 'vitalis' ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $person['bio'] ) : ?>
					<p style="margin-top:var(--v-space-4)"><?php echo esc_html( $person['bio'] ); ?></p>
				<?php endif; ?>

				<div class="v-row" style="margin-top:var(--v-space-4)">
					<?php foreach ( $person['specialties'] as $specialty ) : ?>
						<span class="v-chip"><?php echo esc_html( $specialty ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="v-container v-section">
	<div class="v-grid v-grid--2" style="margin-bottom:var(--v-space-8)">
		<?php if ( $person['degrees'] ) : ?>
			<div class="v-key-takeaways">
				<div class="v-key-takeaways__head">
					<?php echo vitalis_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h2><?php esc_html_e( 'Education', 'vitalis' ); ?></h2>
				</div>
				<ul>
					<?php foreach ( $person['degrees'] as $degree ) : ?>
						<li><?php echo esc_html( $degree ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( $person['certifications'] || $person['license'] ) : ?>
			<div class="v-key-takeaways">
				<div class="v-key-takeaways__head">
					<?php echo vitalis_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h2><?php esc_html_e( 'Credentials', 'vitalis' ); ?></h2>
				</div>
				<ul>
					<?php foreach ( $person['certifications'] as $certification ) : ?>
						<li><?php echo esc_html( $certification ); ?></li>
					<?php endforeach; ?>
					<?php if ( $person['license'] ) : ?>
						<li><?php printf( /* translators: %s: licence number. */ esc_html__( 'Licence / registration: %s', 'vitalis' ), esc_html( $person['license'] ) ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<div class="v-section-head">
		<div>
			<span class="v-eyebrow"><?php esc_html_e( 'Published work', 'vitalis' ); ?></span>
			<h2>
				<?php
				printf(
					/* translators: %s: author first name. */
					esc_html__( 'Articles by %s', 'vitalis' ),
					esc_html( $person['name'] )
				);
				?>
			</h2>
		</div>
	</div>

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
	<?php endif; ?>
</div>

<?php
get_footer();
