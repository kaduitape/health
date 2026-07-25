<?php
/**
 * Featured topic tiles.
 *
 * Icons and tints are mapped by slug so the visual language of a topic stays
 * identical wherever it appears.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$style_map = array(
	'nutrition'   => array( 'leaf',       '#eaf6f1', '#095040' ),
	'supplements' => array( 'flask',      '#eaf1fd', '#143d87' ),
	'weight-loss' => array( 'scale',      '#fdf1dc', '#a76a06' ),
	'gut-health'  => array( 'heart',      '#fbe9e7', '#b3261e' ),
	'sleep'       => array( 'moon-sleep', '#efeafc', '#5b3fc4' ),
	'longevity'   => array( 'sparkle',    '#eaf6f1', '#0b6650' ),
	'fitness'     => array( 'target',     '#eaf1fd', '#1a4fae' ),
	'mental-health' => array( 'brain',    '#efeafc', '#5b3fc4' ),
);

$topics = get_terms(
	array(
		'taxonomy'   => 'topic',
		'parent'     => 0,
		'hide_empty' => false,
		'number'     => 8,
	)
);

if ( is_wp_error( $topics ) || ! $topics ) {
	return;
}
?>
<div class="v-grid v-grid--4">
	<?php foreach ( $topics as $topic ) : ?>
		<?php
		$style = isset( $style_map[ $topic->slug ] ) ? $style_map[ $topic->slug ] : array( 'leaf', '#eaf6f1', '#095040' );
		?>
		<a class="v-cat-tile v-reveal" href="<?php echo esc_url( get_term_link( $topic ) ); ?>"
			style="--tile-tint:<?php echo esc_attr( $style[1] ); ?>;--tile-icon-bg:<?php echo esc_attr( $style[1] ); ?>;--tile-icon-fg:<?php echo esc_attr( $style[2] ); ?>">
			<span class="v-cat-tile__icon"><?php echo vitalis_icon( $style[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h3 class="v-cat-tile__title"><?php echo esc_html( $topic->name ); ?></h3>
			<?php if ( $topic->description ) : ?>
				<p class="v-cat-tile__desc"><?php echo esc_html( vitalis_trim( $topic->description, 14 ) ); ?></p>
			<?php endif; ?>
			<span class="v-cat-tile__count">
				<?php
				printf(
					/* translators: %d: number of articles. */
					esc_html( _n( '%d article', '%d articles', $topic->count, 'vitalis' ) ),
					(int) $topic->count
				);
				?>
			</span>
		</a>
	<?php endforeach; ?>
</div>
