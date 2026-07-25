<?php
/**
 * Author biography shown at the end of every article.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$author = vitalis_get_person( (int) get_post_field( 'post_author' ) );

if ( ! $author ) {
	return;
}
?>
<aside class="v-author-bio" aria-labelledby="author-bio-title">
	<img class="v-author-bio__photo" src="<?php echo esc_url( $author['avatar'] ); ?>" alt="<?php echo esc_attr( $author['name'] ); ?>" width="96" height="96" loading="lazy" decoding="async">

	<div>
		<h2 class="v-author-bio__name" id="author-bio-title"><?php echo esc_html( $author['name_full'] ); ?></h2>

		<?php if ( $author['job_title'] || $author['experience'] ) : ?>
			<span class="v-author-bio__cred">
				<?php echo esc_html( $author['job_title'] ); ?>
				<?php if ( $author['experience'] ) : ?>
					· <?php printf( /* translators: %d: years. */ esc_html__( '%d years of practice', 'vitalis' ), (int) $author['experience'] ); ?>
				<?php endif; ?>
			</span>
		<?php endif; ?>

		<?php if ( $author['bio'] ) : ?>
			<p class="v-author-bio__text"><?php echo esc_html( $author['bio'] ); ?></p>
		<?php endif; ?>

		<?php if ( $author['certifications'] ) : ?>
			<div class="v-row" style="margin-bottom:var(--v-space-3)">
				<?php foreach ( $author['certifications'] as $certification ) : ?>
					<span class="v-badge v-badge--neutral"><?php echo esc_html( $certification ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="v-author-bio__links">
			<a href="<?php echo esc_url( $author['url'] ); ?>"><?php esc_html_e( 'All articles by this author', 'vitalis' ); ?></a>
			<?php if ( $author['linkedin'] ) : ?>
				<a href="<?php echo esc_url( $author['linkedin'] ); ?>" rel="noopener nofollow" target="_blank"><?php esc_html_e( 'LinkedIn', 'vitalis' ); ?></a>
			<?php endif; ?>
			<?php if ( $author['orcid'] ) : ?>
				<a href="<?php echo esc_url( $author['orcid'] ); ?>" rel="noopener nofollow" target="_blank"><?php esc_html_e( 'Published research', 'vitalis' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</aside>
