<?php
/**
 * Recommended products.
 *
 * Placed after the evidence, never before it: the reader has the science first
 * and the recommendation second. Each card states the score, the price and the
 * disclosure inline — no hidden monetisation.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$products = vitalis_get_recommended_products( get_the_ID(), 1 );

if ( ! $products ) {
	return;
}

foreach ( $products as $product ) :
	$score = get_post_meta( $product->ID, '_vitalis_score', true );
	$price = get_post_meta( $product->ID, '_vitalis_price', true );
	$brand = get_post_meta( $product->ID, '_vitalis_brand', true );
	$url   = get_post_meta( $product->ID, '_vitalis_affiliate_url', true );
	?>
	<aside class="v-cta-card" aria-label="<?php esc_attr_e( 'Editor recommendation', 'vitalis' ); ?>">
		<?php echo vitalis_thumbnail( $product->ID, 'vitalis-square', array( 'class' => 'v-cta-card__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<div>
			<span class="v-badge v-badge--editors"><?php esc_html_e( "Editor's pick", 'vitalis' ); ?></span>
			<h3 class="v-cta-card__title" style="margin-top:var(--v-space-3)"><?php echo esc_html( get_the_title( $product ) ); ?></h3>
			<p class="v-cta-card__desc"><?php echo esc_html( vitalis_trim( get_the_excerpt( $product ), 28 ) ); ?></p>
			<div class="v-cta-card__meta">
				<?php if ( $score ) : ?>
					<span><strong><?php echo esc_html( $score ); ?>/10</strong> <?php esc_html_e( 'tested score', 'vitalis' ); ?></span>
				<?php endif; ?>
				<?php if ( $brand ) : ?>
					<span><?php echo esc_html( $brand ); ?></span>
				<?php endif; ?>
				<?php if ( $price ) : ?>
					<span><?php echo esc_html( $price ); ?></span>
				<?php endif; ?>
			</div>
		</div>

		<div class="v-cta-card__action">
			<a class="v-btn" href="<?php echo esc_url( get_permalink( $product ) ); ?>"><?php esc_html_e( 'Read the full review', 'vitalis' ); ?></a>
			<?php if ( $url ) : ?>
				<a class="v-btn v-btn--secondary v-btn--sm" href="<?php echo esc_url( $url ); ?>" rel="sponsored nofollow noopener" target="_blank" data-affiliate="1">
					<?php esc_html_e( 'Check current price', 'vitalis' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<p class="v-cta-card__disclosure">
			<?php echo esc_html( vitalis_option( 'affiliate_disclosure', __( 'We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission — this never affects our scoring.', 'vitalis' ) ) ); ?>
		</p>
	</aside>
	<?php
endforeach;
