<?php
/**
 * Comments.
 *
 * Moderated: health discussions attract unqualified advice, so the form makes
 * the moderation policy explicit rather than burying it.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section class="v-comments" id="comments" aria-labelledby="comments-title">
	<?php if ( have_comments() ) : ?>
		<h2 id="comments-title">
			<?php
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'vitalis' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="v-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size'=> 44,
				)
			);
			?>
		</ol>

		<?php the_comments_pagination( array( 'class' => 'v-pagination' ) ); ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => __( 'Join the discussion', 'vitalis' ),
			'comment_notes_before' => '<p class="v-meta">' . esc_html__( 'Comments are moderated. We remove medical advice from unverified accounts, and we do not publish product promotion.', 'vitalis' ) . '</p>',
			'class_submit'         => 'v-btn',
		)
	);
	?>
</section>
