<?php
/**
 * Breaking / latest news ticker.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$latest = get_posts(
	array(
		'post_type'      => array( 'post', 'study' ),
		'posts_per_page' => 5,
	)
);

if ( ! $latest ) {
	return;
}
?>
<div class="v-ticker">
	<div class="v-ticker__inner">
		<span class="v-ticker__label">
			<span class="v-badge v-badge--danger v-badge--live"><?php esc_html_e( 'Latest', 'vitalis' ); ?></span>
		</span>
		<div class="v-ticker__items">
			<?php foreach ( $latest as $item ) : ?>
				<a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
