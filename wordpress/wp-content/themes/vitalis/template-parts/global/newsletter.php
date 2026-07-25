<?php
/**
 * Newsletter capture.
 *
 * Value proposition first, then the field. The consent line is explicit
 * because a health list is subject to GDPR/UK GDPR wherever the reader is.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$action  = vitalis_option( 'newsletter_action', '' );
$compact = isset( $args['compact'] ) ? (bool) $args['compact'] : false;
?>
<section class="v-newsletter<?php echo $compact ? ' v-newsletter--compact' : ''; ?> v-reveal" aria-labelledby="newsletter-title">
	<div class="v-newsletter__grid">
		<div>
			<span class="v-eyebrow" style="color:var(--v-brand-300)"><?php esc_html_e( 'The Evidence Brief', 'vitalis' ); ?></span>
			<h2 id="newsletter-title"><?php esc_html_e( 'What the research actually says — every Thursday', 'vitalis' ); ?></h2>
			<p><?php esc_html_e( 'One email. Three studies that matter, translated into plain English by our nutrition team, with the caveats the headlines leave out.', 'vitalis' ); ?></p>

			<ul class="v-newsletter__points">
				<li><?php echo vitalis_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Written by registered dietitians, reviewed by clinicians', 'vitalis' ); ?></li>
				<li><?php echo vitalis_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'No sponsored content, ever', 'vitalis' ); ?></li>
				<li><?php echo vitalis_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Unsubscribe in one click', 'vitalis' ); ?></li>
			</ul>
		</div>

		<div>
			<form class="v-newsletter__form" action="<?php echo esc_url( $action ? $action : home_url( '/newsletter/' ) ); ?>" method="post">
				<label class="screen-reader-text" for="v-newsletter-email"><?php esc_html_e( 'Email address', 'vitalis' ); ?></label>
				<input type="email" id="v-newsletter-email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'vitalis' ); ?>">
				<button class="v-btn v-btn--light" type="submit"><?php esc_html_e( 'Subscribe free', 'vitalis' ); ?></button>
			</form>

			<p class="v-newsletter__legal">
				<?php
				printf(
					/* translators: 1: privacy policy link, 2: subscriber count. */
					esc_html__( 'By subscribing you agree to our %1$s. Joined by %2$s readers across the US, UK, Canada and Australia.', 'vitalis' ),
					'<a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'privacy policy', 'vitalis' ) . '</a>',
					'<strong>184,000+</strong>'
				);
				?>
			</p>
		</div>
	</div>
</section>
