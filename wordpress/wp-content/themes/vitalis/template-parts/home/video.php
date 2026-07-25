<?php
/**
 * Video section.
 *
 * Renders a facade: poster image plus a play button. The real player is only
 * injected on click, which keeps third-party JavaScript off the critical path
 * and protects INP.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$embed = vitalis_option( 'featured_video_url', '' );
?>
<section class="v-section" aria-labelledby="video-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Watch', 'vitalis' ); ?></span>
				<h2 id="video-title"><?php esc_html_e( 'Inside our testing lab', 'vitalis' ); ?></h2>
				<p><?php esc_html_e( 'How we buy, blind-code and lab-test every supplement we score.', 'vitalis' ); ?></p>
			</div>
		</div>

		<div class="v-video v-reveal"<?php echo $embed ? ' data-video-embed="' . esc_url( $embed ) . '" data-video-title="' . esc_attr__( 'Inside our testing lab', 'vitalis' ) . '"' : ''; ?>>
			<?php echo vitalis_placeholder_image( 'vitalis-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<button class="v-video__play" type="button" aria-label="<?php esc_attr_e( 'Play video: inside our testing lab', 'vitalis' ); ?>">
				<span><?php echo vitalis_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</button>
			<span class="v-video__caption"><?php esc_html_e( '6:24 · Methodology', 'vitalis' ); ?></span>
		</div>
	</div>
</section>
