<?php
/**
 * Scientific references.
 *
 * Sources are labelled by publisher (NIH, PubMed, WHO…) because the label is
 * what a reader scans for when judging whether a health claim is grounded.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$citations = vitalis_get_citations();

if ( ! $citations ) {
	return;
}
?>
<section class="v-references" id="references" aria-labelledby="references-title">
	<div class="v-references__head">
		<h2 id="references-title"><?php esc_html_e( 'Sources', 'vitalis' ); ?></h2>
		<p><?php esc_html_e( 'Every claim in this article is supported by peer-reviewed research or a recognised health authority.', 'vitalis' ); ?></p>
	</div>

	<ol>
		<?php foreach ( $citations as $citation ) : ?>
			<li>
				<?php if ( $citation['url'] ) : ?>
					<a href="<?php echo esc_url( $citation['url'] ); ?>" rel="noopener nofollow" target="_blank">
						<cite><?php echo esc_html( $citation['title'] ); ?></cite>
					</a>
				<?php else : ?>
					<cite><?php echo esc_html( $citation['title'] ); ?></cite>
				<?php endif; ?>

				<?php if ( $citation['source'] ) : ?>
					<span class="v-references__source"><?php echo esc_html( $citation['source'] ); ?></span>
				<?php endif; ?>

				<?php if ( $citation['year'] ) : ?>
					<span class="v-meta"><?php echo esc_html( $citation['year'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
