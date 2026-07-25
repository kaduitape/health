<?php
/**
 * Share controls. Native share where available, explicit networks otherwise.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$url   = rawurlencode( get_permalink() );
$title = rawurlencode( get_the_title() );
?>
<a href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $url ); ?>&text=<?php echo esc_attr( $title ); ?>" rel="noopener nofollow" target="_blank" aria-label="<?php esc_attr_e( 'Share on X', 'vitalis' ); ?>">
	<?php echo vitalis_icon( 'twitter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</a>
<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $url ); ?>" rel="noopener nofollow" target="_blank" aria-label="<?php esc_attr_e( 'Share on Facebook', 'vitalis' ); ?>">
	<?php echo vitalis_icon( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</a>
<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $url ); ?>" rel="noopener nofollow" target="_blank" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'vitalis' ); ?>">
	<?php echo vitalis_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</a>
<button type="button" data-share-native data-copied-label="<?php esc_attr_e( 'Link copied', 'vitalis' ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'vitalis' ); ?>">
	<?php echo vitalis_icon( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>
