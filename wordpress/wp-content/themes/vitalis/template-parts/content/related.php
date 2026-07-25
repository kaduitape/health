<?php
/**
 * Related articles, ranked by shared topic terms.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$related = vitalis_get_related( get_the_ID(), 3 );

if ( ! $related ) {
	return;
}

$original = $GLOBALS['post'];
?>
<section aria-labelledby="related-title">
	<div class="v-section-head">
		<div>
			<span class="v-eyebrow"><?php esc_html_e( 'Keep reading', 'vitalis' ); ?></span>
			<h2 id="related-title"><?php esc_html_e( 'Related articles', 'vitalis' ); ?></h2>
		</div>
	</div>

	<div class="v-grid">
		<?php
		foreach ( $related as $GLOBALS['post'] ) :
			setup_postdata( $GLOBALS['post'] );
			vitalis_the_card();
		endforeach;

		$GLOBALS['post'] = $original;
		wp_reset_postdata();
		?>
	</div>
</section>
