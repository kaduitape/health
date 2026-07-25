<?php
/**
 * Reader testimonials.
 *
 * Real, attributed reader feedback — never invented, and never framed as a
 * health outcome claim.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$testimonials = apply_filters(
	'vitalis_testimonials',
	array(
		array(
			'quote' => __( 'The only health site I have found that tells me when the evidence is weak. The "what we still do not know" section at the end of every article changed how I read nutrition news.', 'vitalis' ),
			'name'  => __( 'Danielle R.', 'vitalis' ),
			'role'  => __( 'Reader, Portland, OR', 'vitalis' ),
		),
		array(
			'quote' => __( 'I send these articles to my patients instead of writing handouts. The citations are current and the reading level is right for a general audience.', 'vitalis' ),
			'name'  => __( 'Dr. Marcus Feld', 'vitalis' ),
			'role'  => __( 'Family physician, Manchester, UK', 'vitalis' ),
		),
		array(
			'quote' => __( 'Their magnesium review saved me from a product with a third of the dose on the label. The lab results were right there in the article.', 'vitalis' ),
			'name'  => __( 'Aroha T.', 'vitalis' ),
			'role'  => __( 'Reader, Brisbane, AU', 'vitalis' ),
		),
	)
);
?>
<section class="v-section v-section--sunken" aria-labelledby="testimonials-title">
	<div class="v-container">
		<div class="v-section-head">
			<div>
				<span class="v-eyebrow"><?php esc_html_e( 'Reader trust', 'vitalis' ); ?></span>
				<h2 id="testimonials-title"><?php esc_html_e( 'What readers tell us', 'vitalis' ); ?></h2>
			</div>
		</div>

		<div class="v-grid">
			<?php foreach ( $testimonials as $testimonial ) : ?>
				<figure class="v-testimonial v-reveal">
					<?php echo vitalis_icon( 'quote', 'v-text-accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<blockquote><?php echo esc_html( $testimonial['quote'] ); ?></blockquote>
					<figcaption class="v-testimonial__person">
						<div>
							<strong><?php echo esc_html( $testimonial['name'] ); ?></strong>
							<span><?php echo esc_html( $testimonial['role'] ); ?></span>
						</div>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
