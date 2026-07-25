<?php
/**
 * Template Name: Meet our experts
 *
 * Editorial masthead: every writer and clinical reviewer, with credentials.
 * This is the single most important trust page on a YMYL site — it is what a
 * quality rater opens first.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

get_header();

$reviewers = get_users(
	array(
		'meta_key'   => 'vitalis_is_reviewer', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_value' => '1',                   // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		'orderby'    => 'display_name',
	)
);

$writers = get_users(
	array(
		'capability' => 'edit_posts',
		'orderby'    => 'display_name',
	)
);

// Writers who are not on the review board.
$reviewer_ids = wp_list_pluck( $reviewers, 'ID' );
$writers      = array_filter(
	$writers,
	function ( $user ) use ( $reviewer_ids ) {
		return ! in_array( $user->ID, $reviewer_ids, true );
	}
);

/**
 * Render one expert card.
 *
 * @param WP_User $user User object.
 * @return void
 */
function vitalis_render_expert_card( $user ) {
	$person = vitalis_get_person( $user->ID );
	?>
	<article class="v-expert v-reveal">
		<img class="v-expert__photo" src="<?php echo esc_url( $person['avatar'] ); ?>" alt="<?php echo esc_attr( $person['name'] ); ?>" width="96" height="96" loading="lazy" decoding="async">
		<h3 class="v-expert__name"><a href="<?php echo esc_url( $person['url'] ); ?>" style="text-decoration:none;color:inherit"><?php echo esc_html( $person['name_full'] ); ?></a></h3>
		<span class="v-expert__cred"><?php echo esc_html( $person['job_title'] ); ?></span>
		<?php if ( $person['bio'] ) : ?>
			<p class="v-expert__bio"><?php echo esc_html( $person['bio'] ); ?></p>
		<?php endif; ?>
		<div class="v-expert__tags">
			<?php foreach ( array_slice( $person['specialties'], 0, 3 ) as $specialty ) : ?>
				<span class="v-badge v-badge--neutral"><?php echo esc_html( $specialty ); ?></span>
			<?php endforeach; ?>
		</div>
	</article>
	<?php
}

while ( have_posts() ) :
	the_post();
	?>
	<div class="v-page-hero">
		<div class="v-page-hero__inner">
			<?php vitalis_the_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Every article on this site is written by a qualified nutrition professional and reviewed by a licensed clinician. These are the people accountable for what you read here.', 'vitalis' ) ); ?></p>
		</div>
	</div>

	<div class="v-container v-section">
		<div class="entry-content" style="max-width:var(--v-measure);margin-bottom:var(--v-space-8)">
			<?php the_content(); ?>
		</div>

		<?php if ( $reviewers ) : ?>
			<div class="v-section-head">
				<div>
					<span class="v-eyebrow"><?php esc_html_e( 'Clinical oversight', 'vitalis' ); ?></span>
					<h2><?php esc_html_e( 'Medical review board', 'vitalis' ); ?></h2>
					<p><?php esc_html_e( 'Licensed physicians, registered dietitians and pharmacists who sign off our health content.', 'vitalis' ); ?></p>
				</div>
			</div>

			<div class="v-expertise-grid" style="margin-bottom:var(--v-space-9)">
				<?php foreach ( $reviewers as $user ) : ?>
					<?php vitalis_render_expert_card( $user ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $writers ) : ?>
			<div class="v-section-head">
				<div>
					<span class="v-eyebrow"><?php esc_html_e( 'Newsroom', 'vitalis' ); ?></span>
					<h2><?php esc_html_e( 'Writers and editors', 'vitalis' ); ?></h2>
				</div>
			</div>

			<div class="v-expertise-grid">
				<?php foreach ( $writers as $user ) : ?>
					<?php vitalis_render_expert_card( $user ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
